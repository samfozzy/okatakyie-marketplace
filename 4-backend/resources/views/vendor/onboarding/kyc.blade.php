@extends('layouts.app')
@section('title', 'Verify Your Identity')

@section('content')
<div class="authcard reveal" style="max-width:560px;margin:50px auto">
  <h1 style="font-family:var(--disp);font-size:22px;margin-bottom:6px">{{ __('Verify Your Identity') }}</h1>
  <p style="font-size:13px;color:var(--muted);margin-bottom:18px">
    {{ __('Ghanaian vendors verify with a Ghana Card. Foreign nationals verify with a certified copy of their passport. This keeps every buyer\'s escrow protection real.') }}
  </p>

  <form method="POST" action="{{ route('vendor.onboarding.kyc', $profile) }}" enctype="multipart/form-data">
    @csrf
    <label class="al">{{ __('Nationality') }}</label>
    <div class="roles">
      @foreach (['ghanaian' => '🇬🇭 '.__('Ghanaian'), 'foreign' => '🌍 '.__('Foreign national')] as $value => $label)
        <label class="role @if(old('nationality') === $value) on @endif">
          <input type="radio" name="nationality" value="{{ $value }}" @checked(old('nationality') === $value) required hidden>{{ $label }}
        </label>
      @endforeach
    </div>
    @error('nationality')<p style="color:var(--magenta);font-size:12.5px;margin-top:6px">{{ $message }}</p>@enderror

    <label class="al">{{ __('Ghana Card') }} <small style="color:var(--muted)">({{ __('required if Ghanaian') }})</small></label>
    <input class="ai" type="file" name="ghana_card" accept=".jpg,.jpeg,.png,.pdf">
    @error('ghana_card')<p style="color:var(--magenta);font-size:12.5px;margin-top:6px">{{ $message }}</p>@enderror

    <label class="al">{{ __('Certified passport copy') }} <small style="color:var(--muted)">({{ __('required if foreign national') }})</small></label>
    <input class="ai" type="file" name="passport" accept=".jpg,.jpeg,.png,.pdf">
    @error('passport')<p style="color:var(--magenta);font-size:12.5px;margin-top:6px">{{ $message }}</p>@enderror

    <label class="al">{{ __('Business certificate') }} <small style="color:var(--muted)">({{ __('optional') }})</small></label>
    <input class="ai" type="file" name="business_cert" accept=".jpg,.jpeg,.png,.pdf">

    <button class="btn btn-gold" style="width:100%;margin-top:18px">{{ __('Submit for Review') }}</button>
  </form>
</div>

@push('scripts')
<script>
document.querySelectorAll('.role').forEach(function(role){
  role.addEventListener('click', function(){
    document.querySelectorAll('.role').forEach(function(r){ r.classList.remove('on'); });
    role.classList.add('on');
  });
});
</script>
@endpush
@endsection
