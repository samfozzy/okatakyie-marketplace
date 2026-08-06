@extends('layouts.app')
@section('title', 'Application Received')

@section('content')
<div class="authcard reveal" style="max-width:520px;margin:50px auto;text-align:center">
  @php($profile = auth()->user()->vendorProfile)

  <h1 style="font-family:var(--disp);font-size:22px;margin-bottom:10px">{{ __('Application Received') }}</h1>

  @if ($profile)
    <p style="color:var(--ivory);margin-bottom:6px"><b>{{ $profile->shop_name }}</b></p>
    <p style="color:var(--muted);font-size:14px;margin-bottom:18px">
      @if ($profile->status === 'pending_kyc')
        {{ __('Your documents are with our team for review — usually within 24 hours. We\'ll email you the moment your shop goes live.') }}
      @elseif ($profile->status === 'pending_payment')
        {{ __('Your registration is waiting on the GH₵300 fee.') }}
        <a href="{{ route('vendor.onboarding.pay', $profile) }}" style="color:var(--glow)">{{ __('Complete payment') }}</a>
      @elseif ($profile->status === 'approved')
        {{ __('Your shop is live!') }}
        <a href="{{ route('vendor.dashboard') }}" style="color:var(--glow)">{{ __('Go to your dashboard') }}</a>
      @else
        {{ __('Status') }}: {{ ucfirst(str_replace('_', ' ', $profile->status)) }}
      @endif
    </p>
  @else
    <p style="color:var(--muted);font-size:14px;margin-bottom:18px">{{ __('We could not find a vendor application on your account.') }}</p>
  @endif

  <a href="{{ route('home') }}" class="btn btn-ghost">{{ __('Back to Okatakyie') }}</a>
</div>
@endsection
