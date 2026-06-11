<section class="py-5 bg-light">
    <div class="container">

        <h3 class="text-center mb-5 fw-bold">
            {{ settings()->name }} {{ __('levels.pricing') }}
        </h3>

        <div class="row g-4">

            @foreach ($plans as $plan)
                <div class="col-xl-4">

                    <div class="card pricing-card text-center p-4 shadow-sm h-100">

                        <h4 class="fw-bold">{{ $plan->name }}</h4>

                        <h2 class="my-3 text-primary fw-bold">
                            {{ @$settings->currency }} {{ $plan->price }}
                        </h2>

                        <small class="text-muted">/ {{ $plan->intval_name }}</small>

                        <ul class="list-unstyled text-start mt-4">
                            <li>✔ {{ __('Total parcel count') }} {{ $plan->parcel_count }}</li>

                            @foreach ($allmodules as $module)
                                <li>
                                    @if(in_array($module, $plan->modules))
                                        ✔
                                    @else
                                        ✖
                                    @endif
                                    {{ __('permissions.' . $module) }}
                                </li>
                            @endforeach
                        </ul>

                        <a href="{{ route('register') }}"
                           class="btn btn-primary w-100 mt-3">
                            Subscribe
                        </a>

                    </div>

                </div>
            @endforeach

        </div>
    </div>
</section>