<!-- ===== Navigation (New Design) ===== -->
<header>
    <div class="container nav">
        <!-- Brand / Logo -->
        <a class="brand" href="{{ url('/') }}" aria-label="{{ settings()->name }}">
            <img src="{{ settings()->logo_image }}" alt="Logo" style="height: 42px; width: auto;">
            <span>{{ settings()->name }}</span>
        </a>

        <!-- Desktop Navigation Links -->
        <nav class="nav-links" id="navLinks">
            <a href="{{ url('/') }}" class="@if(request()->is('/')) active @endif">
                {{ __('levels.home') }}
            </a>
            <a href="{{ url('/#pricing') }}" class="@if(request()->is('pricing')) active @endif">
                {{ __('levels.pricing') }}
            </a>
            <a href="{{ route('tracking.index') }}" class="@if(request()->is('tracking')) active @endif">
                {{ __('levels.tracking') }}
            </a>
            <a href="{{ route('get.blogs') }}" class="@if(request()->is('get-blogs')) active @endif">
                {{ __('levels.blogs') }}
            </a>
            <a href="{{ route('aboutus.index') }}" class="@if(request()->is('about-us')) active @endif">
                {{ __('levels.about') }}
            </a>
            <a href="{{ route('contact.send.page') }}" class="@if(request()->is('contact-send')) active @endif">
                {{ __('levels.contact') }}
            </a>
        </nav>

        <!-- Right Actions -->
        <div class="nav-actions">
            <!-- Language Switch - Uses Laravel Route like Footer -->
<a href="{{ app()->getLocale() == 'ar' ? route('setlocalization','en') : route('setlocalization','ar') }}" 
   class="lang-switch" 
   aria-label="Switch language">
    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <circle cx="12" cy="12" r="10"/>
        <path d="M2 12h20M12 2a15 15 0 0 1 0 20 15 15 0 0 1 0-20z"/>
    </svg>
    @if(app()->getLocale() == 'ar')
        EN
    @else
        عربي
    @endif
</a>

            <!-- Auth Buttons -->
            @if(Auth::check())
                <div class="dropdown">
                    <a class="btn dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-user-circle"></i>
                        {{ Auth::user()->name }}
                    </a>
                    <ul class="dropdown-menu user-dropdown">
                        <li>
                            <a class="dropdown-item" href="{{ route('dashboard.index') }}">
                                <i class="fa fa-home"></i>
                                {{ __('levels.dashboard') }}
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('logout') }}"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-power-off"></i>
                                {{ __('menus.logout') }}
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </li>
                    </ul>
                </div>
            @else
                <a href="{{ route('login') }}" class="btn btn-ghost">
                    {{ __('levels.login') }}
                </a>
                @if (tenant())
                    <a href="{{ route('merchant.sign-up') }}" class="btn">
                        {{ __('levels.register') }}
                    </a>
                @else
                    <a href="{{ route('company.sign-up') }}" class="btn">
                        {{ __('levels.register') }}
                    </a>
                @endif
            @endif

            <!-- Mobile Menu Toggle -->
            <button class="menu-toggle" aria-label="Menu" onclick="document.getElementById('navLinks').classList.toggle('open')">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </div>
</header>

<!-- ===== Navbar CSS (New Design) ===== -->
<style>
    /* ===== Header ===== */
    header {
        position: sticky;
        top: 0;
        z-index: 50;
        background: rgba(251, 248, 245, .92);
        backdrop-filter: blur(10px);
        border-bottom: 1px solid var(--line);
    }

    .nav {
        display: flex;
        align-items: center;
        justify-content: space-between;
        height: 72px;
        gap: 14px;
    }

    /* ===== Brand ===== */
    .brand {
        display: flex;
        align-items: center;
        gap: 11px;
        font-family: 'Alexandria', sans-serif;
        font-weight: 800;
        font-size: 1.08rem;
        flex-shrink: 0;
        color: var(--ink);
    }

    .brand img {
        height: 42px;
        width: auto;
    }

    /* ===== Nav Links ===== */
    .nav-links {
        display: flex;
        gap: 20px;
        font-weight: 500;
        font-size: .9rem;
    }

    .nav-links a {
        color: var(--ink-2);
        transition: color .2s;
        white-space: nowrap;
        position: relative;
    }

    .nav-links a:hover,
    .nav-links a.active {
        color: var(--orange-deep);
    }

    .nav-links a.active::after {
        content: '';
        position: absolute;
        bottom: -6px;
        left: 0;
        right: 0;
        height: 2px;
        background: var(--orange);
        border-radius: 2px;
    }

    /* ===== Nav Actions ===== */
    .nav-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-shrink: 0;
    }

    /* ===== Menu Toggle (Mobile) ===== */
    .menu-toggle {
        display: none;
        background: none;
        border: none;
        font-size: 1.55rem;
        color: var(--ink);
        cursor: pointer;
        padding: 8px;
    }

    /* ===== Dropdown ===== */
    .dropdown {
        position: relative;
    }

    .dropdown-toggle {
        background: var(--orange-soft) !important;
        color: var(--orange-deep) !important;
        border: 1.5px solid var(--orange) !important;
    }

    .dropdown-toggle:hover {
        background: var(--orange) !important;
        color: #fff !important;
    }

    .dropdown-menu {
        position: absolute;
        top: 100%;
        right: 0;
        margin-top: 8px;
        background: #fff;
        border: 1px solid var(--line);
        border-radius: var(--radius);
        box-shadow: 0 10px 30px -10px rgba(25, 21, 18, .2);
        min-width: 200px;
        padding: 8px 0;
        z-index: 100;
    }

    html[dir="rtl"] .dropdown-menu {
        right: auto;
        left: 0;
    }

    .dropdown-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 18px;
        color: var(--ink-2);
        font-size: .9rem;
        transition: background .2s, color .2s;
    }

    .dropdown-item:hover {
        background: var(--orange-soft);
        color: var(--orange-deep);
    }

    /* ===== Responsive ===== */
    @media (max-width: 1060px) {
        .nav-links {
            gap: 14px;
            font-size: .84rem;
        }
    }

    @media (max-width: 760px) {
        .nav-links,
        .nav-actions .btn-ghost,
        .nav-actions .btn:not(.menu-toggle) {
            display: none;
        }

        .menu-toggle {
            display: block;
        }

        .nav-links.open {
            display: flex;
            flex-direction: column;
            position: absolute;
            top: 72px;
            right: 0;
            left: 0;
            background: var(--paper);
            border-bottom: 1px solid var(--line);
            padding: 20px 22px;
            gap: 15px;
            font-size: 1rem;
            box-shadow: 0 10px 30px -10px rgba(25, 21, 18, .15);
        }

        .nav-links.open a {
            padding: 8px 0;
        }

        .nav-links.open a.active::after {
            display: none;
        }

        .dropdown {
            display: none;
        }

        .nav-actions .btn {
            display: inline-flex;
        }
    }
</style>

<!-- ===== Language Switch Script ===== -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const langSwitch = document.getElementById('langSwitch');
        const root = document.documentElement;
        
        if (langSwitch) {
            langSwitch.addEventListener('click', function() {
                const currentLang = root.getAttribute('lang');
                const newLang = currentLang === 'ar' ? 'en' : 'ar';
                
                // Update HTML attributes
                root.setAttribute('lang', newLang);
                root.setAttribute('dir', newLang === 'ar' ? 'rtl' : 'ltr');
                
                // Update URL parameter
                try {
                    const url = new URL(window.location);
                    if (newLang === 'en') {
                        url.searchParams.set('lang', 'en');
                    } else {
                        url.searchParams.delete('lang');
                    }
                    window.history.replaceState({}, '', url);
                } catch(e) {
                    console.error('Language switch error:', e);
                }
                
                // Reload page to apply language change
                window.location.reload();
            });
        }
    });
</script>