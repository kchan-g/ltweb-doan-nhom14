<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

class VeDienTuMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly object $don,
        public readonly Collection $dsVe
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'CI NÊ MA — Vé điện tử & Hóa đơn #' . $this->don->ma_don,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.ve-dien-tu',
        );
    }
}
