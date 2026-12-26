<?php

namespace App\Mail;

use App\Models\Quotation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class QuotationAutoReplyMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Quotation $quotation)
    {
        //
    }

    public function envelope()
    {
        return new Envelope(
            subject: 'We received your enquiry — ' . $this->quotation->reference,
        );
    }

    public function content()
    {
        return new Content(
            view: 'emails.quotation-auto-reply',
            with: ['quotation' => $this->quotation],
        );
    }

    public function attachments()
    {
        return [];
    }
}
