<!-- ===== Store Integrations Section ===== -->
<section class="section integrations" id="integrations">
    <div class="container">
        
        <!-- Section Head -->
        <div class="section-head" style="margin: 0 auto 46px; text-align: center;">
            <span class="eyebrow" style="justify-content: center;">
                <span class="lang-ar">{{ __('levels.store_integrations') }}</span>
                <span class="lang-en">{{ __('levels.store_integrations') }}</span>
            </span>
            <h2 class="lang-ar">{{ __('levels.connect_online_store') }}</h2>
            <h2 class="lang-en">{{ __('levels.connect_online_store') }}</h2>
            <p class="lang-ar">{{ __('levels.integrations_description') }}</p>
            <p class="lang-en">{{ __('levels.integrations_description') }}</p>
        </div>

        <!-- Integrations Grid -->
        <div class="int-grid">
            <div class="int-card">
                <div class="logo-badge" style="background:#5B2D90">Zid</div>
                <h3 class="lang-ar">زد</h3>
                <h3 class="lang-en">Zid</h3>
                <p class="lang-ar">{{ __('levels.zid_description') }}</p>
                <p class="lang-en">{{ __('levels.zid_description') }}</p>
            </div>
            <div class="int-card">
                <div class="logo-badge" style="background:#0EA5A4">Salla</div>
                <h3 class="lang-ar">سلة</h3>
                <h3 class="lang-en">Salla</h3>
                <p class="lang-ar">{{ __('levels.salla_description') }}</p>
                <p class="lang-en">{{ __('levels.salla_description') }}</p>
            </div>
            <div class="int-card">
                <div class="logo-badge" style="background:#95BF47">S</div>
                <h3 class="lang-ar">شوبيفاي</h3>
                <h3 class="lang-en">Shopify</h3>
                <p class="lang-ar">{{ __('levels.shopify_description') }}</p>
                <p class="lang-en">{{ __('levels.shopify_description') }}</p>
            </div>
            <div class="int-card">
                <div class="logo-badge" style="background:#7F54B3">W</div>
                <h3 class="lang-ar">ووكومرس</h3>
                <h3 class="lang-en">WooCommerce</h3>
                <p class="lang-ar">{{ __('levels.woocommerce_description') }}</p>
                <p class="lang-en">{{ __('levels.woocommerce_description') }}</p>
            </div>
            <div class="int-card">
                <div class="logo-badge" style="background:#191512">API</div>
                <h3 class="lang-ar">واجهة API مفتوحة</h3>
                <h3 class="lang-en">Open API</h3>
                <p class="lang-ar">{{ __('levels.open_api_description') }}</p>
                <p class="lang-en">{{ __('levels.open_api_description') }}</p>
            </div>
        </div>

        <!-- Info Note -->
        <div class="int-note">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"/>
                <path d="M12 16v-4M12 8h.01"/>
            </svg>
            <div class="lang-ar">
                <b>{{ __('levels.how_it_works') }}</b> {{ __('levels.how_it_works_text') }}
            </div>
            <div class="lang-en">
                <b>{{ __('levels.how_it_works') }}</b> {{ __('levels.how_it_works_text') }}
            </div>
        </div>

    </div>
</section>

<!-- ===== Integrations CSS ===== -->
<style>
    .integrations {
        background: #fff;
        border-top: 1px solid var(--line);
        border-bottom: 1px solid var(--line);
    }

    .int-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 18px;
    }

    .int-card {
        border: 1px solid var(--line);
        border-radius: var(--radius);
        padding: 26px 18px;
        text-align: center;
        background: var(--paper);
        transition: transform .2s, border-color .2s, box-shadow .2s;
    }

    .int-card:hover {
        transform: translateY(-4px);
        border-color: var(--orange);
        box-shadow: 0 16px 36px -22px rgba(241, 90, 36, .45);
    }

    .int-card .logo-badge {
        width: 58px;
        height: 58px;
        border-radius: 16px;
        margin: 0 auto 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Alexandria', sans-serif;
        font-weight: 800;
        font-size: 1.2rem;
        color: #fff;
    }

    .int-card h3 {
        font-size: .96rem;
        font-weight: 700;
        color: var(--ink);
    }

    .int-card p {
        font-size: .79rem;
        color: var(--muted);
        margin-top: 6px;
        line-height: 1.5;
    }

    .int-note {
        margin-top: 30px;
        background: var(--orange-soft);
        border: 1px dashed var(--orange);
        border-radius: var(--radius);
        padding: 20px 24px;
        font-size: .89rem;
        color: var(--ink-2);
        display: flex;
        gap: 14px;
        align-items: flex-start;
    }

    .int-note svg {
        flex-shrink: 0;
        margin-top: 3px;
        color: var(--orange-deep);
    }

    /* ===== Responsive ===== */
    @media (max-width: 960px) {
        .int-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    @media (max-width: 760px) {
        .int-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 480px) {
        .int-grid {
            grid-template-columns: 1fr;
        }
    }
</style>