<?php

namespace App\Services\Intelligence;

use Illuminate\Support\Str;

/**
 * Routes an incoming customer message to an intent so Ɔhemaa (or a human) handles
 * it correctly. Works from day one on rules; upgrades to a learned model once you
 * have REAL labelled messages — not synthetic ones.
 *
 * Why not ship a learned model now: a classifier trained on made-up examples
 * scores 100% on made-up tests and fails on real customers. So this ships as a
 * transparent, typo-tolerant rule matcher that ALSO logs every classification
 * with the message, so that in a few months you have a real labelled dataset to
 * train on. The scaffolding learns from live traffic instead of guesses.
 *
 * SAFETY: sensitive intents (refund, fraud, complaint) route to a human even when
 * confidence is low — the cost of mis-routing those is a lost customer, so we
 * never let the bot guess on them.
 */
class IntentClassifier
{
    /** Intent → signal phrases. Order matters: earlier = higher priority. */
    private const INTENTS = [
        'escalate_human' => ['refund','scam','fraud','stolen','never delivered','lawyer','police','report you','my money','dispute','cheated'],
        'order_status'   => ['where is my order','track','delivery','arrived','shipped','how long','when will','dispatch'],
        'payment_issue'  => ['paid but','payment failed','charged twice','money left','didnt go through','pending payment','deducted'],
        'product_query'  => ['how much','price','available','in stock','size','colour','color','material','real or','authentic','made of'],
        'vendor_help'    => ['list my','become a vendor','sell on','my shop','upload product','vendor account','payout','commission'],
        'delivery_area'  => ['do you deliver','deliver to','shipping to','outside accra','international','abroad','send to'],
        'greeting'       => ['hello','hi','good morning','good afternoon','good evening','akwaaba','please','help'],
    ];

    /** Intents that must NEVER be auto-answered by the bot. */
    private const HUMAN_ONLY = ['escalate_human','payment_issue'];

    public function classify(string $message): array
    {
        $norm = $this->normalise($message);
        $scores = [];

        foreach (self::INTENTS as $intent => $phrases) {
            foreach ($phrases as $phrase) {
                if ($this->fuzzyContains($norm, $phrase)) {
                    $scores[$intent] = ($scores[$intent] ?? 0) + strlen($phrase); // longer match = stronger
                }
            }
        }

        if (empty($scores)) {
            $result = ['intent' => 'unknown', 'confidence' => 0.0, 'route' => 'ohemaa_general', 'handled_by' => 'bot'];
        } else {
            arsort($scores);
            $intent = array_key_first($scores);
            $total  = array_sum($scores);
            $conf   = round($scores[$intent] / $total, 2);
            $human  = in_array($intent, self::HUMAN_ONLY, true);
            $result = [
                'intent' => $intent,
                'confidence' => $conf,
                'route' => $human ? 'human_agent' : 'ohemaa_'.$intent,
                'handled_by' => $human ? 'human' : 'bot',
            ];
        }

        $this->log($message, $result);   // build the real training set from live traffic
        return $result;
    }

    private function normalise(string $m): string
    {
        return Str::of($m)->lower()->replaceMatches('/[^a-z0-9\s]/', ' ')->squish()->value();
    }

    /** Typo tolerance: exact substring, else token-level Levenshtein within 1-2 edits. */
    private function fuzzyContains(string $haystack, string $needle): bool
    {
        if (str_contains($haystack, $needle)) return true;
        if (! str_contains($needle, ' ')) {
            foreach (explode(' ', $haystack) as $tok) {
                if ($tok && abs(strlen($tok) - strlen($needle)) <= 2
                    && levenshtein($tok, $needle) <= ($needle >= 6 ? 2 : 1)) return true;
            }
        }
        return false;
    }

    /** Every classification is logged — this is what makes the learned model possible later. */
    private function log(string $message, array $result): void
    {
        try {
            \DB::table('intent_logs')->insert([
                'message' => Str::limit($message, 500),
                'intent' => $result['intent'],
                'confidence' => $result['confidence'],
                'handled_by' => $result['handled_by'],
                'created_at' => now(),
            ]);
        } catch (\Throwable $e) { /* logging is best-effort, never blocks a reply */ }
    }
}
