<section class="py-5 bg-primary text-white">
    <div class="container">

        <h3 class="text-center mb-5 fw-bold">
            <span class="section-title">{{ __('levels.happy_achievement') }}</span>
        </h3>

        <div class="row text-center g-4">

            @php
                $achievements = [
                    ['icon' => 'branch_icon', 'count' => 'branch_count', 'title' => 'branch_title'],
                    ['icon' => 'parcel_icon', 'count' => 'parcel_count', 'title' => 'parcel_title'],
                    ['icon' => 'merchant_icon', 'count' => 'merchant_count', 'title' => 'merchant_title'],
                    ['icon' => 'reviews_icon', 'count' => 'reviews_count', 'title' => 'reviews_title'],
                ];
            @endphp

            @foreach ($achievements as $item)
                <div class="col-lg-3 col-6">
                    <div class="achievement-box">

                        <i class="{{ section(\App\Enums\SectionType::ACHIEVEMENT,$item['icon']) }} fs-1 mb-3"></i>

                        <h2 class="fw-bold mb-1">
                            <span class="odometer"
                                  data-count="{{ section(\App\Enums\SectionType::ACHIEVEMENT,$item['count']) }}">
                                0
                            </span>
                        </h2>

                        <p class="mb-0 opacity-75">
                            {{ section(\App\Enums\SectionType::ACHIEVEMENT,$item['title']) }}
                        </p>

                    </div>
                </div>
            @endforeach

        </div>
    </div>
</section>

<style>
.achievement-box {
    padding: 20px;
    border-radius: 12px;
    transition: 0.3s;
}

.achievement-box:hover {
    background: rgba(255,255,255,0.1);
    transform: translateY(-5px);
}

</style>