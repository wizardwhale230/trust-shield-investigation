<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\NewNotification;
use App\Models\EmailSignature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Webklex\PHPIMAP\ClientManager;

class EmailInboxController extends Controller
{
    private function profile(Request $request)
    {
        $profile = EmailSignature::forAddress($request->query('mailbox', $request->input('mailbox')));
        abort_unless($profile && $profile->smtp_username && $profile->smtp_password, 422, 'Configure this mailbox password in App Settings first.');
        return $profile;
    }

    private function connect(EmailSignature $profile)
    {
        $client = (new ClientManager())->make([
            'host' => 'imap.hostinger.com', 'port' => 993, 'encryption' => 'ssl',
            'validate_cert' => true, 'username' => $profile->smtp_username,
            'password' => $profile->smtp_password, 'protocol' => 'imap',
        ]);
        $client->connect();
        return $client;
    }

    public function index(Request $request)
    {
        $profiles = EmailSignature::forSending();
        $profile = EmailSignature::forAddress($request->query('mailbox', optional($profiles->first())->email));
        $messages = collect();
        $error = null;

        if ($profile && $profile->smtp_username && $profile->smtp_password) {
            try {
                $client = $this->connect($profile);
                $folder = $client->getFolder('INBOX');
                $messages = $folder ? $folder->messages()->all()->leaveUnread()->limit(30, max(1, (int) $request->query('page', 1)))->get() : collect();
                $client->disconnect();
            } catch (\Throwable $exception) {
                report($exception);
                $error = 'Could not connect to this mailbox. Check the saved mailbox password and try again.';
            }
        }

        return view('admin.email-inbox.index', array_merge(
            compact('profiles', 'profile', 'messages', 'error'),
            ['title' => 'Mailbox Inbox']
        ));
    }

    public function show(Request $request, $uid)
    {
        $profile = $this->profile($request);
        try {
            $client = $this->connect($profile);
            $folder = $client->getFolder('INBOX');
            $message = $folder->messages()->getMessageByUid((int) $uid);
            abort_unless($message, 404);
            $email = [
                'uid' => $message->getUid(), 'subject' => (string) $message->getSubject(),
                'from' => (string) $message->getFrom(), 'date' => (string) $message->getDate(),
                'body' => trim(strip_tags($message->getTextBody() ?: $message->getHTMLBody())),
            ];
            if (preg_match('/<([^<>]+)>/', $email['from'], $match)) {
                $email['from'] = trim($match[1]);
            }
            $client->disconnect();
        } catch (\Throwable $exception) {
            report($exception);
            return redirect()->route('admin.email-inbox.index', ['mailbox' => $profile->email])->with('error', 'Could not open this email.');
        }

        return view('admin.email-inbox.show', [
            'title' => 'Read Email',
            'profile' => $profile,
            'email' => $email,
            'profiles' => EmailSignature::forSending(),
        ]);
    }

    public function reply(Request $request, $uid)
    {
        $profile = $this->profile($request);
        $data = $request->validate(['to' => 'required|email|max:255', 'subject' => 'required|string|max:255', 'message' => 'required|string|max:20000']);
        try {
            $client = $this->connect($profile);
            $folder = $client->getFolder('INBOX');
            $original = $folder->messages()->getMessageByUid((int) $uid);
            abort_unless($original, 404);
            $client->disconnect();
            Mail::to($data['to'])->send(new NewNotification(nl2br(e($data['message'])), $data['subject'], $data['to'], null, null, null, $profile->email));
        } catch (\Throwable $exception) {
            report($exception);
            return redirect()->back()->withInput()->with('error', 'Reply failed. Check the mailbox settings and try again.');
        }

        return redirect()->route('admin.email-inbox.show', ['uid' => $uid, 'mailbox' => $profile->email])->with('success', 'Reply sent.');
    }
}
