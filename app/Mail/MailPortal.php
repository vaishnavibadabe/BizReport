<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MailPortal extends Mailable
{
    use Queueable, SerializesModels;
    public $data;

    /**
     * Create a new message instance.
     */
    public function __construct(array $data)
    {
        $this->data = $data;
        $this->attachment = $data['attachment'] ?? null;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->data['subject'],
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        $view = '';

        if ($this->data['type'] == 'Report') {
            $view = 'emails.report_mail';
        } elseif ($this->data['type'] == 'Invoice') {
            $view = 'emails.invoice_mail';
        } elseif ($this->data['type'] == 'Ledger') {
            $view = 'emails.ledger_mail';
        }

        return new Content(
            view: $view,
            with: ['data' => $this->data['body']],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function build()
    {
        $email = $this->view($this->content()->view)
                      ->with($this->content()->with)
                      ->subject($this->envelope()->subject);

        if ($this->attachment) {
            $email->attach(
                $this->attachment->getRealPath(),
                [
                    'as' => $this->attachment->getClientOriginalName(),
                    'mime' => $this->attachment->getMimeType(),
                ]
            );
        }

        return $email;
    }
}
