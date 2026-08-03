<?php

namespace App\Services\Chat;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\Order;
use App\Models\User;

/**
 * Alibaba-style messaging. Three jobs:
 *  1. Anchor every thread to a product/order (the pinned context card).
 *  2. Protect the deal: mask phone numbers & emails pre-release so transactions
 *     stay inside escrow protection (anti-disintermediation).
 *  3. Post system messages so the order's own events narrate the thread.
 */
class ChatService
{
    // Ghana phone formats (024xxxxxxx, +233 24 xxx xxxx, spaced/dotted) and emails.
    private const MASK_PATTERNS = [
        '/\+?233[\s.-]?\d{2}[\s.-]?\d{3}[\s.-]?\d{4}/',
        '/\b0\d{2}[\s.-]?\d{3}[\s.-]?\d{4}\b/',
        '/[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}/i',
    ];

    public function open(User $customer, ?int $vendorProfileId, ?int $productId = null, ?int $orderId = null): Conversation
    {
        return Conversation::firstOrCreate([
            'customer_id'       => $customer->id,
            'vendor_profile_id' => $vendorProfileId,
            'order_id'          => $orderId,
        ], ['product_id' => $productId]);
    }

    public function send(Conversation $conversation, User $sender, string $body, string $kind = 'text', array $meta = []): Message
    {
        [$body, $wasMasked] = $this->maskContacts($conversation, $body);

        $message = $conversation->messages()->create([
            'sender_id' => $sender->id,
            'kind'      => $kind,
            'body'      => $body,
            'meta'      => $meta + ($wasMasked ? ['masked' => true] : []),
        ]);

        $conversation->update(['last_message_at' => now()]);
        broadcast(new \App\Events\MessageSent($message))->toOthers();

        if ($wasMasked) {
            $this->system($conversation,
                '🔒 For your protection, contact details are hidden until delivery. Chat & escrow keep every deal covered.');
        }

        return $message;
    }

    /** Order events narrate the thread: paid, rider assigned, delivered, released. */
    public function system(Conversation $conversation, string $body): Message
    {
        $message = $conversation->messages()->create(['sender_id' => null, 'kind' => 'system', 'body' => $body]);
        $conversation->update(['last_message_at' => now()]);
        broadcast(new \App\Events\MessageSent($message));

        return $message;
    }

    public function systemForOrder(Order $order, string $body): void
    {
        Conversation::where('order_id', $order->id)
            ->get()->each(fn ($c) => $this->system($c, $body));
    }

    /** @return array{0:string,1:bool} */
    private function maskContacts(Conversation $conversation, string $body): array
    {
        // Contacts unlock once the order is delivered/released — coordination is legitimate then.
        if ($conversation->order && in_array($conversation->order->status, ['delivered', 'released'], true)) {
            return [$body, false];
        }

        $masked = preg_replace(self::MASK_PATTERNS, '[hidden ✕]', $body, -1, $count);

        return [$masked, $count > 0];
    }
}
