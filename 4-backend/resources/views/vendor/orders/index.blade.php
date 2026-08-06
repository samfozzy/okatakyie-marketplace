@extends('layouts.vendor')
@section('title', 'Orders')

@section('content')
<div class="topbar">
  <div><h1>{{ __('Your Orders') }}</h1><div class="sub">{{ $orders->total() }} {{ __('total') }}</div></div>
</div>

<div class="panelbox reveal">
  @if ($orders->isEmpty())
    <p style="color:var(--muted);padding:14px 0">{{ __('No orders yet.') }}</p>
  @else
    <table class="dt">
      <tr><th>{{ __('Order') }}</th><th>{{ __('Items') }}</th><th>{{ __('Total') }}</th><th>{{ __('Status') }}</th><th>{{ __('Delivery') }}</th><th></th></tr>
      @foreach ($orders as $order)
        <tr>
          <td>#{{ $order->number }}</td>
          <td>{{ $order->items->pluck('name')->implode(', ') }}</td>
          <td class="price">@price($order->total_pesewas)</td>
          <td>
            <span class="pill @if(in_array($order->status, ['released'])) p-ok @elseif(in_array($order->status, ['paid','packing'])) p-new @else p-esc @endif">
              {{ ['paid' => __('Paid · Pack'), 'packing' => __('Packing'), 'in_transit' => __('In Transit ✈'), 'delivered' => __('Delivered'), 'released' => __('Released ✓')][$order->status] ?? ucfirst($order->status) }}
            </span>
          </td>
          <td>
            @if ($order->delivery)
              {{ $order->delivery->number }} · {{ ucfirst($order->delivery->status) }}
            @else
              —
            @endif
          </td>
          <td>
            @if ($order->status === 'paid' && ! $order->delivery)
              <form method="POST" action="{{ route('vendor.orders.pickup', $order) }}">
                @csrf
                <select name="vehicle_type" style="margin-right:6px">
                  <option value="motorbike">{{ __('Motorbike') }}</option>
                  <option value="pickup">{{ __('Pickup') }}</option>
                  <option value="truck">{{ __('Truck') }}</option>
                </select>
                <button type="submit" class="btn btn-gold mini">{{ __('Request Pickup') }}</button>
              </form>
            @endif
          </td>
        </tr>
      @endforeach
    </table>
    <div class="pagination">{{ $orders->links() }}</div>
  @endif
</div>

@push('styles')
<style>
.pagination{margin-top:16px}
</style>
@endpush
@endsection
