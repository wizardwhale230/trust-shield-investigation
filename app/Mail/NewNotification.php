<?php

namespace App\Mail;

use App\Models\Settings;
use App\Models\EmailSignature;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class NewNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $url, $attachment, $body, $subject, $recipient, $salutaion, $senderEmail;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($body, $subject, $recipient, $url = null, $attachment = null, $salutaion = null, $senderEmail = null)
    {
        $this->url =  $url;
        $this->attachment = $attachment;
        $this->body =  $body;
        $this->subject = $subject;
        $this->recipient = $recipient;
        $this->salutaion = $salutaion;
        $this->senderEmail = $senderEmail;
        $this->configureSender();
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $settings = Settings::find(1);
        $senderProfile = $this->senderEmail ? EmailSignature::forAddress($this->senderEmail) : null;

        return $this->markdown('emails.NewNotification', [
            'url' => $this->url,
            'attachment' => $this->attachment,
            'body' => $this->body,
            'recipient' => $this->recipient,
            'settings' => $settings,
            'senderProfile' => $senderProfile,
        ])
        ->subject($this->subject);
    }

    private function configureSender()
    {
        if (!$this->senderEmail) {
            return;
        }

        $profile = EmailSignature::forAddress($this->senderEmail);
        if (!$profile || !$profile->is_active) {
            return;
        }

        config([
            'mail.from.address' => $profile->email,
            'mail.from.name' => $profile->name,
        ]);
        $this->from($profile->email, $profile->name);

        if ($profile->smtp_username && $profile->smtp_password) {
            $mailer = 'signature_' . substr(sha1($profile->email), 0, 12);
            $smtpConfig = config('mail.mailers.smtp', []);
            $smtpConfig['username'] = $profile->smtp_username;
            $smtpConfig['password'] = $profile->smtp_password;
            config(['mail.mailers.' . $mailer => $smtpConfig]);
            $this->mailer($mailer);
        }
    }
}
