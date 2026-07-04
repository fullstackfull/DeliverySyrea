<!-- ===== Mobile Apps Section ===== -->
<section class="section apps" id="apps">
    <div class="container">
        
        <!-- Section Head -->
        <div class="section-head" style="margin: 0 auto 46px; text-align: center;">
            <span class="eyebrow" style="justify-content: center; color: #F8A47F;">
                <span class="lang-ar">{{ __('levels.mobile_apps') }}</span>
                <span class="lang-en">{{ __('levels.mobile_apps') }}</span>
            </span>
            <h2 class="lang-ar" style="color: #fff;">{{ __('levels.download_app_for_role') }}</h2>
            <h2 class="lang-en" style="color: #fff;">{{ __('levels.download_app_for_role') }}</h2>
            <p class="lang-ar" style="color: #B8ADA4;">{{ __('levels.apps_description') }}</p>
            <p class="lang-en" style="color: #B8ADA4;">{{ __('levels.apps_description') }}</p>
        </div>

        <!-- Apps Grid -->
        <div class="app-grid">
            
            <!-- Merchant App -->
            <div class="app-card">
                <div class="app-icon">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                        <path d="M3 6h18M16 10a4 4 0 0 1-8 0"/>
                    </svg>
                </div>
                <h3 class="lang-ar">{{ __('levels.merchant_app') }}</h3>
                <h3 class="lang-en">{{ __('levels.merchant_app') }}</h3>
                <p class="lang-ar">{{ __('levels.merchant_app_desc') }}</p>
                <p class="lang-en">{{ __('levels.merchant_app_desc') }}</p>
                <div class="store-btns">
                    <a class="store-btn" href="#" aria-label="Google Play">
                        <i class="fab fa-google-play"></i>
                        <div>
                            <small class="lang-ar">{{ __('levels.get_it_on') }}</small>
                            <small class="lang-en">{{ __('levels.get_it_on') }}</small>
                            <b>{{ __('levels.google_play') }}</b>
                        </div>
                    </a>
                    <a class="store-btn" href="#" aria-label="App Store">
                        <i class="fab fa-apple"></i>
                        <div>
                            <small class="lang-ar">{{ __('levels.download_on_the') }}</small>
                            <small class="lang-en">{{ __('levels.download_on_the') }}</small>
                            <b>{{ __('levels.app_store') }}</b>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Driver App -->
            <div class="app-card">
                <div class="app-icon">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="1" y="6" width="14" height="11" rx="1"/>
                        <path d="M15 9h4l3 4v4h-7zM7.5 20.5a2 2 0 1 0 0-4 2 2 0 0 0 0 4zM18.5 20.5a2 2 0 1 0 0-4 2 2 0 0 0 0 4z"/>
                    </svg>
                </div>
                <h3 class="lang-ar">{{ __('levels.driver_app') }}</h3>
                <h3 class="lang-en">{{ __('levels.driver_app') }}</h3>
                <p class="lang-ar">{{ __('levels.driver_app_desc') }}</p>
                <p class="lang-en">{{ __('levels.driver_app_desc') }}</p>
                <div class="store-btns">
                    <a class="store-btn" href="#" aria-label="Google Play">
                        <i class="fab fa-google-play"></i>
                        <div>
                            <small class="lang-ar">{{ __('levels.get_it_on') }}</small>
                            <small class="lang-en">{{ __('levels.get_it_on') }}</small>
                            <b>{{ __('levels.google_play') }}</b>
                        </div>
                    </a>
                    <a class="store-btn" href="#" aria-label="App Store">
                        <i class="fab fa-apple"></i>
                        <div>
                            <small class="lang-ar">{{ __('levels.download_on_the') }}</small>
                            <small class="lang-en">{{ __('levels.download_on_the') }}</small>
                            <b>{{ __('levels.app_store') }}</b>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Shipping Company App -->
            <div class="app-card">
                <div class="app-icon">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 21h18M5 21V7l7-4 7 4v14M9 9h2M9 13h2M13 9h2M13 13h2M11 21v-4h2v4"/>
                    </svg>
                </div>
                <h3 class="lang-ar">{{ __('levels.shipping_company_app') }}</h3>
                <h3 class="lang-en">{{ __('levels.shipping_company_app') }}</h3>
                <p class="lang-ar">{{ __('levels.shipping_company_desc') }}</p>
                <p class="lang-en">{{ __('levels.shipping_company_desc') }}</p>
                <div class="store-btns">
                    <a class="store-btn" href="#" aria-label="Google Play">
                        <i class="fab fa-google-play"></i>
                        <div>
                            <small class="lang-ar">{{ __('levels.get_it_on') }}</small>
                            <small class="lang-en">{{ __('levels.get_it_on') }}</small>
                            <b>{{ __('levels.google_play') }}</b>
                        </div>
                    </a>
                    <a class="store-btn" href="#" aria-label="App Store">
                        <i class="fab fa-apple"></i>
                        <div>
                            <small class="lang-ar">{{ __('levels.download_on_the') }}</small>
                            <small class="lang-en">{{ __('levels.download_on_the') }}</small>
                            <b>{{ __('levels.app_store') }}</b>
                        </div>
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ===== Apps CSS ===== -->
<style>
    .apps {
        background: var(--ink);
        color: #fff;
        position: relative;
        overflow: hidden;
    }

    .apps::before {
        content: "";
        position: absolute;
        top: -120px;
        inset-inline-end: -120px;
        width: 340px;
        height: 340px;
        border-radius: 50%;
        border: 26px solid rgba(241, 90, 36, .15);
    }

    .app-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 22px;
        position: relative;
        z-index: 1;
    }

    .app-card {
        background: var(--ink-2);
        border: 1px solid #3A322B;
        border-radius: var(--radius);
        padding: 30px 26px;
        display: flex;
        flex-direction: column;
        transition: transform .25s, border-color .25s;
    }

    .app-card:hover {
        transform: translateY(-4px);
        border-color: var(--orange);
    }

    .app-card .app-icon {
        width: 56px;
        height: 56px;
        border-radius: 16px;
        background: var(--orange);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 18px;
        color: #fff;
    }

    .app-card h3 {
        font-size: 1.06rem;
        font-weight: 700;
        margin-bottom: 8px;
        color: #fff;
    }

    .app-card p {
        font-size: .87rem;
        color: #B8ADA4;
        margin-bottom: 20px;
        flex: 1;
        line-height: 1.6;
    }

    .store-btns {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .store-btn {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        background: #000;
        border: 1px solid #3A322B;
        border-radius: 10px;
        padding: 8px 13px;
        transition: border-color .2s, transform .15s;
        text-decoration: none;
        color: inherit;
    }

    .store-btn:hover {
        border-color: var(--orange);
        transform: translateY(-2px);
    }

    .store-btn i {
        font-size: 1.3rem;
        color: #fff;
    }

    .store-btn div {
        line-height: 1.2;
        text-align: start;
    }

    .store-btn small {
        display: block;
        font-size: .58rem;
        color: #A89C92;
        letter-spacing: .04em;
        text-transform: uppercase;
    }

    .store-btn b {
        font-size: .8rem;
        font-family: 'Alexandria', sans-serif;
        font-weight: 600;
        color: #fff;
    }

    /* ===== Responsive ===== */
    @media (max-width: 960px) {
        .app-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 760px) {
        .app-grid {
            grid-template-columns: 1fr;
        }

        .store-btns {
            justify-content: center;
        }
    }
</style>