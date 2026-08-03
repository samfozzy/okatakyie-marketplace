<?php

namespace App\Services\Agent;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * OHEMAA — one Claude brain, seven duties, hands wired to real platform data
 * through tools, bounded by a constitution (resources/agent/ohemaa-system.md).
 *
 * Design principles (deliberately stronger than dashboard-only agent demos):
 *  1. GROUNDED: every factual claim comes from a tool call into the live DB.
 *  2. FOUR AUDIENCES: persona adapts to customer/vendor/rider/admin roles.
 *  3. HUMAN-IN-THE-LOOP: money and rulings are drafted, never executed.
 *  4. AUDITED: every exchange logged; OTP/contact redaction on both directions.
 */
class OhemaaAgent
{
    private const MODEL = 'claude-sonnet-4-6';

    public function chat(string $userMessage, array $history, string $role, int $userId): array
    {
        $messages = [...$history, ['role' => 'user', 'content' => $this->redact($userMessage)]];

        for ($hop = 0; $hop < 5; $hop++) {
            $response = Http::withHeaders([
                    'x-api-key'         => config('services.anthropic.key'),
                    'anthropic-version' => '2023-06-01',
                ])->timeout(60)->post('https://api.anthropic.com/v1/messages', [
                    'model'      => self::MODEL,
                    'max_tokens' => 1200,
                    'system'     => $this->systemPrompt($role),
                    'messages'   => $messages,
                    'tools'      => $this->tools($role),
                ])->throw()->json();

            if ($response['stop_reason'] !== 'tool_use') {
                $text = collect($response['content'])->where('type', 'text')->pluck('text')->implode("\n");
                $this->audit($role, $userId, $userMessage, $text);

                return ['reply' => $this->redact($text), 'duty' => $this->classifyDuty($text)];
            }

            // Execute requested tools, feed results back, continue the loop.
            $messages[] = ['role' => 'assistant', 'content' => $response['content']];
            $results = [];
            foreach ($response['content'] as $block) {
                if ($block['type'] === 'tool_use') {
                    $results[] = [
                        'type'        => 'tool_result',
                        'tool_use_id' => $block['id'],
                        'content'     => json_encode($this->runTool($block['name'], $block['input'], $role, $userId)),
                    ];
                }
            }
            $messages[] = ['role' => 'user', 'content' => $results];
        }

        return ['reply' => 'Medaase for your patience — let me hand this to a human colleague: support@okatakyie.com.', 'duty' => 'escalation'];
    }

    private function systemPrompt(string $role): string
    {
        return file_get_contents(resource_path('agent/ohemaa-system.md'))
            . "\n\n## Current audience\nYou are speaking with a {$role}. Serve their duties only; "
            . "never expose another party's data or admin capabilities to them.";
    }

    /** Role-scoped tool registry — customers never see admin tools, and so on. */
    private function tools(string $role): array
    {
        $tools = [
            ['name' => 'search_products', 'description' => 'Search live listings by keyword/category/price. Returns real products only.',
             'input_schema' => ['type' => 'object', 'properties' => ['query' => ['type' => 'string'], 'max_price_ghs' => ['type' => 'number']], 'required' => ['query']]],
            ['name' => 'order_status', 'description' => 'Escrow + delivery status for an order number the user owns or sold.',
             'input_schema' => ['type' => 'object', 'properties' => ['order_number' => ['type' => 'string']], 'required' => ['order_number']]],
        ];

        if ($role === 'vendor') {
            $tools[] = ['name' => 'comparable_prices', 'description' => 'Price range of live comparable listings for pricing guidance.',
                'input_schema' => ['type' => 'object', 'properties' => ['category' => ['type' => 'string']], 'required' => ['category']]];
            $tools[] = ['name' => 'intro_rate_status', 'description' => 'Live introductory-commission countdown.',
                'input_schema' => ['type' => 'object', 'properties' => new \stdClass]];
        }

        if ($role === 'admin') {
            $tools[] = ['name' => 'dispute_bundle', 'description' => 'Full dispute evidence bundle: transcript, photos metadata, buyer flags, timeline.',
                'input_schema' => ['type' => 'object', 'properties' => ['order_number' => ['type' => 'string']], 'required' => ['order_number']]];
            $tools[] = ['name' => 'ops_metrics', 'description' => 'Live operational metrics: dispatch acceptance, payout failures, dispute rate, north star.',
                'input_schema' => ['type' => 'object', 'properties' => new \stdClass]];
        }

        return $tools;
    }

    private function runTool(string $name, array $input, string $role, int $userId): array
    {
        return match ($name) {
            'search_products' => Product::where('status', 'active')
                ->where('name', 'like', '%' . ($input['query'] ?? '') . '%')
                ->when($input['max_price_ghs'] ?? null, fn ($q, $max) => $q->where('price_pesewas', '<=', $max * 100))
                ->with('vendorProfile:id,shop_name')->limit(5)
                ->get(['id', 'name', 'slug', 'price_pesewas', 'vendor_profile_id'])->toArray(),

            'order_status' => $this->orderStatus($input['order_number'] ?? '', $role, $userId),

            'comparable_prices' => [
                'category' => $input['category'] ?? '',
                'range'    => Product::where('status', 'active')
                    ->whereHas('category', fn ($q) => $q->where('name', 'like', '%' . ($input['category'] ?? '') . '%'))
                    ->selectRaw('MIN(price_pesewas) as min, AVG(price_pesewas) as avg, MAX(price_pesewas) as max')
                    ->first()?->toArray(),
            ],

            'intro_rate_status' => [
                'released'  => $released = Order::where('status', 'released')->whereNotNull('parent_id')->count(),
                'threshold' => $t = (int) config('marketplace.intro_purchase_threshold'),
                'remaining' => max(0, $t - $released),
                'current_rate' => $released < $t ? '10% (introductory)' : '20% (standard)',
            ],

            'dispute_bundle' => $role === 'admin'
                ? $this->disputeBundle($input['order_number'] ?? '')
                : ['error' => 'not authorized'],

            'ops_metrics' => $role === 'admin' ? $this->opsMetrics() : ['error' => 'not authorized'],

            default => ['error' => 'unknown tool'],
        };
    }

    private function orderStatus(string $number, string $role, int $userId): array
    {
        $order = Order::where('number', $number)->with('delivery')->first();
        if (! $order) return ['error' => 'order not found'];

        $isOwner  = $order->user_id === $userId;
        $isSeller = $order->vendorProfile?->user_id === $userId;
        if (! $isOwner && ! $isSeller && $role !== 'admin') return ['error' => 'not your order'];

        return [
            'number' => $order->number, 'status' => $order->status,
            'escrow_release_due_at' => $order->escrow_release_due_at?->toIso8601String(),
            'delivery_status' => $order->delivery?->status,
            // NOTE: OTP deliberately never selected, never serialized, never available.
        ];
    }

    private function disputeBundle(string $number): array
    {
        $order = Order::where('number', $number)->with(['dispute', 'conversation.messages'])->first();
        if (! $order?->dispute) return ['error' => 'no dispute on this order'];

        return [
            'reason'        => $order->dispute->reason,
            'buyer_flagged' => $order->dispute->buyer_flagged,
            'vendor_evidence' => array_keys($order->dispute->vendor_evidence ?? []),
            'buyer_evidence_count' => count($order->dispute->evidence_paths ?? []),
            'transcript'    => $order->conversation?->messages?->map(fn ($m) => ['from' => $m->sender?->role, 'text' => $m->body, 'at' => $m->created_at->toDateTimeString()])->toArray() ?? [],
            'instruction'   => 'Draft a structured recommendation. A human administrator will rule.',
        ];
    }

    private function opsMetrics(): array
    {
        return [
            'north_star_weekly_released' => Order::where('status', 'released')->where('released_at', '>=', now()->subDays(7))->count(),
            'open_disputes'   => \App\Models\Dispute::whereNull('resolved_at')->count(),
            'failed_payouts_24h' => \App\Models\Payout::where('status', 'failed')->where('updated_at', '>=', now()->subDay())->count(),
        ];
    }

    /** OTP + raw contact redaction, both directions. The constitution, enforced in code. */
    private function redact(string $text): string
    {
        $text = preg_replace('/\botp\s*[:\-]?\s*\d{4}\b/i', '[OTP protected]', $text);
        return preg_replace('/\b0[2455]\d{8}\b/', '[number protected until delivery]', $text);
    }

    private function classifyDuty(string $text): string
    {
        return str_contains(strtolower($text), 'recommend') ? 'dispute_clerk' : 'concierge';
    }

    private function audit(string $role, int $userId, string $in, string $out): void
    {
        Log::channel('daily')->info('[OHEMAA]', ['role' => $role, 'user' => $userId,
            'in' => mb_substr($in, 0, 300), 'out' => mb_substr($out, 0, 300)]);
    }
}
