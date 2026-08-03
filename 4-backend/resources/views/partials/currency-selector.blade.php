{{-- One selection here persists in the session — every subsequent page renders in this currency. --}}
<form method="POST" action="{{ route('currency.set') }}" id="currencyForm">
    @csrf
    <select name="code" class="cursel" aria-label="Currency"
            onchange="document.getElementById('currencyForm').submit()">
        @foreach ($currencies as $code => $symbol)
            <option value="{{ $code }}" @selected($activeCurrency === $code)>{{ $symbol }} {{ $code }}</option>
        @endforeach
    </select>
</form>
