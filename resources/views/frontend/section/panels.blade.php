<!-- ===== Three Panels Section ===== -->
<section class="section panels" id="panels">
    <div class="container">
        
        <!-- Section Head -->
        <div class="section-head" style="margin: 0 auto 46px; text-align: center;">
            <span class="eyebrow" style="justify-content: center; color: #F8A47F;">
                <span class="lang-ar">{{ __('levels.three_control_panels') }}</span>
                <span class="lang-en">{{ __('levels.three_control_panels') }}</span>
            </span>
            <h2 class="lang-ar" style="color: #fff;">{{ __('levels.dedicated_panel_every_role') }}</h2>
            <h2 class="lang-en" style="color: #fff;">{{ __('levels.dedicated_panel_every_role') }}</h2>
            <p class="lang-ar" style="color: #B8ADA4;">{{ __('levels.panels_description') }}</p>
            <p class="lang-en" style="color: #B8ADA4;">{{ __('levels.panels_description') }}</p>
        </div>

        <!-- Panels Grid -->
        <div class="panel-grid">
            
            <!-- Admin Panel -->
            <div class="panel-card">
                <span class="tag lang-ar">{{ __('levels.admin_panel_tag') }}</span>
                <span class="tag lang-en">{{ __('levels.admin_panel_tag') }}</span>
                <h3 class="lang-ar">{{ __('levels.platform_admin') }}</h3>
                <h3 class="lang-en">{{ __('levels.platform_admin') }}</h3>
                <p class="lang-ar">{{ __('levels.platform_admin_desc') }}</p>
                <p class="lang-en">{{ __('levels.platform_admin_desc') }}</p>
                <ul>
                    <li class="lang-ar">{{ __('levels.admin_item_1') }}</li>
                    <li class="lang-ar">{{ __('levels.admin_item_2') }}</li>
                    <li class="lang-ar">{{ __('levels.admin_item_3') }}</li>
                    <li class="lang-ar">{{ __('levels.admin_item_4') }}</li>
                    <li class="lang-en">{{ __('levels.admin_item_1') }}</li>
                    <li class="lang-en">{{ __('levels.admin_item_2') }}</li>
                    <li class="lang-en">{{ __('levels.admin_item_3') }}</li>
                    <li class="lang-en">{{ __('levels.admin_item_4') }}</li>
                </ul>
            </div>

            <!-- Company Panel -->
            <div class="panel-card">
                <span class="tag lang-ar">{{ __('levels.company_panel_tag') }}</span>
                <span class="tag lang-en">{{ __('levels.company_panel_tag') }}</span>
                <h3 class="lang-ar">{{ __('levels.courier_company') }}</h3>
                <h3 class="lang-en">{{ __('levels.courier_company') }}</h3>
                <p class="lang-ar">{{ __('levels.courier_company_desc') }}</p>
                <p class="lang-en">{{ __('levels.courier_company_desc') }}</p>
                <ul>
                    <li class="lang-ar">{{ __('levels.company_item_1') }}</li>
                    <li class="lang-ar">{{ __('levels.company_item_2') }}</li>
                    <li class="lang-ar">{{ __('levels.company_item_3') }}</li>
                    <li class="lang-ar">{{ __('levels.company_item_4') }}</li>
                    <li class="lang-en">{{ __('levels.company_item_1') }}</li>
                    <li class="lang-en">{{ __('levels.company_item_2') }}</li>
                    <li class="lang-en">{{ __('levels.company_item_3') }}</li>
                    <li class="lang-en">{{ __('levels.company_item_4') }}</li>
                </ul>
            </div>

            <!-- Merchant Panel -->
            <div class="panel-card">
                <span class="tag lang-ar">{{ __('levels.merchant_panel_tag') }}</span>
                <span class="tag lang-en">{{ __('levels.merchant_panel_tag') }}</span>
                <h3 class="lang-ar">{{ __('levels.merchant') }}</h3>
                <h3 class="lang-en">{{ __('levels.merchant') }}</h3>
                <p class="lang-ar">{{ __('levels.merchant_desc') }}</p>
                <p class="lang-en">{{ __('levels.merchant_desc') }}</p>
                <ul>
                    <li class="lang-ar">{{ __('levels.merchant_item_1') }}</li>
                    <li class="lang-ar">{{ __('levels.merchant_item_2') }}</li>
                    <li class="lang-ar">{{ __('levels.merchant_item_3') }}</li>
                    <li class="lang-ar">{{ __('levels.merchant_item_4') }}</li>
                    <li class="lang-en">{{ __('levels.merchant_item_1') }}</li>
                    <li class="lang-en">{{ __('levels.merchant_item_2') }}</li>
                    <li class="lang-en">{{ __('levels.merchant_item_3') }}</li>
                    <li class="lang-en">{{ __('levels.merchant_item_4') }}</li>
                </ul>
            </div>

        </div>
    </div>
</section>

<!-- ===== Panels CSS ===== -->
<style>
    .panels {
        background: var(--ink);
        color: #fff;
    }

    .panel-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 22px;
    }

    .panel-card {
        background: var(--ink-2);
        border: 1px solid #3A322B;
        border-radius: var(--radius);
        padding: 30px 26px;
        position: relative;
        overflow: hidden;
        transition: transform .25s, border-color .25s;
    }

    .panel-card::before {
        content: "";
        position: absolute;
        top: 0;
        inset-inline-start: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(to left, var(--orange), transparent);
    }

    html[dir="ltr"] .panel-card::before {
        background: linear-gradient(to right, var(--orange), transparent);
    }

    .panel-card:hover {
        transform: translateY(-4px);
        border-color: var(--orange);
    }

    .panel-card .tag {
        font-size: .72rem;
        color: var(--orange);
        font-weight: 600;
        letter-spacing: .08em;
        font-family: 'Alexandria', sans-serif;
    }

    .panel-card h3 {
        font-size: 1.08rem;
        font-weight: 700;
        margin: 10px 0 6px;
        color: #fff;
    }

    .panel-card p {
        font-size: .87rem;
        color: #B8ADA4;
        margin: 12px 0 18px;
    }

    .panel-card ul {
        list-style: none;
        font-size: .85rem;
        color: #D9D0C8;
        padding: 0;
        margin: 0;
    }

    .panel-card li {
        display: flex;
        gap: 9px;
        align-items: flex-start;
        margin-bottom: 8px;
    }

    .panel-card li::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: var(--orange);
        margin-top: 10px;
        flex-shrink: 0;
    }

    /* ===== Responsive ===== */
    @media (max-width: 960px) {
        .panel-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 760px) {
        .panel-grid {
            grid-template-columns: 1fr;
        }
    }
</style>