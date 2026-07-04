<!-- ===== Achievements Section (New Design) ===== -->
<section class="section" style="background: var(--ink); color: #fff;">
    <div class="container">
        
        <!-- Section Head -->
        <div class="section-head" style="margin: 0 auto 46px; text-align: center;">
            <span class="eyebrow" style="justify-content: center; color: #F8A47F;">
                <span class="lang-ar">{{ __('levels.our_achievements') }}</span>
                <span class="lang-en">Our Achievements</span>
            </span>
            <h2 class="lang-ar" style="color: #fff;">{{ __('levels.happy_achievement') }}</h2>
            <h2 class="lang-en" style="color: #fff;">{{ __('levels.happy_achievement') }}</h2>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            @php
                $achievements = [
                    ['icon' => 'branch_icon', 'count' => 'branch_count', 'title' => 'branch_title'],
                    ['icon' => 'parcel_icon', 'count' => 'parcel_count', 'title' => 'parcel_title'],
                    ['icon' => 'merchant_icon', 'count' => 'merchant_count', 'title' => 'merchant_title'],
                    ['icon' => 'reviews_icon', 'count' => 'reviews_count', 'title' => 'reviews_title'],
                ];
            @endphp

            @foreach ($achievements as $item)
                <div class="stat-card">
                    <!-- Icon -->
                    <div class="stat-icon">
                        <i class="{{ section(\App\Enums\SectionType::ACHIEVEMENT, $item['icon']) }}"></i>
                    </div>
                    
                    <!-- Counter (Odometer Preserved) -->
                    <h2 class="stat-number">
                        <span class="odometer" data-count="{{ section(\App\Enums\SectionType::ACHIEVEMENT, $item['count']) }}">0</span>
                    </h2>
                    
                    <!-- Title -->
                    <p class="stat-title">
                        {{ section(\App\Enums\SectionType::ACHIEVEMENT, $item['title']) }}
                    </p>
                </div>
            @endforeach
        </div>

    </div>
</section>

<!-- ===== Achievements CSS (Matching HTML Reference) ===== -->
<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 22px;
    }

    .stat-card {
        background: var(--ink-2);
        border: 1px solid #3A322B;
        border-radius: var(--radius);
        padding: 32px 24px;
        text-align: center;
        transition: transform .25s, border-color .25s, box-shadow .25s;
    }

    .stat-card:hover {
        transform: translateY(-6px);
        border-color: var(--orange);
        box-shadow: 0 20px 40px -15px rgba(241, 90, 36, 0.2);
    }

    .stat-icon {
        width: 64px;
        height: 64px;
        margin: 0 auto 20px;
        background: rgba(241, 90, 36, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--orange);
        font-size: 1.8rem;
        transition: background .25s, color .25s;
    }

    .stat-card:hover .stat-icon {
        background: var(--orange);
        color: #fff;
    }

    .stat-number {
        font-family: 'Alexandria', sans-serif;
        font-size: 2.5rem;
        font-weight: 800;
        color: #fff;
        margin-bottom: 8px;
        line-height: 1;
    }

    .stat-title {
        font-size: 0.95rem;
        color: #B8ADA4;
        margin: 0;
        font-weight: 500;
    }

    /* ===== Responsive ===== */
    @media (max-width: 960px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 576px) {
        .stats-grid {
            grid-template-columns: 1fr;
            max-width: 350px;
            margin: 0 auto;
        }
    }
</style>