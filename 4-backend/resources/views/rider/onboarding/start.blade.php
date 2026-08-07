@extends('layouts.app')
@section('title', 'Ride for Okatakyie')

@section('content')
<div class="authcard reveal" style="max-width:560px;margin:50px auto">
  <h1 style="font-family:var(--disp);font-size:22px;margin-bottom:6px">{{ __('Ride for Okatakyie') }}</h1>
  <p style="font-size:13px;color:var(--muted);margin-bottom:18px">
    {{ __('Registration is free. You keep 80% of every delivery, with a minimum fare and per-km rates set so longer trips always earn you more.') }}
  </p>

  <form method="POST" action="{{ route('rider.onboarding.store') }}" enctype="multipart/form-data">
    @csrf
    <label class="al">{{ __('Vehicle type') }}</label>
    <div class="roles">
      @foreach (['motorbike' => '🏍 '.__('Motorbike'), 'pickup' => '🛻 '.__('Pickup'), 'truck' => '🚚 '.__('Truck')] as $value => $label)
        <label class="role @if(old('vehicle_type') === $value) on @endif">
          <input type="radio" name="vehicle_type" value="{{ $value }}" @checked(old('vehicle_type') === $value) required hidden>{{ $label }}
        </label>
      @endforeach
    </div>
    @error('vehicle_type')<p style="color:var(--magenta);font-size:12.5px;margin-top:6px">{{ $message }}</p>@enderror

    <label class="al">{{ __('Vehicle registration number') }}</label>
    <input class="ai" name="vehicle_registration" value="{{ old('vehicle_registration') }}" maxlength="30" required placeholder="{{ __('e.g. GR-4521-22') }}">

    <label class="al">{{ __('MoMo number for payouts') }}</label>
    <input class="ai" name="momo_number" value="{{ old('momo_number') }}" maxlength="20" required>

    <label class="al">{{ __('Nationality') }}</label>
    <div class="roles">
      @foreach (['ghanaian' => '🇬🇭 '.__('Ghanaian'), 'foreign' => '🌍 '.__('Foreign national')] as $value => $label)
        <label class="role @if(old('nationality') === $value) on @endif">
          <input type="radio" name="nationality" value="{{ $value }}" @checked(old('nationality') === $value) required hidden>{{ $label }}
        </label>
      @endforeach
    </div>
    @error('nationality')<p style="color:var(--magenta);font-size:12.5px;margin-top:6px">{{ $message }}</p>@enderror

    <label class="al">{{ __('Driver\'s licence') }} <small style="color:var(--muted)">({{ __('required for every rider') }})</small></label>
    <input class="ai" type="file" name="license" accept=".jpg,.jpeg,.png,.pdf" required>
    @error('license')<p style="color:var(--magenta);font-size:12.5px;margin-top:6px">{{ $message }}</p>@enderror

    <label class="al">{{ __('Ghana Card') }} <small style="color:var(--muted)">({{ __('required if Ghanaian') }})</small></label>
    <input class="ai" type="file" name="ghana_card" accept=".jpg,.jpeg,.png,.pdf">

    <label class="al">{{ __('Certified passport copy') }} <small style="color:var(--muted)">({{ __('required if foreign national') }})</small></label>
    <input class="ai" type="file" name="passport" accept=".jpg,.jpeg,.png,.pdf">

    <label class="al">{{ __('Photo of your vehicle') }}</label>
    <input class="ai" type="file" name="vehicle_photo" accept=".jpg,.jpeg,.png" required>
    @error('vehicle_photo')<p style="color:var(--magenta);font-size:12.5px;margin-top:6px">{{ $message }}</p>@enderror

    <button class="btn btn-gold" style="width:100%;margin-top:18px">{{ __('Submit Application') }}</button>
  </form>
</div>

@push('scripts')
<script>
document.querySelectorAll('.role').forEach(function(role){
  role.addEventListener('click', function(){
    var group = role.closest('.roles');
    group.querySelectorAll('.role').forEach(function(r){ r.classList.remove('on'); });
    role.classList.add('on');
  });
});
</script>
@endpush
@endsection
