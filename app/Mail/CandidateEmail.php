<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CandidateEmail extends Mailable
{
    use Queueable, SerializesModels;

      public $subjectText;
    public $bodyText;
    public $attachmentPath;
    /**
     * Create a new message instance.
     */
    public function __construct($subjectText, $bodyText, $attachmentPath = null)
    {
        //
          $this->subjectText = $subjectText;
        $this->bodyText = $bodyText;
        $this->attachmentPath = $attachmentPath;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->subjectText,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
         return new Content(
            view: 'emails.candidate', // We'll create this view next
            with: [
                'bodyText' => $this->bodyText
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
          if ($this->attachmentPath) {
            return [
                \Illuminate\Mail\Mailables\Attachment::fromPath(storage_path('app/public/' . $this->attachmentPath))
            ];
        }
        return [];
    }
}
