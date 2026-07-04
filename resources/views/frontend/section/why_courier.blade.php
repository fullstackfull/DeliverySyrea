<!-- ===== Why Choose Us Section (New Design) ===== -->
<section class="section" id="why">
    <div class="container">
        <!-- Section Head -->
        <div class="section-head" style="margin: 0 auto 46px; text-align: center;">
            <span class="eyebrow" style="justify-content: center;">
                <span class="lang-ar">{{ __('levels.why_delivery_syria') }}</span>
                <span class="lang-en">{{ __('levels.why_delivery_syria') }}</span>
            </span>
            <h2 class="lang-ar">{{ __('levels.why_choose_us') }}</h2>
            <h2 class="lang-en">{{ __('levels.why_choose_us') }}</h2>
            <p class="lang-ar">{{ __('levels.why_description') }}</p>
            <p class="lang-en">{{ __('levels.why_description') }}</p>
        </div>


        <!-- Why Courier Grid -->
        <div class="why-grid">
            @foreach ($whycouriers as $whycourier)
                <div class="why-card">
                    <!-- Image acting as Icon -->
                    <div class="icon">
                        <img src="{{ $whycourier->image }}" alt="{{ $whycourier->title }}" style="max-width: 48px; height: auto; object-fit: contain;" />
                    </div>
                    
                    <!-- Title -->
                    <h3>{{ $whycourier->title }}</h3>
                </div>  
            @endforeach 
        </div>
    </div>
</section>

<!-- ===== Why Courier CSS (Matching HTML Reference) ===== -->
<style>
    .why-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 22px;
    }

    .why-card {
        background: #fff;
        border: 1px solid var(--line);
        border-radius: var(--radius);
        padding: 28px 26px;
        transition: transform .2s, box-shadow .2s, border-color .2s;
        display: flex;
        flex-direction: column;
        align-items: center; /* Center content vertically */
        text-align: center;  /* Center text */
        height: 100%;
    }

    .why-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 18px 40px -22px rgba(25, 21, 18, .25);
        border-color: var(--orange);
    }

    .why-card .icon {
        width: 64px;
        height: 64px;
        border-radius: 14px;
        background: var(--orange-soft);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 16px;
        color: var(--orange-deep);
        overflow: hidden;
        flex-shrink: 0;
    }

    .why-card h3 {
        font-size: 1.05rem;
        font-weight: 700;
        margin-bottom: 0;
        color: var(--ink);
    }

    /* ===== Responsive ===== */
    @media (max-width: 960px) {
        .why-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 760px) {
        .why-grid {
            grid-template-columns: 1fr;
        }
        
        .why-card {
            padding: 24px 20px;
        }
    }
</style>