@extends('layouts.vendor')
@section('title', 'Products')

@section('content')
<div class="topbar">
  <div><h1>{{ __('Your Products') }}</h1><div class="sub">{{ $products->total() }} {{ __('total') }}</div></div>
  <div class="ava"><button type="button" class="btn btn-gold mini" onclick="document.getElementById('addProductForm').classList.toggle('open')">+ {{ __('Add Product') }}</button></div>
</div>

<div class="panelbox reveal" id="addProductForm" style="display:none">
  <h2>{{ __('New Product') }}</h2>
  <form method="POST" action="{{ route('vendor.products.store') }}" enctype="multipart/form-data" class="pform">
    @csrf
    <label>{{ __('Name') }}<input type="text" name="name" required maxlength="180" value="{{ old('name') }}"></label>
    <label>{{ __('Description') }}<textarea name="description" required maxlength="8000">{{ old('description') }}</textarea></label>
    <label>{{ __('Category') }}
      <select name="category_id" required>
        <option value="">{{ __('Choose a category') }}</option>
        @foreach ($categories as $category)
          <option value="{{ $category->id }}">{{ $category->name }}</option>
        @endforeach
      </select>
    </label>
    <div class="frow">
      <label>{{ __('Price (GH₵)') }}<input type="number" name="price_cedis" step="0.01" min="1" required></label>
      <label>{{ __('Compare-at price (GH₵)') }} <small>({{ __('optional') }})</small><input type="number" name="compare_at_cedis" step="0.01"></label>
      <label>{{ __('Stock') }}<input type="number" name="stock" min="0" required></label>
      <label>{{ __('Weight (kg)') }} <small>({{ __('optional') }})</small><input type="number" name="weight_kg" step="0.01" min="0.01"></label>
    </div>
    <label>{{ __('Region of origin') }} <small>({{ __('optional') }})</small><input type="text" name="region_of_origin" maxlength="60"></label>
    <div class="crow">
      <label><input type="checkbox" name="is_handmade" value="1"> {{ __('Handmade') }}</label>
      <label><input type="checkbox" name="price_includes_delivery" value="1"> {{ __('Price includes delivery') }}</label>
      <label><input type="checkbox" name="ships_international" value="1"> {{ __('Ships internationally') }}</label>
    </div>
    <label>{{ __('Photos (1–8)') }}<input type="file" name="images[]" multiple accept="image/*" required></label>
    <button type="submit" class="btn btn-gold">{{ __('Submit for Review') }}</button>
  </form>
</div>

<div class="panelbox reveal">
  @if ($products->isEmpty())
    <p style="color:var(--muted);padding:14px 0">{{ __("You haven't listed any products yet.") }}</p>
  @else
    <table class="dt">
      <tr><th>{{ __('Product') }}</th><th>{{ __('Price') }}</th><th>{{ __('Stock') }}</th><th>{{ __('Status') }}</th><th></th></tr>
      @foreach ($products as $product)
        <tr>
          <td style="display:flex;align-items:center;gap:10px">
            @if ($product->images->first())
              <img src="{{ asset('storage/'.$product->images->first()->path) }}" alt="" style="width:40px;height:40px;object-fit:cover;border-radius:6px">
            @endif
            {{ $product->name }}
          </td>
          <td class="price">@price($product->price_pesewas)</td>
          <td>{{ $product->stock }}</td>
          <td>
            <span class="pill @if($product->status === 'active') p-ok @elseif($product->status === 'pending_review') p-new @else p-esc @endif">
              {{ ucfirst(str_replace('_', ' ', $product->status)) }}
            </span>
          </td>
          <td>
            <form method="POST" action="{{ route('vendor.products.destroy', $product) }}" onsubmit="return confirm('{{ __('Remove this product?') }}')">
              @csrf @method('DELETE')
              <button type="submit" class="btn btn-ghost mini">{{ __('Remove') }}</button>
            </form>
          </td>
        </tr>
      @endforeach
    </table>
    <div class="pagination">{{ $products->links() }}</div>
  @endif
</div>

@push('styles')
<style>
.pform{display:flex;flex-direction:column;gap:14px;max-width:640px}
.pform label{display:flex;flex-direction:column;gap:6px;font-size:13px;color:var(--muted)}
.pform input,.pform textarea,.pform select{background:var(--nebula);border:1px solid rgba(255,255,255,.12);border-radius:8px;padding:10px 12px;color:var(--ivory);font-family:var(--body);font-size:14px}
.pform textarea{min-height:100px;resize:vertical}
.frow{display:grid;grid-template-columns:repeat(2,1fr);gap:14px}
.crow{display:flex;gap:20px;flex-wrap:wrap;font-size:13px;color:var(--ivory)}
.crow label{flex-direction:row;align-items:center;gap:8px;color:var(--ivory)}
#addProductForm.open{display:block !important}
.pagination{margin-top:16px}
.pagination nav{display:flex;gap:6px;justify-content:center}
</style>
@endpush
@endsection
