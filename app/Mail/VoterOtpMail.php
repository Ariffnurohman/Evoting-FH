<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class VoterOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $studentName,
        public string $nim,
        public string $otpCode,
        public int $validMinutes = 10
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Kode OTP Registrasi Ulang Pemilih DPT ({$this->otpCode}) - E-Voting FH",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.voter-otp',
        );
    }
}