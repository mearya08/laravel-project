<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;

class MailDynamic extends Mailable
{
    use Queueable, SerializesModels;

    public $subjectText;
    public $bodyMessage;

    public function __construct($subject, $message)
    {
        $this->subjectText = $subject;
        $this->bodyMessage = $message;
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail-dynamic.email-template',
            with: [
                'subjectText' => $this->subjectText,
                'bodyMessage' => $this->bodyMessage,
            ]
        );
    }
}
