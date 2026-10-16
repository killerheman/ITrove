<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminContactMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function envelope()
    {
        $name = is_object($this->data) ? ($this->data->name ?? 'User') : ($this->data['name'] ?? 'User');
        $email = is_object($this->data) ? ($this->data->email ?? null) : ($this->data['email'] ?? null);
        
        $replyTo = [];
        if (!empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $replyTo[] = new \Illuminate\Mail\Mailables\Address($email, $name);
        }

        return new Envelope(
            subject: '🔔 [New Contact Inquiry] ' . $name . ' — Innovation Trove',
            replyTo: $replyTo,
        );
    }

    public function content()
    {
        return new Content(
            view: 'mail.admincontact',
            with: ['data' => $this->data],
        );
    }

    public function attachments()
    {
        return [];
    }
}
