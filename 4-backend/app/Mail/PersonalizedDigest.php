<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

class PersonalizedDigest extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public User $user, public Collection $picks) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Picked for you this week ✨');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.personalized-digest',
            with: ['user' => $this->user, 'picks' => $this->picks]);
    }
}
