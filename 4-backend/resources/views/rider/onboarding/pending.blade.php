@extends('layouts.app')
@section('title', 'Application Received')

@section('content')
<div class="authcard reveal" style="max-width:520px;margin:50px auto;text-align:center">
  @php($profile = auth()->user()->riderProfile)

  <h1 style="font-family:var(--disp);font-size:22px;margin-bottom:10px">{{ __('Application Received') }}</h1>

  @if ($profile)
    <p style="color:var(--ivory);margin-bottom:6px"><b>{{ ucfirst($profile->vehicle_type) }}</b> · {{ $profile->vehicle_registration }}</p>
    <p style="color:var(--muted);font-size:14px;margin-bottom:18px">
      @if ($profile->status === 'pending')
        {{ __('Your documents are with our team — approval usually takes 24 hours. Registration is free, and you keep 80% of every delivery.') }}
      @elseif ($profile->status === 'approved')
        {{ __('You\'re approved and ready to ride!') }}
        <a href="{{ route('rider.dashboard') }}" style="color:var(--glow)">{{ __('Go to your dashboard') }}</a>
      @else
        {{ __('Status') }}: {{ ucfirst($profile->status) }}
      @endif
    </p>
  @else
    <p style="color:var(--muted);font-size:14px;margin-bottom:18px">{{ __('We could not find a rider application on your account.') }}</p>
  @endif

  <a href="{{ route('home') }}" class="btn btn-ghost">{{ __('Back to Okatakyie') }}</a>
</div>
@endsection
