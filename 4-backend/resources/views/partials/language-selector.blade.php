{{-- One selection persists in the session; SetLocale applies it to every page. --}}
<form method="POST" action="{{ route('language.set') }}" id="langForm">
    @csrf
    <select name="locale" class="cursel" aria-label="Language"
            onchange="document.getElementById('langForm').submit()">
        @foreach (['en' => '🌐 EN', 'fr' => 'Français', 'es' => 'Español', 'de' => 'Deutsch', 'zh' => '中文'] as $code => $label)
            <option value="{{ $code }}" @selected(app()->getLocale() === $code)>{{ $label }}</option>
        @endforeach
    </select>
</form>
