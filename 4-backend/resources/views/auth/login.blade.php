@extends('layouts.app')
@section('title', 'Sign In')
@section('content')
<div class="authcard" style="max-width:440px;margin:60px auto">
  <h1 style="font-family:var(--disp);font-size:22px;margin-bottom:20px">Sign In</h1>
  <form method="POST" action="{{ route('login') }}">
    @csrf
    <label class="al">Email</label>
    <input class="ai" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
    @error('email')<p style="color:var(--magenta);font-size:12.5px;margin-top:6px">{{ $message }}</p>@enderror
    <label class="al">Password</label>
    <input class="ai" type="password" name="password" required autocomplete="current-password">
    <div class="arow">
      <label class="acheck"><input type="checkbox" name="remember" checked><i></i>Remember me</label>
      <a href="{{ route('password.request') }}" style="font-size:12.5px;color:var(--glow)">Forgot password?</a>
    </div>
    <button class="btn btn-gold" style="width:100%">Sign In</button>
  </form>
  <p class="anote">New here? <a href="{{ route('register') }}" style="color:#D2A442">Create an account</a></p>
</div>
@endsection
