<!-- ===== Partners Section (New Design) ===== -->
<section class="section" id="partners" style="background: #fff;">
    <div class="container">
        
       <!-- Section Head -->
        <div class="section-head" style="margin: 0 auto 46px; text-align: center;">
            <span class="eyebrow" style="justify-content: center;">
                <span class="lang-ar">{{ __('levels.trusted_partners') }}</span>
                <span class="lang-en">{{ __('levels.trusted_partners') }}</span>
            </span>
            <h2 class="lang-ar">{{ __('levels.our_partner') }}</h2>
            <h2 class="lang-en">{{ __('levels.our_partner') }}</h2>
        </div>

        <!-- Swiper Slider -->
        <div class="swiper partners-swiper">
            <div class="swiper-wrapper">
                @foreach ($partners as $partner)
                    <div class="swiper-slide">
                        <div class="partner-card">
                            <a href="{{ $partner->link }}" target="_blank" rel="noopener noreferrer">
                                <img src="{{ $partner->image }}" alt="Partner Logo" class="partner-logo" />
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
</section>

<!-- ===== Partners CSS (Matching HTML Reference) ===== -->
<style>
    .partners-swiper {
        padding: 20px 10px; /* مساحة لضمان عدم قص الظل عند تأثير الـ Hover */
    }

    .partner-card {
        background: #fff;
        border: 1px solid var(--line);
        border-radius: var(--radius);
        padding: 24px 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        height: 120px; /* ارتفاع ثابت لتوحيد مظهر جميع البطاقات */
        transition: transform 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .partner-card:hover {
        transform: translateY(-4px);
        border-color: var(--orange);
        box-shadow: 0 12px 30px -10px rgba(241, 90, 36, 0.15);
    }

    .partner-logo {
        max-width: 100%;
        max-height: 60px; /* التحكم بحجم الشعارات لتبدو متناسقة */
        width: auto;
        height: auto;
        object-fit: contain;
        filter: grayscale(100%); /* جعل الشعار أبيض وأسود افتراضياً */
        opacity: 0.6;
        transition: all 0.3s ease;
    }

    /* تأثير عند مرور الماوس على البطاقة */
    .partner-card:hover .partner-logo {
        filter: grayscale(0%); /* إرجاع الألوان الأصلية */
        opacity: 1;
        transform: scale(1.05); /* تكبير بسيط للشعار */
    }

    /* ===== Responsive ===== */
    @media (max-width: 760px) {
        .partner-card {
            height: 100px;
            padding: 20px;
        }
        .partner-logo {
            max-height: 50px;
        }
    }
</style>