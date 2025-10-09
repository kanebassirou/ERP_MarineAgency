<?php

namespace App\Mail;

use App\Models\CourrierNormal;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;

class CourrierNormalMail extends Mailable
{
    use Queueable, SerializesModels;

    public $courrier;

    /**
     * Create a new message instance.
     */
    public function __construct(CourrierNormal $courrier)
    {
        $this->courrier = $courrier;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->courrier->objet,
            to: [$this->courrier->destinataire_email],
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.courrier-normal',
            with: [
                'courrier' => $this->courrier,
                'url' => config('app.url'),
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
        $attachments = [];

        if ($this->courrier->piece_jointe) {
            $attachments[] = Attachment::fromStoragePath(
                'public/' . $this->courrier->piece_jointe
            )->as(basename($this->courrier->piece_jointe));
        }

        return $attachments;
    }
}