<?php

namespace App\Services\Intelligence;

use App\Models\Product;
use Illuminate\Support\Facades\DB;

/**
 * Restock intelligence for inventory you hold (your own 19 shops).
 *
 * Forecasting is worthless without sales history — so this does NOT pretend to
 * predict from nothing. Instead it reports, per SKU, the best signal the data
 * currently supports, and labels its own confidence honestly:
 *
 *   'insufficient' → not enough sales yet; shows units sold so far, no forecast.
 *   'baseline'     → simple moving average once ~4 weeks of sales exist.
 *   'trend'        → moving average + trend slope once ~8 weeks exist.
 *
 * Output drives a reorder alert: days-of-cover remaining vs. a lead-time buffer.
 * A human still places the order — this flags WHAT needs attention, not auto-buys.
 */
class DemandForecaster
{
    private const MIN_DAYS_BASELINE = 28;
    private const MIN_DAYS_TREND    = 56;
    private const DEFAULT_LEAD_DAYS = 14;   // restock lead time; per-SKU overridable

    public function forSku(Product $p): array
    {
        $daily = $this->dailySales($p->id);           // [date => qty]
        $span  = $daily->count();
        $sold  = $daily->sum();

        if ($span < self::MIN_DAYS_BASELINE) {
            return $this->result($p, 'insufficient', null, $sold,
                "Only {$span} days of sales — need ".self::MIN_DAYS_BASELINE."+ for a forecast.");
        }

        $avg = round($daily->avg(), 2);               // units/day baseline
        $confidence = 'baseline';
        $forecast = $avg;

        if ($span >= self::MIN_DAYS_TREND) {
            $slope = $this->trendSlope($daily->values()->all());
            $forecast = max(0, round($avg + $slope * 7, 2)); // project a week out
            $confidence = 'trend';
        }

        // stock_on_hand exists as a column but is never written anywhere else in the
        // app (checked directly - no controller or service sets it), so it would
        // always read 0 and flag every product as needing reorder regardless of real
        // inventory. The actual live stock field, updated on every purchase and by
        // vendors directly, is Product::stock - use that instead.
        $onHand   = $p->stock ?? 0;
        $leadDays = $p->reorder_lead_days ?? self::DEFAULT_LEAD_DAYS;
        $daysCover = $forecast > 0 ? floor($onHand / $forecast) : 999;
        $reorder  = $daysCover <= $leadDays;

        return $this->result($p, $confidence, [
            'avg_daily'       => $avg,
            'forecast_daily'  => $forecast,
            'on_hand'         => $onHand,
            'days_of_cover'   => $daysCover,
            'lead_days'       => $leadDays,
            'reorder_now'     => $reorder,
            'suggested_qty'   => $reorder ? (int) ceil($forecast * $leadDays * 1.5) : 0,
        ], $sold, $reorder ? "Reorder: ~{$daysCover} days cover left, lead time {$leadDays}d." : "Healthy stock.");
    }

    /** Portfolio scan: every SKU that needs attention, most urgent first. */
    public function reorderAlerts(): array
    {
        return Product::where('status','active')->get()
            ->map(fn ($p) => $this->forSku($p))
            ->filter(fn ($r) => ($r['detail']['reorder_now'] ?? false))
            ->sortBy(fn ($r) => $r['detail']['days_of_cover'] ?? 999)
            ->values()->all();
    }

    private function dailySales(int $productId)
    {
        return collect(DB::table('order_items')
            ->join('orders','orders.id','=','order_items.order_id')
            ->where('order_items.product_id',$productId)
            ->where('orders.status','released')
            ->where('orders.created_at','>=', now()->subDays(90))
            ->select(DB::raw('DATE(orders.created_at) as d'), DB::raw('SUM(order_items.qty) as q'))
            ->groupBy('d')->pluck('q','d'));
    }

    /** Least-squares slope over the daily series — the trend direction. */
    private function trendSlope(array $y): float
    {
        $n = count($y); if ($n < 2) return 0.0;
        $x = range(0, $n - 1);
        $mx = array_sum($x)/$n; $my = array_sum($y)/$n;
        $num = 0; $den = 0;
        for ($i=0;$i<$n;$i++){ $num += ($x[$i]-$mx)*($y[$i]-$my); $den += ($x[$i]-$mx)**2; }
        return $den ? round($num/$den, 4) : 0.0;
    }

    private function result(Product $p, string $confidence, ?array $detail, int $sold, string $note): array
    {
        return [
            'sku' => $p->id, 'name' => $p->name,
            'confidence' => $confidence,   // insufficient | baseline | trend
            'units_sold_90d' => $sold,
            'detail' => $detail,
            'note' => $note,
        ];
    }
}
