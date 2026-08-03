<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class IntroRateMilestone extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public int $released, public int $threshold) {}

    public function envelope(): Envelope
    {
        $remaining = $this->threshold - $this->released;
        return new Envelope(subject: "Introductory 10% rate: {$remaining} platform orders remaining");
    }

    public function content(): Content
    {
        return new Content(view: 'emails.intro-rate-milestone',
            with: ['released' => $this->released, 'threshold' => $this->threshold]);
    }
}
