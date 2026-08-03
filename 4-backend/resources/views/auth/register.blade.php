@extends('layouts.app')
@section('title', 'Create Account')
@section('content')
<div class="authcard" style="max-width:520px;margin:50px auto">
  <h1 style="font-family:var(--disp);font-size:22px;margin-bottom:6px">Create Account</h1>
  <p style="font-size:13px;color:var(--muted);margin-bottom:18px">Everyone starts with one account — vendor and rider verification come next if you choose them.</p>
  <form method="POST" action="{{ route('register') }}">
    @csrf
    <label class="al">I'm joining as</label>
    <div class="roles">
      @foreach (['customer' => '🛍 Customer', 'vendor' => '🏪 Vendor', 'rider' => '🏍 Rider'] as $value => $label)
        <label class="role @if(old('intent', 'customer') === $value) on @endif">
          <input type="radio" name="intent" value="{{ $value }}" @checked(old('intent', 'customer') === $value) hidden>{{ $label }}
        </label>
      @endforeach
    </div>
    <label class="al">Full name</label><input class="ai" name="name" value="{{ old('name') }}" required>
    <label class="al">Phone (MoMo number)</label><input class="ai" name="phone" value="{{ old('phone') }}" required>
    <label class="al">Email</label><input class="ai" type="email" name="email" value="{{ old('email') }}" required>
    @error('email')<p style="color:var(--magenta);font-size:12.5px;margin-top:6px">{{ $message }}</p>@enderror
    <label class="al">Password</label><input class="ai" type="password" name="password" required autocomplete="new-password">
    <label class="al">Confirm password</label><input class="ai" type="password" name="password_confirmation" required>
    <label class="acheck" style="margin:16px 0">
      <input type="checkbox" name="terms" required><i></i>
      <span style="font-size:12.5px">I accept the <a href="{{ route('page.show', 'terms-customers') }}" style="color:var(--glow)">Terms</a> and <a href="{{ route('page.show', 'privacy-policy') }}" style="color:var(--glow)">Privacy Policy</a></span>
    </label>
    @error('terms')<p style="color:var(--magenta);font-size:12.5px">{{ $message }}</p>@enderror
    <button class="btn btn-gold" style="width:100%">Create Account</button>
  </form>
</div>
@endsection
