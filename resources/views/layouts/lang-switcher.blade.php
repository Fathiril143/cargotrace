@php
    $currentLocale = app()->getLocale();
    $locales = [
        'id' => ['code' => 'ID', 'name' => __('Bahasa Indonesia')],
        'en' => ['code' => 'EN', 'name' => __('English')],
        'ms' => ['code' => 'MS', 'name' => __('Bahasa Melayu')],
        'es' => ['code' => 'ES', 'name' => __('Español')],
    ];
@endphp
<div class="lang-switcher no-print" data-lang-switcher>
    <button type="button" class="lang-trigger" aria-haspopup="true" aria-expanded="false" aria-label="{{ __('Bahasa') }}">
        <i data-lucide="globe" style="width:15px;height:15px;color:var(--primary);"></i>
        <span class="font-mono" style="font-size:12px;font-weight:700;">{{ strtoupper($currentLocale) }}</span>
        <i data-lucide="chevron-down" style="width:13px;height:13px;color:var(--text-muted);"></i>
    </button>
    <div class="lang-menu" role="menu">
        @foreach($locales as $code => $meta)
            <a
                href="{{ route('locale.switch', $code) }}"
                class="lang-option {{ $currentLocale === $code ? 'active' : '' }}"
                role="menuitem"
                onclick="try{localStorage.setItem('cargotrace_locale','{{ $code }}')}catch(e){}"
            >
                <span class="lang-code font-mono">{{ $meta['code'] }}</span>
                <span class="lang-name">{{ $meta['name'] }}</span>
                @if($currentLocale === $code)
                    <i data-lucide="check" style="width:14px;height:14px;color:var(--primary);margin-left:auto;"></i>
                @endif
            </a>
        @endforeach
    </div>
</div>
