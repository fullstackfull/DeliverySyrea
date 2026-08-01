<section class="hero">
    <div class="container hero-grid">
        
        {{-- Left Content --}}
        <div>
            {{-- Eyebrow --}}
            <span class="eyebrow" style="color:#F8A47F">
                <span class="lang-ar">{{ __('levels.cloud_courier_platform') }}</span>
                <span class="lang-en">{{ __('levels.cloud_courier_platform') }}</span>
            </span>

           {{-- Main Title --}}
<h1>
    <span class="lang-ar">
        {{ __('levels.hero_title_1') }}<br>
        <em>{{ __('levels.hero_title_2') }}</em><br>
        {{ __('levels.hero_title_3') }}
    </span>
    <span class="lang-en">
        {{ __('levels.hero_title_1_en') }}<br>
        <em>{{ __('levels.hero_title_2_en') }}</em><br>
        {{ __('levels.hero_title_3_en') }}
    </span>
</h1>

{{-- Subtitle / Lead --}}
<p class="lead">
    <span class="lang-ar">{{ __('levels.hero_subtitle') }}</span>
    <span class="lang-en">{{ __('levels.hero_subtitle_en') }}</span>
</p>

            {{-- Tracking Form --}}
            <form class="track-form" action="{{ route('tracking.index') }}" method="get">
                <input type="text" 
                       name="tracking_id" 
                       placeholder="{{ __('levels.enter_tracking_id') }}" 
                       aria-label="Tracking ID">
                <button type="submit" class="btn">
                    {{ __('levels.track_now') }}
                </button>
            </form>

            {{-- Hero Stats --}}
            <div class="hero-stats">
                <div>
                    <b>3</b>
                    <span class="lang-ar">{{ __('levels.dedicated_panels') }}</span>
                    <span class="lang-en">{{ __('levels.dedicated_panels') }}</span>
                </div>
                <div>
                    <b>+100</b>
                    <span class="lang-ar">{{ __('levels.operational_features') }}</span>
                    <span class="lang-en">{{ __('levels.operational_features') }}</span>
                </div>
                <div>
                    <b>24/7</b>
                    <span class="lang-ar">{{ __('levels.live_tracking') }}</span>
                    <span class="lang-en">{{ __('levels.live_tracking') }}</span>
                </div>
                <div>
                    <b>COD</b>
                    <span class="lang-ar">{{ __('levels.cash_on_delivery') }}</span>
                    <span class="lang-en">{{ __('levels.cash_on_delivery') }}</span>
                </div>
            </div>
        </div>

        {{-- Right Visual --}}
        <div class="hero-art">
            <div class="ds-logo-container">
                <img src="https://deliverysyria.com/public/images/default/we-courier-process.png" 
                     alt="Delivery Syria Logo" 
                     class="ds-logo">
                <div class="speed-trail">
                    <div class="trail-line line1"></div>
                    <div class="trail-line line2"></div>
                    <div class="trail-line line3"></div>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- ===== Hero CSS ===== -->
<style>
    .hero {
        background: var(--ink);
        color: #fff;
        position: relative;
        overflow: visible !important;
        padding: 92px 0 106px;
    }

    .hero-grid {
        display: grid;
        grid-template-columns: 1.05fr .95fr;
        gap: 60px;
        align-items: center;
        position: relative;
        z-index: 1;
    }

    .hero h1 {
        font-size: clamp(1.85rem, 4.4vw, 2.95rem);
        font-weight: 800;
        line-height: 1.4;
    }

    .hero h1 em {
        font-style: normal;
        color: var(--orange);
    }

    .hero p.lead {
        color: #C9BFB7;
        margin: 20px 0 30px;
        font-size: 1.03rem;
        max-width: 540px;
    }

    .track-form {
        display: flex;
        background: #fff;
        border-radius: 999px;
        overflow: hidden;
        max-width: 480px;
        padding: 6px;
        gap: 6px;
        box-shadow: 0 18px 50px -18px rgba(241,90,36,.5);
    }

    .track-form input {
        flex: 1;
        border: none;
        outline: none;
        padding: 10px 20px;
        font-family: inherit;
        font-size: .94rem;
        color: var(--ink);
        background: transparent;
        min-width: 0;
    }

    .track-form .btn {
        border-radius: 999px;
        flex-shrink: 0;
    }

    .hero-stats {
        display: flex;
        gap: 34px;
        margin-top: 42px;
        flex-wrap: wrap;
    }

    .hero-stats div b {
        display: block;
        font-family: 'Alexandria', sans-serif;
        font-size: 1.5rem;
        color: var(--orange);
    }

    .hero-stats div span {
        font-size: .8rem;
        color: #A89C92;
    }

    /* ===== DS Logo Container ===== */
    .hero-art {
        position: relative;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 400px;
        overflow: visible !important;
    }

    .ds-logo-container {
        position: relative;
        width: 350px;
        height: 350px;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .ds-logo {
        max-width: 320px;
        max-height: 320px;
        object-fit: contain;
        position: relative;
        z-index: 2;
        animation: logoFloat 5s ease-in-out infinite;
        filter: drop-shadow(0 30px 70px -20px rgba(241,90,36,.55));
    }

    .speed-trail {
        position: absolute;
        right: 100%;           
        transform: translate(4.3rem, -50%); 
        top: 50%;
        width: 11.25rem;
        height: 7.5rem;
        z-index: 1;
        overflow: visible !important; 
    }

    .trail-line {
        position: absolute;
        height: 5px;
        background: var(--orange);
        border-radius: 3px;
        animation: trailMove 1.8s ease-in-out infinite;
    }

    .line1 {
        width: 100%;
        top: 20px;
        right: 0;
        animation-delay: 0s;
    }

    .line2 {
        width: 70%;
        top: 50px;
        right: 0;
        animation-delay: 0.2s;
    }

    .line3 {
        width: 45%;
        top: 80px;
        right: 0;
        animation-delay: 0.4s;
    }

    @keyframes logoFloat {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-14px); }
    }

    @keyframes trailMove {
        0%, 100% { 
            opacity: 0.3; 
            transform: scaleX(0.7); 
        }
        50% { 
            opacity: 1; 
            transform: scaleX(1); 
        }
    }

    @media (max-width: 960px) {
        .hero-grid {
            grid-template-columns: 1fr;
        }

        .hero-art {
            min-height: 300px;
            margin-top: 40px;
        }

        .ds-logo-container {
            width: 300px;
            height: 300px;
        }

        .ds-logo {
            max-width: 280px;
            max-height: 280px;
        }

        .speed-trail {
            width: 120px;
        }

        .line1 { width: 100%; }
        .line2 { width: 70%; }
        .line3 { width: 45%; }
    }

    @media (max-width: 760px) {
        .hero {
            padding: 60px 0 78px;
            overflow: hidden !important;
        }

        .hero-stats {
            gap: 24px;
        }

        .hero-stats div b {
            font-size: 1.3rem;
        }

        .speed-trail {
            display: none;
        }
    }
</style>