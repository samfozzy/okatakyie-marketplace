@extends('layouts.vendor')
@section('title', 'Earnings')

@section('content')
<div class="topbar">
  <div><h1>{{ __('Earnings') }}</h1><div class="sub">{{ __('Your balance and settlement history') }}</div></div>
</div>

<div class="kpis reveal">
  <div class="kpi"><label>{{ __('Available Balance') }}</label><div class="v">@price($wallet->available_pesewas)</div></div>
  <div class="kpi"><label>{{ __('In Escrow (pending)') }}</label><div class="v">@price($wallet->held_pesewas)</div></div>
</div>

@if ($introRate['active'])
<div class="panelbox reveal" style="border-color:rgba(0,200,83,.4)">
  <h2 style="color:var(--green)">{{ __('Introductory 10% Rate — Live') }}</h2>
  <p style="color:var(--muted);margin-top:8px">
    {{ __('This applies for the first') }} {{ $introRate['threshold'] }} {{ __('released orders platform-wide.') }}
    {{ $introRate['released'] }} {{ __('used so far') }} · {{ $introRate['remaining'] }} {{ __('remaining.') }}
  </p>
</div>
@endif

<div class="panelbox reveal">
  <h2>💳 {{ __('Payout Method') }}</h2>
  <form method="POST" action="{{ route('vendor.payout-method') }}" class="pform">
    @csrf
    <div class="pmrow">
      @foreach (['mtn' => 'MTN MoMo', 'telecel' => 'Telecel Cash', 'at' => 'AT Money', 'bank' => 'Bank'] as $val => $label)
        <button type="submit" name="settlement_network" value="{{ $val }}" class="qbtn @if(auth()->user()->vendorProfile->settlement_network === $val) on @endif">
          {{ $label }}{{ auth()->user()->vendorProfile->settlement_network === $val ? ' ✓' : '' }}
        </button>
      @endforeach
    </div>
    <label style="margin-top:12px">{{ __('MoMo number (if applicable)') }}<input type="text" name="settlement_momo_number" value="{{ auth()->user()->vendorProfile->settlement_momo_number }}"></label>
    <label>{{ __('Bank details (if applicable)') }}<input type="text" name="settlement_bank_details" value="{{ auth()->user()->vendorProfile->settlement_bank_details }}"></label>
  </form>
</div>

<div class="panelbox reveal">
  <h2>{{ __('Withdraw') }}</h2>
  <form method="POST" action="{{ route('vendor.earnings.withdraw') }}" class="pform" style="max-width:320px">
    @csrf
    <label>{{ __('Amount (GH₵, min 20)') }}<input type="number" name="amount_cedis" min="20" step="0.01" required></label>
    <button type="submit" class="btn btn-gold">{{ __('Request Withdrawal') }}</button>
  </form>
</div>

<div class="panelbox reveal">
  <h2>{{ __('Ledger') }}</h2>
  @if ($entries->isEmpty())
    <p style="color:var(--muted);padding:14px 0">{{ __('No transactions yet.') }}</p>
  @else
    <table class="dt">
      <tr><th>{{ __('Date') }}</th><th>{{ __('Memo') }}</th><th>{{ __('Amount') }}</th></tr>
      @foreach ($entries as $entry)
        <tr>
          <td>{{ $entry->created_at->format('j M Y') }}</td>
          <td>{{ $entry->memo ?? ucfirst($entry->reference_type ?? '—') }}</td>
          <td class="price" style="color:{{ $entry->direction === 'credit' ? 'var(--green)' : 'var(--magenta)' }}">
            {{ $entry->direction === 'credit' ? '+' : '−' }}@price($entry->amount_pesewas)
          </td>
        </tr>
      @endforeach
    </table>
    <div class="pagination">{{ $entries->links() }}</div>
  @endif
</div>

@push('styles')
<style>
.pform{display:flex;flex-direction:column;gap:12px}
.pform label{display:flex;flex-direction:column;gap:6px;font-size:13px;color:var(--muted)}
.pform input{background:var(--nebula);border:1px solid rgba(255,255,255,.12);border-radius:8px;padding:10px 12px;color:var(--ivory);font-family:var(--body);font-size:14px}
.pagination{margin-top:16px}
</style>
@endpush
@endsection
