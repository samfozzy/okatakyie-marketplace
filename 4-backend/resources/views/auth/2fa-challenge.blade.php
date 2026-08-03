@extends('layouts.app')
@section('title', 'Two-factor verification')
@section('content')
<div class="authcard" style="max-width:400px;margin:60px auto;text-align:center">
  <h1 style="font-family:var(--disp);font-size:20px;margin-bottom:14px">Verify it's you</h1>
  <form method="POST" action="{{ route('2fa.verify') }}">@csrf
    <input class="ai" name="code" placeholder="6-digit code or recovery code" style="text-align:center" autofocus required>
    @error('code')<p style="color:var(--magenta);font-size:12.5px;margin-top:6px">{{ $message }}</p>@enderror
    <button class="btn btn-gold" style="width:100%;margin-top:14px">Verify</button>
  </form>
</div>
@endsection
