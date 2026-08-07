@extends('layouts.app')
@section('title', 'My Account')

@section('content')
<h1 style="font-family:var(--disp);font-size:24px;margin:30px 0 6px">{{ __('My Account') }}</h1>
<p style="color:var(--muted);font-size:14px;margin-bottom:26px">{{ $user->name }} · {{ $user->email }}</p>

<h2 style="font-family:var(--disp);font-size:18px;margin-bottom:14px">{{ __('Order History') }}</h2>
@if ($orders->isEmpty())
  <p style="color:var(--muted);font-size:14px;margin-bottom:30px">{{ __("You haven't placed any orders yet.") }} <a href="{{ route('home') }}" style="color:var(--glow)">{{ __('Start shopping') }}</a>.</p>
@else
  <div style="margin-bottom:10px">
    @foreach ($orders as $order)
      <a href="{{ route('account.orders.show', $order) }}" style="display:flex;justify-content:space-between;align-items:center;padding:14px 0;border-bottom:1px solid rgba(107,155,232,.1);text-decoration:none;color:inherit">
        <div>
          <b style="color:var(--ivory)">#{{ $order->number }}</b>
          <span style="color:var(--muted);font-size:13px"> · {{ $order->vendorProfile->shop_name ?? '—' }} · {{ $order->items->count() }} {{ __('item(s)') }}</span>
        </div>
        <div style="text-align:right">
          <div style="font-family:var(--num);color:var(--gold)">{{ $order->totalCedis() }}</div>
          <div style="font-size:11.5px;color:var(--muted)">{{ ucfirst(str_replace('_', ' ', $order->status)) }}</div>
        </div>
      </a>
    @endforeach
  </div>
  <div style="margin-bottom:30px">{{ $orders->links() }}</div>
@endif

<h2 style="font-family:var(--disp);font-size:18px;margin-bottom:14px">{{ __('Delivery Addresses') }}</h2>
@forelse ($addresses as $address)
  <div style="display:flex;justify-content:space-between;align-items:flex-start;padding:12px 0;border-bottom:1px solid rgba(107,155,232,.1)">
    <div>
      <b style="color:var(--ivory)">{{ $address->label }}</b>
      @if ($address->is_default)<span style="color:var(--green);font-size:11.5px;margin-left:6px">{{ __('Default') }}</span>@endif
      <div style="color:var(--muted);font-size:13px;margin-top:2px">{{ $address->recipient_name }} · {{ $address->line1 }}, {{ $address->city }}, {{ $address->region }}</div>
      <div style="color:var(--muted);font-size:13px">{{ $address->recipient_phone }}</div>
    </div>
    <div style="display:flex;gap:8px;white-space:nowrap">
      @unless ($address->is_default)
        <form method="POST" action="{{ route('account.addresses.default', $address) }}">
          @csrf
          <button type="submit" class="btn btn-ghost" style="padding:6px 12px;font-size:11px">{{ __('Set Default') }}</button>
        </form>
      @endunless
      <form method="POST" action="{{ route('account.addresses.destroy', $address) }}" onsubmit="return confirm('{{ __('Remove this address?') }}')">
        @csrf @method('DELETE')
        <button type="submit" class="btn btn-ghost" style="padding:6px 12px;font-size:11px">{{ __('Remove') }}</button>
      </form>
    </div>
  </div>
@empty
  <p style="color:var(--muted);font-size:14px">{{ __('No saved addresses yet — add one below so checkout is ready to go.') }}</p>
@endforelse

<details style="margin-top:16px">
  <summary style="cursor:pointer;color:var(--glow);font-size:14px">{{ __('+ Add a new address') }}</summary>
  <form method="POST" action="{{ route('account.addresses.store') }}" style="margin-top:14px;max-width:480px">
    @csrf
    <label class="al">{{ __('Label') }} <small style="color:var(--muted)">({{ __('e.g. Home, Office') }})</small></label>
    <input class="ai" name="label" maxlength="40" placeholder="Home">

    <label class="al">{{ __('Recipient name') }}</label>
    <input class="ai" name="recipient_name" required maxlength="120">

    <label class="al">{{ __('Recipient phone') }}</label>
    <input class="ai" name="recipient_phone" required maxlength="20">

    <label class="al">{{ __('Address') }}</label>
    <input class="ai" name="line1" required maxlength="255">

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
      <input class="ai" name="city" required maxlength="80" placeholder="{{ __('City') }}">
      <input class="ai" name="region" required maxlength="60" placeholder="{{ __('Region') }}">
    </div>

    <label class="al">{{ __('GPS pin') }} <small style="color:var(--muted)">({{ __('optional, improves delivery accuracy') }})</small></label>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
      <input class="ai" type="number" step="0.0000001" name="latitude" placeholder="{{ __('Latitude') }}">
      <input class="ai" type="number" step="0.0000001" name="longitude" placeholder="{{ __('Longitude') }}">
    </div>

    <button class="btn btn-gold" style="width:100%;margin-top:16px">{{ __('Save Address') }}</button>
  </form>
</details>
@endsection
