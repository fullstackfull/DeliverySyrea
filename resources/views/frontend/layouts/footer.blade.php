<!-- ===== Footer (New Design) ===== -->
<footer>
    <div class="container">
        <div class="foot-grid">
            
            {{-- Logo + About --}}
            <div>
                <a class="brand" href="{{ url('/') }}" style="color:#fff;margin-bottom:14px">
                    <img src="{{ settings()->light_logo_image }}" alt="Logo" style="height: 40px; width: auto;">
                    <span>{{ settings()->name }}</span>
                </a>
                <p style="font-size:.86rem;margin-top:12px;max-width:280px">
                    {!! section(\App\Enums\SectionType::ABOUT,'about_us') !!}
                </p>
                
                {{-- Download App --}}
                <h4 style="margin-top:20px">
                    <span class="lang-ar">{{ __('levels.download_app') }}</span>
                    <span class="lang-en">{{ __('levels.download_app') }}</span>
                </h4>
                <div class="d-flex gap-2 mt-3">
                    <a href="{{ section(\App\Enums\SectionType::APP_LINK,'playstore_link') }}" 
                       class="app-icon" title="Play Store">
                        <i class="{{ section(\App\Enums\SectionType::APP_LINK,'playstore_icon') }}"></i>
                    </a>
                    <a href="{{ section(\App\Enums\SectionType::APP_LINK,'ios_link') }}" 
                       class="app-icon" title="App Store">
                        <i class="{{ section(\App\Enums\SectionType::APP_LINK,'ios_icon') }}"></i>
                    </a>
                </div>
            </div>

            {{-- Services / Plans --}}
            <div>
                <h4>
                    <span class="lang-ar">
                        {{ tenant() ? __('levels.available_services') : __('levels.pricing') }}
                    </span>
                    <span class="lang-en">
                        {{ tenant() ? __('levels.available_services') : __('levels.pricing') }}
                    </span>
                </h4>
                <ul>
                    @if (tenant())
                        @foreach ($take_services as $service)
                            <li><a href="#">{{ $service->title }}</a></li>
                        @endforeach
                    @else
                        @foreach ($plans as $plan)
                            <li><a href="#">{{ $plan->name }}</a></li>
                        @endforeach
                    @endif
                </ul>
            </div>

            {{-- About Links --}}
            <div>
                <h4>
                    <span class="lang-ar">{{ __('levels.about') }}</span>
                    <span class="lang-en">{{ __('levels.about') }}</span>
                </h4>
                <ul>
                    <li><a href="{{ route('get.faq.index') }}">{{ __('levels.faq') }}</a></li>
                    <li><a href="{{ route('aboutus.index') }}">{{ __('levels.about_us') }}</a></li>
                    <li><a href="{{ route('contact.send.page') }}">{{ __('levels.contact_us') }}</a></li>
                    <li><a href="{{ route('privacy.policy.index') }}">{{ __('levels.privacy_policy') }}</a></li>
                    <li><a href="{{ route('termsof.condition.index') }}">{{ __('levels.terms_of_use') }}</a></li>
                </ul>
            </div>

            {{-- Subscribe + Social --}}
            <div>
                <h4>
                    <span class="lang-ar">{{ __('levels.social') }}</span>
                    <span class="lang-en">{{ __('levels.social') }}</span>
                </h4>
                
                {{-- Subscribe Form --}}
                <p style="font-size:.86rem;margin-bottom:12px">
                    {{ section(\App\Enums\SectionType::SUBSCRIBE,'subscribe_description') }}
                </p>
                
                <form action="{{ route('subscribe.store') }}" method="post" class="subscribe-form">
                    @csrf
                    <div class="subscribe-input">
                        <input type="email" 
                               class="form-control"
                               placeholder="{{ __('placeholder.enter_email') }}" 
                               name="email" 
                               required>
                        <button type="submit" class="subscribe-btn">
                            <i class="fa fa-paper-plane"></i>
                        </button>
                    </div>
                </form>
                
                @error('email')
                    <small class="text-warning" style="display:block;margin-top:6px">{{ $message }}</small>
                @enderror

                {{-- Social Links --}}
                <div class="d-flex flex-wrap gap-2 mt-3">
                    @foreach ($social_links as $social)
                        <a href="{{ $social->link }}" 
                           class="social-icon"
                           title="{{ $social->name }}">
                            <i class="{{ $social->icon }}"></i>
                        </a>
                    @endforeach
                </div>
            </div>

        </div>

        {{-- Footer Bottom --}}
        <div class="foot-bottom">
            <span>
                <span class="lang-ar">{{ @settings()->copyright }}</span>
                <span class="lang-en">{{ @settings()->copyright }}</span>
            </span>
            
            {{-- Language Switcher --}}
            <div class="d-flex gap-3">
                <a href="{{ route('setlocalization','en') }}" class="@if(app()->getLocale() == 'en') active @endif">
                    🇺🇸 English
                </a>
                <a href="{{ route('setlocalization','ar') }}" class="@if(app()->getLocale() == 'ar') active @endif">
                    🇸🇦 العربية
                </a>
            </div>
            
            <span>
                <span class="lang-ar">صُنع بشغف لقطاع التوصيل 🚀</span>
                <span class="lang-en">Built with passion for delivery 🚀</span>
            </span>
        </div>
    </div>
</footer>

<!-- ===== Footer CSS (New Design) ===== -->
<style>
    /* ===== Footer ===== */
    footer {
        background: var(--ink);
        color: #B8ADA4;
        padding: 60px 0 30px;
        margin-top: 84px;
    }

    .foot-grid {
        display: grid;
        grid-template-columns: 1.4fr 1fr 1fr 1fr;
        gap: 36px;
        margin-bottom: 44px;
    }

    footer h4 {
        color: #fff;
        font-size: .92rem;
        font-weight: 700;
        margin-bottom: 16px;
        font-family: 'Alexandria', sans-serif;
    }

    footer ul {
        list-style: none;
        font-size: .86rem;
        padding: 0;
        margin: 0;
    }

    footer li {
        margin-bottom: 10px;
    }

    footer a {
        color: #B8ADA4;
        text-decoration: none;
        transition: color .2s;
    }

    footer a:hover {
        color: var(--orange);
    }

    /* ===== Brand in Footer ===== */
    footer .brand {
        display: flex;
        align-items: center;
        gap: 11px;
        font-family: 'Alexandria', sans-serif;
        font-weight: 800;
        font-size: 1.08rem;
        color: #fff;
    }

    footer .brand img {
        height: 40px;
        width: auto;
    }

    /* ===== App Icons ===== */
    .app-icon {
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.1);
        color: white;
        transition: all .3s;
        font-size: 1.2rem;
    }

    .app-icon:hover {
        background: var(--orange);
        color: #fff;
        transform: translateY(-3px);
    }

    /* ===== Social Icons ===== */
    .social-icon {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.1);
        color: white;
        transition: all .3s;
        font-size: 1rem;
    }

    .social-icon:hover {
        background: var(--orange);
        color: #fff;
        transform: translateY(-3px);
    }

    /* ===== Subscribe Form ===== */
    .subscribe-form {
        margin-bottom: 16px;
    }

    .subscribe-input {
        display: flex;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: 999px;
        overflow: hidden;
        transition: border-color .2s;
    }

    .subscribe-input:focus-within {
        border-color: var(--orange);
    }

    .subscribe-input input {
        flex: 1;
        border: none;
        outline: none;
        padding: 10px 18px;
        font-family: inherit;
        font-size: .88rem;
        color: #fff;
        background: transparent;
    }

    .subscribe-input input::placeholder {
        color: rgba(255, 255, 255, 0.5);
    }

    .subscribe-btn {
        background: var(--orange);
        color: #fff;
        border: none;
        padding: 10px 18px;
        cursor: pointer;
        transition: background .2s;
        font-size: 1rem;
    }

    .subscribe-btn:hover {
        background: var(--orange-deep);
    }

    /* ===== Footer Bottom ===== */
    .foot-bottom {
        border-top: 1px solid #3A322B;
        padding-top: 24px;
        font-size: .8rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
    }

    .foot-bottom a {
        color: #B8ADA4;
        transition: color .2s;
    }

    .foot-bottom a:hover,
    .foot-bottom a.active {
        color: var(--orange);
    }

    /* ===== Responsive ===== */
    @media (max-width: 960px) {
        .foot-grid {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 760px) {
        footer {
            padding: 48px 0 24px;
            margin-top: 58px;
        }

        .foot-grid {
            grid-template-columns: 1fr;
            gap: 30px;
        }

        .foot-bottom {
            flex-direction: column;
            text-align: center;
        }
    }
</style>