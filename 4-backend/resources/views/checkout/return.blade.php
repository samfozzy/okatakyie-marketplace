@extends('layouts.app')
@section('title', 'Order Confirmation')

{{-- Adapted from the prototype's "Medaase!" thank-you popup into a standalone
     page, since this is now its own route rather than a JS-triggered overlay.
     Handles three real states: paid, still-pending (Hubtel's webhook can land
     a moment after the browser redirect back), and no order found at all. --}}
@section('content')

<div style="max-width:560px;margin:60px auto;text-align:center">
  <div class="confetti-static" aria-hidden="true"></div>

  @if (! $order)
    <div class="ring"></div>
    <h2 style="font-family:var(--disp)">{{ __('No recent order found') }}</h2>
    <p style="color:var(--muted);margin-top:10px">{{ __("We couldn't find an order on your account just now.") }}</p>
    <a href="{{ route('home') }}" class="btn btn-gold" style="margin-top:24px">{{ __('Back to Shopping') }}</a>

  @elseif ($order->status === 'paid')
    <div class="ring"><div class="tick">✓</div></div>
    <h2 style="font-family:var(--disp)">{{ __('Medaase!') }}</h2>
    <p style="color:var(--ivory);font-weight:600;margin-bottom:4px">{{ __('Thank you — your order is confirmed.') }}</p>
    <p style="color:var(--muted);font-size:14px">
      {{ __('Order') }} <b style="color:var(--gold);font-family:var(--num)">#{{ $order->number }}</b>
      · @price($order->total_pesewas) {{ __('held safely in escrow.') }}<br>
      {{ __('A confirmation email is on its way to you.') }}
    </p>
    <a href="{{ route('account.dashboard') }}" class="btn btn-gold" style="width:100%;margin-top:24px;display:block;text-align:center">{{ __('Track My Order') }}</a>

  @else
    <div class="ring"></div>
    <h2 style="font-family:var(--disp)">{{ __('Confirming your payment…') }}</h2>
    <p style="color:var(--muted);font-size:14px;margin-top:10px">
      {{ __('Order') }} <b style="color:var(--gold);font-family:var(--num)">#{{ $order->number }}</b> —
      {{ __('this usually takes a few seconds. Refresh this page shortly, or check your account.') }}
    </p>
    <a href="{{ route('account.dashboard') }}" class="btn btn-ghost" style="width:100%;margin-top:24px;display:block;text-align:center">{{ __('Go to My Account') }}</a>
  @endif
</div>

@push('styles')
<style>
.ring{width:84px;height:84px;border:3px solid var(--gold);border-radius:50%;margin:0 auto 18px;position:relative}
.tick{position:absolute;left:50%;top:50%;transform:translate(-50%,-50%);font-size:34px;color:var(--gold)}
</style>
@endpush
@endsection
