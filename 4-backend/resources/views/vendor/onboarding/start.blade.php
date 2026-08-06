@extends('layouts.app')
@section('title', 'Sell on Okatakyie')

@section('content')
<div class="authcard reveal" style="max-width:560px;margin:50px auto">
  <h1 style="font-family:var(--disp);font-size:22px;margin-bottom:6px">{{ __('Sell on Okatakyie') }}</h1>

  @if ($foundingRemaining > 0)
    <p style="font-size:13px;color:var(--green);margin-bottom:18px">
      🏆 {{ __('Founding vendor programme') }}: <b>{{ $foundingRemaining }}</b> {{ __('of') }} {{ $foundingLimit }} {{ __('free spots left — registration fee waived.') }}
    </p>
  @else
    <p style="font-size:13px;color:var(--muted);margin-bottom:18px">
      {{ __('The founding-vendor free cohort is full. A one-time registration fee of') }} GH₵{{ number_format($registrationFeeCedis, 0) }} {{ __('applies.') }}
    </p>
  @endif

  <form method="POST" action="{{ route('vendor.onboarding.store') }}">
    @csrf
    <label class="al">{{ __('Shop name') }}</label>
    <input class="ai" name="shop_name" value="{{ old('shop_name') }}" maxlength="120" required>
    @error('shop_name')<p style="color:var(--magenta);font-size:12.5px;margin-top:6px">{{ $message }}</p>@enderror

    <label class="al">{{ __('Region') }}</label>
    <input class="ai" name="region" value="{{ old('region') }}" maxlength="60" required placeholder="{{ __('e.g. Ashanti, Greater Accra') }}">

    <label class="al">{{ __('Your story') }} <small style="color:var(--muted)">({{ __('optional') }})</small></label>
    <textarea class="ai" name="story" maxlength="2000" style="min-height:90px;resize:vertical">{{ old('story') }}</textarea>

    <label class="al">{{ __('Shop location (GPS pin)') }}</label>
    <p style="font-size:12px;color:var(--muted);margin-bottom:8px">
      {{ __('Open Google Maps, find your shop, right-click the exact spot and copy the coordinates shown at the top.') }}
    </p>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
      <input class="ai" type="number" step="0.0000001" name="latitude" value="{{ old('latitude') }}" placeholder="{{ __('Latitude, e.g. 5.6037') }}" required>
      <input class="ai" type="number" step="0.0000001" name="longitude" value="{{ old('longitude') }}" placeholder="{{ __('Longitude, e.g. -0.1870') }}" required>
    </div>
    @error('latitude')<p style="color:var(--magenta);font-size:12.5px;margin-top:6px">{{ $message }}</p>@enderror
    @error('longitude')<p style="color:var(--magenta);font-size:12.5px;margin-top:6px">{{ $message }}</p>@enderror

    <button class="btn btn-gold" style="width:100%;margin-top:18px">{{ __('Continue') }}</button>
  </form>
</div>
@endsection
