<!-- ===== Pricing Section (New Design) ===== -->
<section class="section" id="pricing">
    <div class="container">
        
        <!-- Section Head -->
        <div class="section-head" style="margin: 0 auto 46px; text-align: center;">
            <span class="eyebrow" style="justify-content: center;">
                <span class="lang-ar">{{ __('levels.pricing_plans') }}</span>
                <span class="lang-en">{{ __('levels.pricing_plans') }}</span>
            </span>
            <h2 class="lang-ar">{{ settings()->name }} {{ __('levels.pricing') }}</h2>
            <h2 class="lang-en">{{ settings()->name }} {{ __('levels.pricing') }}</h2>
        </div>

        <!-- Pricing Grid -->
        <div class="pricing-grid">
            @foreach ($plans as $key => $plan)
                @php
                    $settings = App\Models\Backend\GeneralSettings::find(1); 
                @endphp

                <div class="pricing-card">
                    
                    <!-- Card Header: Name & Price -->
                    <div class="pricing-header">
                        <h4 class="plan-name">{{ @$plan->name }}</h4>
                        <div class="plan-price">
                            <span class="currency">{{ @$settings->currency }}</span>
                            <span class="amount">{{ @$plan->price }}</span>
                        </div>
                        <span class="plan-cycle">
                            / {{ @$plan->intval_name }}
                            <br>
                            <small style="font-size: 0.85em; color: var(--muted); font-weight: 500;">
                                <span class="lang-ar">{{ __('levels.when_billed_annually') }}</span>
                                <span class="lang-en">{{ __('levels.when_billed_annually') }}</span>
                            </small>
                        </span>
                    </div>

                    <!-- Card Body: Features -->
                    <ul class="pricing-features">
                        <!-- Highlighted Feature: Parcel Count -->
                        <li class="feature-item highlight">
                            <span class="status-icon">★</span>
                            <span>
                                <span class="lang-ar">{{ __('levels.total_parcel_count') }} {{ @$plan->parcel_count }}</span>
                                <span class="lang-en">{{ __('levels.total_parcel_count') }} {{ @$plan->parcel_count }}</span>
                            </span>
                        </li>

                        <!-- Modules Loop (Preserved Logic 100%) -->
                        @foreach ($allmodules as $key=>$module)
                            @if (in_array($module, $plan->modules))
                                <li class="feature-item active">
                                    <span class="status-icon"><i class="fa fa-check"></i></span>
                                    <span>{{ __('permissions.' . @$module) }}</span>
                                </li>
                            @else
                                <li class="feature-item inactive">
                                    <span class="status-icon"><i class="fa fa-times"></i></span>
                                    <span>{{ __('permissions.' . @$module) }}</span>
                                </li>
                            @endif
                        @endforeach

                        <!-- Extra Feature -->
                        <li class="feature-item active">
                            <span class="status-icon"><i class="fa fa-check"></i></span>
                            <span>{{ __('levels.more_modules') }}</span>
                        </li>
                    </ul>

                    <!-- Card Footer: Action Button -->
                    <div class="pricing-footer">
                        <a class="btn btn-pricing" href="{{ route('register') }}">
                            <span class="lang-ar">{{ __('levels.subscribe') }}</span>
                            <span class="lang-en">{{ __('levels.subscribe') }}</span>
                        </a> 
                    </div>

                </div>
            @endforeach
        </div>

    </div>
</section>

<!-- ===== Pricing CSS (Matching HTML Reference) ===== -->
<style>
    .pricing-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 22px;
        align-items: stretch;
    }

    .pricing-card {
        background: #fff;
        border: 1px solid var(--line);
        border-radius: var(--radius);
        padding: 32px 28px;
        display: flex;
        flex-direction: column;
        transition: transform .25s, box-shadow .25s, border-color .25s;
        height: 100%;
    }

    .pricing-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 40px -15px rgba(241, 90, 36, 0.15);
        border-color: var(--orange);
    }

    .pricing-header {
        text-align: center;
        margin-bottom: 24px;
        padding-bottom: 24px;
        border-bottom: 1px solid var(--line);
    }

    .plan-name {
        font-family: 'Alexandria', sans-serif;
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--ink);
        margin-bottom: 16px;
    }

    .plan-price {
        display: flex;
        align-items: baseline;
        justify-content: center;
        gap: 4px;
        color: var(--orange);
        font-family: 'Alexandria', sans-serif;
        font-weight: 800;
        font-size: 2.5rem;
        line-height: 1;
    }

    .plan-price .currency {
        font-size: 1.2rem;
        font-weight: 600;
    }

    .plan-cycle {
        display: block;
        margin-top: 8px;
        font-size: 0.9rem;
        color: var(--muted);
        font-weight: 500;
    }

    .pricing-features {
        flex: 1; /* Pushes the button to the bottom for equal height cards */
        margin-bottom: 24px;
        padding: 0;
        list-style: none;
    }

    .feature-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 0;
        font-size: 0.92rem;
        color: var(--ink-2);
        border-bottom: 1px dashed rgba(234, 223, 214, 0.5);
    }

    .feature-item:last-child {
        border-bottom: none;
    }

    /* Highlight the parcel count feature */
    .feature-item.highlight {
        font-weight: 600;
        color: var(--orange-deep);
        background: var(--orange-soft);
        padding: 10px 12px;
        border-radius: 8px;
        border-bottom: none;
        margin-bottom: 12px;
    }

    .status-icon {
        flex-shrink: 0;
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        font-size: 0.7rem;
    }

    /* Active Module Styling (Checkmark) */
    .feature-item.active .status-icon {
        background: var(--orange-soft);
        color: var(--orange-deep);
    }

    /* Inactive Module Styling (Cross) */
    .feature-item.inactive {
        color: var(--muted);
        opacity: 0.7;
    }

    .feature-item.inactive .status-icon {
        background: #f3f4f6;
        color: #9ca3af;
    }
    
    .feature-item.inactive span:last-child {
        text-decoration: line-through;
    }

    .btn-pricing {
        width: 100%;
        justify-content: center;
        padding: 14px 24px;
        font-size: 1rem;
    }

    /* ===== Responsive ===== */
    @media (max-width: 960px) {
        .pricing-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 760px) {
        .pricing-grid {
            grid-template-columns: 1fr;
            max-width: 400px;
            margin: 0 auto;
        }
    }
</style>