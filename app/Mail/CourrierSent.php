<?php

namespace App\Mail;

use App\Models\CourrierSortant;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class CourrierSent extends Mailable
{
    use Queueable, SerializesModels;

    public $courrier;
    public $pdfPath;

    /**
     * Create a new message instance.
     */
    public function __construct(CourrierSortant $courrier, $pdfPath = null)
    {
        $this->courrier = $courrier;
        $this->pdfPath = $pdfPath;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->courrier->subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.courrier-sent',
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

        // Ajouter le PDF du courrier
        if ($this->pdfPath && Storage::exists($this->pdfPath)) {
            $attachments[] = Attachment::fromStorage($this->pdfPath)
                ->as('Courrier_' . $this->courrier->reference_number . '.pdf')
                ->withMime('application/pdf');
        }

        // Ajouter les pièces jointes
        if ($this->courrier->attachments && is_array($this->courrier->attachments)) {
            foreach ($this->courrier->attachments as $attachment) {
                if (Storage::exists($attachment)) {
                    $attachments[] = Attachment::fromStorage($attachment);
                }
            }
        }

        return $attachments;
    }
}
