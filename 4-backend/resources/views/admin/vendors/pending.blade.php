@extends('layouts.admin')
@section('title', 'Vendor Approvals')

@section('content')
<div class="topbar">
  <div><h1>{{ __('Pending Vendor Approvals') }}</h1><div class="sub">{{ $profiles->total() }} {{ __('awaiting KYC review') }}</div></div>
</div>

@if ($profiles->isEmpty())
  <div class="panelbox reveal"><p style="color:var(--muted);padding:14px 0">{{ __('No vendors currently awaiting approval.') }}</p></div>
@else
  @foreach ($profiles as $profile)
    <div class="panelbox reveal">
      <h2>{{ $profile->shop_name }} <span style="font-size:12px;color:var(--muted)">— {{ $profile->user->name ?? '—' }}</span></h2>
      <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:10px;font-size:13.5px;color:var(--muted);margin:10px 0">
        <div>{{ __('Region') }}: <span style="color:var(--ivory)">{{ $profile->region ?? '—' }}</span></div>
        <div>{{ __('Nationality') }}: <span style="color:var(--ivory)">{{ ucfirst($profile->nationality) }}</span></div>
        <div>{{ __('Registration fee') }}: <span style="color:{{ $profile->registration_paid_at ? 'var(--green)' : 'var(--magenta)' }}">{{ $profile->registration_paid_at ? __('Paid ✓') : __('Not paid') }}</span></div>
        <div>
          @if ($profile->nationality === 'ghanaian')
            {{ __('Ghana Card') }}: <span style="color:{{ $profile->ghana_card_path ? 'var(--green)' : 'var(--magenta)' }}">{{ $profile->ghana_card_path ? __('Uploaded ✓') : __('Missing') }}</span>
          @else
            {{ __('Passport') }}: <span style="color:{{ $profile->passport_path ? 'var(--green)' : 'var(--magenta)' }}">{{ $profile->passport_path ? __('Uploaded ✓') : __('Missing') }}</span>
          @endif
        </div>
      </div>

      @if ($profile->ghana_card_path || $profile->passport_path || $profile->business_cert_path)
        <div style="display:flex;gap:10px;margin-bottom:14px;flex-wrap:wrap">
          @if ($profile->ghana_card_path)<a href="{{ asset('storage/'.$profile->ghana_card_path) }}" target="_blank" class="qbtn">{{ __('View Ghana Card') }}</a>@endif
          @if ($profile->passport_path)<a href="{{ asset('storage/'.$profile->passport_path) }}" target="_blank" class="qbtn">{{ __('View Passport') }}</a>@endif
          @if ($profile->business_cert_path)<a href="{{ asset('storage/'.$profile->business_cert_path) }}" target="_blank" class="qbtn">{{ __('View Business Cert.') }}</a>@endif
        </div>
      @endif

      <div style="display:flex;gap:10px">
        <form method="POST" action="{{ route('admin.vendors.approve', $profile) }}">
          @csrf
          <button type="submit" class="btn btn-gold mini">{{ __('Approve') }}</button>
        </form>
        <form method="POST" action="{{ route('admin.vendors.reject', $profile) }}" onsubmit="return collectReason(this)">
          @csrf
          <input type="hidden" name="reason" class="reason-input">
          <button type="submit" class="btn btn-ghost mini">{{ __('Reject') }}</button>
        </form>
      </div>
    </div>
  @endforeach
  <div class="pagination">{{ $profiles->links() }}</div>
@endif

@push('scripts')
<script>
function collectReason(form) {
  const reason = prompt('{{ __('Reason for rejection (sent to the vendor by email):') }}');
  if (!reason) return false;
  form.querySelector('.reason-input').value = reason;
  return true;
}
</script>
@endpush

@push('styles')
<style>
.pagination{margin-top:16px}
</style>
@endpush
@endsection
