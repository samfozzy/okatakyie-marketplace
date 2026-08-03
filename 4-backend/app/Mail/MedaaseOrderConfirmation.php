<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** The email twin of the on-screen Medaase popup. */
class MedaaseOrderConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: "Medaase! Order {$this->order->number} is confirmed 🛡");
    }

    public function content(): Content
    {
        return new Content(view: 'emails.medaase', with: ['order' => $this->order]);
    }
}
