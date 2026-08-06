@extends('layouts.admin')
@section('title', 'Chat Oversight')

@section('content')
<div class="topbar">
  <div><h1>💬 {{ __('Chat Oversight — Dispute Desk') }}</h1><div class="sub">{{ __('Read-only · every admin view is audit-logged · disclosed in the Privacy Policy') }}</div></div>
</div>

<div class="panelbox reveal">
  <form method="GET" action="{{ route('admin.chats.index') }}" style="display:flex;gap:10px;margin-bottom:12px">
    <input type="text" name="q" value="{{ $q }}" placeholder="{{ __('Search by order # or participant… e.g. OKT-20841') }}" style="flex:1;background:var(--void);border:1px solid rgba(107,155,232,.3);border-radius:11px;color:var(--ivory);font-size:13px;padding:11px 14px;outline:0">
    <button type="submit" class="btn btn-ghost" style="padding:11px 18px">{{ __('Search') }}</button>
  </form>

  @if ($conversations->isEmpty())
    <p style="color:var(--muted);padding:14px 0">{{ __('No conversations found.') }}</p>
  @else
    <table class="dt">
      <tr><th>{{ __('Customer') }}</th><th>{{ __('Vendor') }}</th><th>{{ __('Order') }}</th><th>{{ __('Messages') }}</th><th>{{ __('Last activity') }}</th><th></th></tr>
      @foreach ($conversations as $conv)
        <tr>
          <td>{{ $conv->customer->name ?? '—' }}</td>
          <td>{{ $conv->vendorProfile->shop_name ?? '—' }}</td>
          <td>
            @if ($conv->order)
              #{{ $conv->order->number }}
              @if ($conv->order->status === 'disputed')<span class="pill p-warn" style="margin-left:6px">{{ __('Disputed') }}</span>@endif
            @else — @endif
          </td>
          <td>{{ $conv->messages_count }}</td>
          <td>{{ $conv->last_message_at?->diffForHumans(null, true) ?? '—' }}</td>
          <td><a href="{{ route('admin.chats.show', $conv) }}" class="btn btn-ghost mini">{{ __('Open') }}</a></td>
        </tr>
      @endforeach
    </table>
    <div class="pagination">{{ $conversations->appends(['q' => $q])->links() }}</div>
  @endif
</div>

@push('styles')
<style>
.pagination{margin-top:16px}
</style>
@endpush
@endsection
