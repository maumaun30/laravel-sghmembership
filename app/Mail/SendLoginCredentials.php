<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Attachment;

class SendLoginCredentials extends Mailable
{
    use Queueable, SerializesModels;

    public $memberDetails;
    public $attachmentPath;


    /**
     * Create a new message instance.
     */
    public function __construct($memberDetails, $attachmentPath = null)
    {
        $this->memberDetails = $memberDetails;
        $this->attachmentPath = $attachmentPath;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Welcome! Here Are Your Membership Login Credentials',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {

        return new Content(
            view: 'emails.credentials',
            with: [
                'memberDetails' => $this->memberDetails,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return $this->attachmentPath
            ? [Attachment::fromPath($this->attachmentPath)]
            : [];
    }
}
