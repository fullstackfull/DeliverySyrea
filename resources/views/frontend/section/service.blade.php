<!-- ===== Services Section (New Design) ===== -->
<section class="section" id="services">
    <div class="container">
        <!-- Section Head -->
        <div class="section-head" style="margin: 0 auto 46px; text-align: center;">
            <span class="eyebrow" style="justify-content: center;">
                <span class="lang-ar">خدماتنا المتميزة</span>
                <span class="lang-en">Our Premium Services</span>
            </span>
            <h2 class="lang-ar">{{ __('levels.our_services') }}</h2>
            <h2 class="lang-en">{{ __('levels.our_services') }}</h2>
        </div>

        <!-- Services Grid -->
        <div class="why-grid">
            @foreach ( $services as $service)      
                <div class="why-card">
                    <!-- Icon / Image -->
                    <div class="icon">
                        <img src="{{ $service->image }}" alt="{{ $service->title }}" style="max-width: 48px; height: auto; object-fit: contain;" />
                    </div>
                    
                    <!-- Title -->
                    <h3 class="lang-ar">{{ $service->title }}</h3>
                    <h3 class="lang-en">{{ $service->title }}</h3>
                    
                    <!-- Description with preserved Str::limit logic -->
                    <div class="lang-ar">
                        {!! \Str::limit(strip_tags($service->description), 120, ' ...<p><a href="'.route('service.details',$service->id).'" class="read-more-link">اقرأ المزيد <i class="fa fa-arrow-left"></i></a></p>') !!}
                    </div>
                    <div class="lang-en">
                        {!! \Str::limit(strip_tags($service->description), 120, ' ...<p><a href="'.route('service.details',$service->id).'" class="read-more-link">Read more <i class="fa fa-arrow-right"></i></a></p>') !!}
                    </div>
                </div>  
            @endforeach
        </div>
    </div>
</section>

<!-- ===== Services CSS (Matching HTML Reference) ===== -->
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
        margin-bottom: 12px;
        color: var(--ink);
    }

    .why-card p {
        font-size: .89rem;
        color: var(--muted);
        line-height: 1.6;
        flex: 1; /* يدفع رابط "اقرأ المزيد" للأسفل لمحاذاة البطاقات */
    }

    /* تنسيق رابط "اقرأ المزيد" المستخرج من Str::limit ليتناسب مع التصميم */
    .read-more-link {
        color: var(--orange-deep) !important;
        font-weight: 600;
        font-family: 'Alexandria', sans-serif;
        font-size: .84rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: gap .2s, color .2s;
        margin-top: 8px;
    }

    .why-card:hover .read-more-link {
        gap: 10px;
        color: var(--orange) !important;
    }

    /* عكس اتجاه السهم في وضع RTL ليكون منطقياً */
    html[dir="rtl"] .read-more-link i {
        transform: scaleX(-1);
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