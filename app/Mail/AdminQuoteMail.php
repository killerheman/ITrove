<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminQuoteMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function envelope()
    {
        $name = is_object($this->data) ? ($this->data->name ?? 'Client') : ($this->data['name'] ?? 'Client');
        $email = is_object($this->data) ? ($this->data->email ?? null) : ($this->data['email'] ?? null);
        $service = is_object($this->data) ? ($this->data->service ?? 'Project') : ($this->data['service'] ?? 'Project');
        
        $replyTo = [];
        if (!empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $replyTo[] = new \Illuminate\Mail\Mailables\Address($email, $name);
        }

        return new Envelope(
            subject: '📋 [New Project Estimate Request] ' . $name . ' (' . $service . ') — Innovation Trove',
            replyTo: $replyTo,
        );
    }

    public function content()
    {
        return new Content(
            view: 'mail.adminquote',
            with: ['data' => $this->data],
        );
    }

    public function attachments()
    {
        return [];
    }
}
