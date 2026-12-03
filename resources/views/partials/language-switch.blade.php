<style>
    .language-switcher { display: inline-flex; align-items: center; gap: 4px; padding: 4px; border: 1px solid #dbeafe; border-radius: 999px; background: #fff; }
    .language-switcher form { margin: 0; }
    .language-switcher button { display: inline-flex; align-items: center; gap: 6px; min-height: 34px; padding: 5px 10px; border: 0; border-radius: 999px; background: transparent; color: #475569; font: inherit; font-size: 13px; font-weight: 700; cursor: pointer; }
    .language-switcher button[aria-pressed="true"] { background: #eaf2ff; color: #155eef; }
    .language-switcher svg { width: 20px; height: 14px; border-radius: 2px; box-shadow: 0 0 0 1px #00000012; }
    @media (max-width: 380px) { .language-switcher button { padding-inline: 7px; font-size: 12px; } }
</style>
<div class="language-switcher" role="group" aria-label="{{ __('Choose language') }}">
    <form action="{{ route('language.switch') }}" method="post">
        @csrf
        <input type="hidden" name="locale" value="fr">
        <button type="submit" aria-label="Français" aria-pressed="{{ app()->getLocale() === 'fr' ? 'true' : 'false' }}" title="Français">
            <svg viewBox="0 0 30 20" aria-hidden="true"><rect width="10" height="20" fill="#1b3f8b"/><rect x="10" width="10" height="20" fill="#fff"/><rect x="20" width="10" height="20" fill="#ed2939"/></svg>
            <span>FR</span>
        </button>
    </form>
    <form action="{{ route('language.switch') }}" method="post">
        @csrf
        <input type="hidden" name="locale" value="en">
        <button type="submit" aria-label="English" aria-pressed="{{ app()->getLocale() === 'en' ? 'true' : 'false' }}" title="English">
            <svg viewBox="0 0 60 30" aria-hidden="true">
                <rect width="60" height="30" fill="#012169"/>
                <path d="M0 0 60 30M60 0 0 30" stroke="#fff" stroke-width="6"/>
                <path d="M0 0 60 30M60 0 0 30" stroke="#c8102e" stroke-width="2.5"/>
                <path d="M30 0v30M0 15h60" stroke="#fff" stroke-width="10"/>
                <path d="M30 0v30M0 15h60" stroke="#c8102e" stroke-width="5"/>
            </svg>
            <span>EN</span>
        </button>
    </form>
</div>
