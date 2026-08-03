@extends('layouts.app')
@section('title', 'Set up two-factor')
@section('content')
<div class="authcard" style="max-width:440px;margin:50px auto;text-align:center">
  <h1 style="font-family:var(--disp);font-size:20px;margin-bottom:8px">Secure your staff account</h1>
  <p style="color:var(--muted);font-size:13px;margin-bottom:16px">Scan this in Google Authenticator, Authy, or 1Password, then enter the 6-digit code.</p>
  <img src="{{ $qrUrl }}" alt="2FA QR" style="width:180px;height:180px;background:#fff;padding:8px;border-radius:12px;margin:0 auto 10px">
  <p style="font-family:var(--num);font-size:11px;color:var(--muted);word-break:break-all;margin-bottom:16px">Manual key: {{ $secret }}</p>
  <form method="POST" action="{{ route('2fa.confirm') }}">@csrf
    <input class="ai" name="code" inputmode="numeric" maxlength="6" placeholder="123456" style="text-align:center;letter-spacing:.4em" required>
    @error('code')<p style="color:var(--magenta);font-size:12.5px;margin-top:6px">{{ $message }}</p>@enderror
    <button class="btn btn-gold" style="width:100%;margin-top:14px">Enable Two-Factor</button>
  </form>
</div>
@endsection
