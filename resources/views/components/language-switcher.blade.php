{{-- resources/views/components/language-switcher.blade.php --}}
<div class="language-switcher">
    <button class="language-btn" onclick="toggleLanguageMenu()">
        <i class="fas fa-globe"></i>
        <span>{{ strtoupper(app()->getLocale()) }}</span>
        <i class="fas fa-chevron-down"></i>
    </button>
    <div class="language-menu" id="languageMenu">
        <a href="{{ route('locale', 'en') }}" class="language-item {{ app()->getLocale() == 'en' ? 'active' : '' }}">
            <span class="flag">🇬🇧</span>
            <span class="language-name">English</span>
            @if(app()->getLocale() == 'en')
                <i class="fas fa-check"></i>
            @endif
        </a>
        <a href="{{ route('locale', 'fr') }}" class="language-item {{ app()->getLocale() == 'fr' ? 'active' : '' }}">
            <span class="flag">🇫🇷</span>
            <span class="language-name">Français</span>
            @if(app()->getLocale() == 'fr')
                <i class="fas fa-check"></i>
            @endif
        </a>
    </div>
</div>

<style>
.language-switcher {
    position: relative;
    display: inline-block;
}

.language-btn {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    background: rgba(255,255,255,0.1);
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 8px;
    color: white;
    cursor: pointer;
    transition: all 0.3s ease;
}

.language-btn:hover {
    background: rgba(255,255,255,0.2);
}

.language-menu {
    position: absolute;
    top: 100%;
    right: 0;
    margin-top: 8px;
    background: white;
    border-radius: 8px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.15);
    min-width: 180px;
    display: none;
    padding: 8px 0;
    z-index: 1000;
}

.language-menu.show {
    display: block;
}

.language-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 16px;
    color: #1a1a2e;
    text-decoration: none;
    transition: background 0.3s ease;
}

.language-item:hover {
    background: #f8faff;
    text-decoration: none;
}

.language-item.active {
    background: rgba(102, 126, 234, 0.05);
    color: #667eea;
}

.language-item .flag {
    font-size: 20px;
}

.language-item .language-name {
    flex: 1;
    font-size: 14px;
}

.language-item .fa-check {
    color: #667eea;
}
</style>

<script>
function toggleLanguageMenu() {
    const menu = document.getElementById('languageMenu');
    menu.classList.toggle('show');
}

// Close menu when clicking outside
document.addEventListener('click', function(event) {
    const switcher = document.querySelector('.language-switcher');
    if (switcher && !switcher.contains(event.target)) {
        document.getElementById('languageMenu').classList.remove('show');
    }
});
</script>