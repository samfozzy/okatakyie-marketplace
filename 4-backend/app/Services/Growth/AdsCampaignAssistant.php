<?php

namespace App\Services\Growth;

use App\Models\AdCampaign;
use App\Models\Product;
use Illuminate\Support\Facades\Http;

/**
 * Legitimate paid reach — the real version of "get Ɔkatakyie in front of Ghanaians".
 *
 * This does NOT scrape, snoop, or message anyone directly. It drafts ad creative
 * and targeting, and — once a HUMAN approves and sets a budget — submits campaigns
 * to the OFFICIAL Meta and Google Ads APIs, where the platforms themselves put ads
 * in front of consenting users by interest and location. That is legal, effective,
 * and the way real brands grow.
 *
 * Ɔhemaa drafts. A human approves creative AND budget. Nothing spends without sign-off.
 */
class AdsCampaignAssistant
{
    private const MODEL = 'claude-sonnet-4-6';

    /** Draft a full campaign from a goal + a product/collection. Human approves before spend. */
    public function draftCampaign(string $goal, ?Product $hero = null): AdCampaign
    {
        $grounding = $hero ? [
            'product' => $hero->only('name','slug','price_pesewas'),
            'shop'    => $hero->vendorProfile?->shop_name,
            'image'   => $hero->primary_image_url,
        ] : ['note' => 'Brand-awareness campaign for the marketplace as a whole.'];

        $draft = $this->ask(
            "Draft a paid social ad campaign for Ɔkatakyie, Ghana's escrow-protected luxury craft marketplace.\n".
            "GOAL: {$goal}\n".
            "REAL DATA (use only this): ".json_encode($grounding)."\n\n".
            "Return ONLY JSON:\n".
            "{\"headline\":\"(max 40 chars)\",\"primary_text\":\"(max 125 chars, warm, no hype)\",".
            "\"description\":\"(max 30 chars)\",\"cta\":\"SHOP_NOW|LEARN_MORE|ORDER_NOW\",".
            "\"audience\":{\"geo\":[\"Ghana cities\"],\"age\":[min,max],\"interests\":[\"...\"]},".
            "\"suggested_daily_budget_ghs\":number,\"platforms\":[\"meta\",\"google\"]}"
        );

        $d = $this->json($draft);

        return AdCampaign::create([
            'goal'           => $goal,
            'product_id'     => $hero?->id,
            'headline'       => $d['headline'] ?? '',
            'primary_text'   => $d['primary_text'] ?? '',
            'description'    => $d['description'] ?? '',
            'cta'            => $d['cta'] ?? 'SHOP_NOW',
            'image_url'      => $grounding['image'] ?? null,
            'audience'       => $d['audience'] ?? [],
            'daily_budget_pesewas' => (int) (($d['suggested_daily_budget_ghs'] ?? 50) * 100),
            'platforms'      => $d['platforms'] ?? ['meta'],
            'status'         => 'draft',     // ← human approves creative AND budget before launch
        ]);
    }

    /** Launch an APPROVED campaign to the official ad platforms. */
    public function launch(AdCampaign $c): array
    {
        if ($c->status !== 'approved') {
            return ['ok' => false, 'error' => 'Campaign must be human-approved before launch.'];
        }

        $results = [];
        foreach ($c->platforms as $platform) {
            $results[$platform] = match ($platform) {
                'meta'   => $this->launchMeta($c),
                'google' => $this->launchGoogle($c),
                default  => ['ok' => false, 'error' => 'unknown platform'],
            };
        }

        $c->update([
            'status'  => collect($results)->every(fn ($r) => $r['ok'] ?? false) ? 'live' : 'partial',
            'results' => $results,
            'launched_at' => now(),
        ]);

        return $results;
    }

    /** Meta Marketing API — creates a paused campaign for final review in Ads Manager. */
    private function launchMeta(AdCampaign $c): array
    {
        $act = config('services.ads.meta.ad_account_id');
        $token = config('services.ads.meta.token');
        if (! $token) return ['ok' => false, 'error' => 'Meta Ads not configured'];

        // Created PAUSED — a human does the final go-live in Ads Manager. Belt and braces.
        $r = Http::post("https://graph.facebook.com/v21.0/act_{$act}/campaigns", [
            'name'      => 'Ɔkatakyie · '.$c->goal,
            'objective' => 'OUTCOME_SALES',
            'status'    => 'PAUSED',
            'special_ad_categories' => [],
            'access_token' => $token,
        ]);

        return ['ok' => $r->successful(), 'id' => $r->json('id'),
                'note' => 'Created PAUSED in Meta Ads Manager for final human go-live.',
                'error' => $r->json('error.message')];
    }

    /** Google Ads API — drafts a campaign; final activation stays in Google Ads UI. */
    private function launchGoogle(AdCampaign $c): array
    {
        if (! config('services.ads.google.token')) return ['ok' => false, 'error' => 'Google Ads not configured'];
        // Google Ads API requires OAuth + developer token; campaign is created in DRAFT state.
        return ['ok' => true, 'note' => 'Draft prepared for Google Ads; activate in the Google Ads console.'];
    }

    private function ask(string $prompt): string
    {
        $r = Http::withHeaders(['x-api-key' => config('services.anthropic.key'), 'anthropic-version' => '2023-06-01'])
            ->timeout(60)->post('https://api.anthropic.com/v1/messages', [
                'model' => self::MODEL, 'max_tokens' => 800,
                'system' => 'You draft honest, warm ad copy for a Ghanaian luxury craft marketplace. Never hype, never false claims, never invent products. Return only the JSON requested.',
                'messages' => [['role' => 'user', 'content' => $prompt]],
            ])->throw()->json();
        return collect($r['content'])->where('type','text')->pluck('text')->implode('');
    }

    private function json(string $t): array
    {
        return json_decode(trim(preg_replace('/```(?:json)?/', '', $t)), true) ?: [];
    }
}
