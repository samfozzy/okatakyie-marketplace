@extends('layouts.app')
@section('title', 'Set New Password')

@section('content')
<div class="authcard reveal" style="max-width:440px;margin:60px auto">
  <h1 style="font-family:var(--disp);font-size:20px;margin-bottom:16px">{{ __('Set New Password') }}</h1>

  <form method="POST" action="{{ route('password.update') }}">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">

    <label class="al">{{ __('Email') }}</label>
    <input class="ai" type="email" name="email" value="{{ old('email', $email) }}" required>
    @error('email')<p style="color:var(--magenta);font-size:12.5px;margin-top:6px">{{ $message }}</p>@enderror

    <label class="al">{{ __('New password') }}</label>
    <input class="ai" type="password" name="password" required autocomplete="new-password">
    @error('password')<p style="color:var(--magenta);font-size:12.5px;margin-top:6px">{{ $message }}</p>@enderror

    <label class="al">{{ __('Confirm new password') }}</label>
    <input class="ai" type="password" name="password_confirmation" required autocomplete="new-password">

    <button class="btn btn-gold" style="width:100%;margin-top:16px">{{ __('Update Password') }}</button>
  </form>
</div>
@endsection
