<?php

namespace App\Mail;

use App\Models\Settings;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactFormSubmitted extends Mailable
{
    use Queueable, SerializesModels;

    public $data;
    public $agent;

    /**
     * @param array $data Validated contact form input (name, email, phone, service, message).
     * @param array|null $agent Resolved agent record from config('recovery-agents'), or null for a general enquiry.
     */
    public function __construct(array $data, ?array $agent = null)
    {
        $this->data = $data;
        $this->agent = $agent;
    }

    public function build()
    {
        $settings = Settings::first();

        return $this->markdown('emails.contact-submitted')
            ->subject('New Contact Enquiry from ' . $this->data['name'])
            ->replyTo($this->data['email'], $this->data['name'])
            ->with([
                'settings' => $settings,
                'data' => $this->data,
                'agent' => $this->agent,
            ]);
    }
}
