<?php

namespace App\Mail;

use App\Models\AdminInquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminInquiryReplyMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public AdminInquiry $inquiry)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Balasan Hubungi Kami — RSUD R.A.A. Tjokronegoro Purworejo',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.admin-inquiry-reply',
        );
    }
}
