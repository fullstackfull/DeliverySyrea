<!-- ===== Call To Action Section ===== -->
<section class="section">
    <div class="container">
        <div class="cta">
            <div>
                <h2 class="lang-ar">{{ __('levels.cta_title') }}</h2>
                <h2 class="lang-en">{{ __('levels.cta_title') }}</h2>
                <p class="lang-ar">{{ __('levels.cta_description') }}</p>
                <p class="lang-en">{{ __('levels.cta_description') }}</p>
            </div>
            <a class="btn cta-btn" href="{{ url('/#pricing') }}">
                <span class="lang-ar">{{ __('levels.see_plans_pricing') }}</span>
                <span class="lang-en">{{ __('levels.see_plans_pricing') }}</span>
            </a>
        </div>
    </div>
</section>

<!-- ===== CTA CSS ===== -->
<style>
    .cta {
        background: linear-gradient(135deg, var(--orange) 0%, var(--orange-deep) 100%);
        color: #fff;
        border-radius: 22px;
        padding: 58px 48px;
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 30px;
        flex-wrap: wrap;
    }

    .cta::after {
        content: "";
        position: absolute;
        inset-inline-end: -60px;
        top: 50%;
        transform: translateY(-50%);
        width: 300px;
        height: 300px;
        border-radius: 50%;
        border: 30px solid rgba(255, 255, 255, .12);
    }

    .cta h2 {
        font-size: clamp(1.3rem, 2.6vw, 1.75rem);
        font-weight: 800;
        max-width: 540px;
        position: relative;
        z-index: 1;
        color: #fff;
        margin: 0;
    }

    .cta p {
        opacity: .9;
        margin-top: 8px;
        font-size: .94rem;
        position: relative;
        z-index: 1;
    }

    .cta-btn {
        background: #fff !important;
        color: var(--orange-deep) !important;
        position: relative;
        z-index: 1;
        padding: 14px 28px !important;
        font-size: 1rem !important;
    }

    .cta-btn:hover {
        background: var(--ink) !important;
        color: #fff !important;
    }

    /* ===== Responsive ===== */
    @media (max-width: 760px) {
        .cta {
            padding: 44px 28px;
            text-align: center;
            justify-content: center;
        }

        .cta h2 {
            text-align: center;
        }
    }
</style>