@extends('layouts.app')
@section('title', 'Order ' . $order->number)

@section('content')
<h1 style="font-family:var(--disp);font-size:24px;margin:30px 0 6px">Order {{ $order->number }}</h1>
<p style="color:var(--muted);font-size:14px">{{ $order->vendorProfile?->shop_name }} · {{ $order->totalCedis() }} · 🛡 Escrow protected</p>

{{-- Timeline --}}
<div style="margin:26px 0">
  @foreach ($order->events as $event)
    <div style="display:flex;gap:14px;padding:10px 0;border-bottom:1px solid rgba(107,155,232,.1);font-size:14px">
      <span style="font-family:var(--num);font-size:11px;color:var(--muted);white-space:nowrap">{{ $event->created_at->format('d M · H:i') }}</span>
      <span>{{ __('orders.events.' . $event->event) }}</span>
    </div>
  @endforeach
</div>

@if ($order->status === 'delivered')
  {{-- The 3-day countdown + the big gold button --}}
  <div style="background:var(--nebula);border:1px solid rgba(212,175,55,.4);border-radius:18px;padding:26px;text-align:center">
    <p style="font-size:15px;margin-bottom:6px">Your order was delivered. Is everything perfect?</p>
    <p style="font-family:var(--num);font-size:12px;color:var(--orange);margin-bottom:18px">
      Auto-release to the vendor {{ $order->escrow_release_due_at->diffForHumans() }} —
      confirming now pays your vendor instantly. 🙏
    </p>
    <form method="POST" action="{{ route('account.orders.confirm', $order) }}" style="display:inline">
      @csrf
      <button class="btn btn-gold">✓ Confirm Receipt — Release Payment</button>
    </form>
    <details style="margin-top:16px;font-size:13px;color:var(--muted)">
      <summary style="cursor:pointer">Something wrong? Open a dispute</summary>
      <form method="POST" action="{{ route('account.orders.dispute', $order) }}" enctype="multipart/form-data" style="margin-top:12px">
        @csrf
        <textarea name="reason" required minlength="20" placeholder="Tell us what happened (min 20 characters)…"
          style="width:100%;min-height:90px;background:var(--void);border:1px solid rgba(233,30,140,.4);border-radius:12px;color:var(--ivory);padding:12px;font-family:var(--body)"></textarea>
        <input type="file" name="evidence[]" multiple accept="image/*" style="margin:10px 0;color:var(--muted)">
        <button class="btn" style="background:rgba(233,30,140,.15);color:var(--magenta);border-color:rgba(233,30,140,.5)">Open Dispute — Freeze Escrow</button>
      </form>
    </details>
  </div>
@elseif ($order->status === 'released')
  <div class="flash">✓ Completed — payment released to {{ $order->vendorProfile?->shop_name }}. Medaase for shopping local!</div>
@endif

{{-- Live rider tracking --}}
@if ($order->delivery && $order->delivery->status === 'in_transit')
  <div style="background:var(--nebula);border:1px solid rgba(41,121,255,.35);border-radius:18px;padding:22px;margin-top:22px">
    <b style="font-family:var(--num);font-size:12px;letter-spacing:.2em;color:var(--blue)">🏍 {{ $order->delivery->rider->user->name }} IS ON THE WAY</b>
    <div id="live-map" data-delivery="{{ $order->delivery->id }}" style="height:260px;border-radius:12px;margin-top:14px"></div>
    <p style="font-size:12.5px;color:var(--muted);margin-top:10px">Give the rider your 4-digit OTP (sent by SMS) to receive your package.</p>
  </div>
@endif
@endsection
