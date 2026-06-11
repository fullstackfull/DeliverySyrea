<section class="py-5">
    <div class="container">

        <h3 class="text-center mb-5 fw-bold">
            {{ __('levels.our_partner') }}
        </h3>

        <div class="swiper">
            <div class="swiper-wrapper">

                @foreach ($partners as $partner)
                    <div class="swiper-slide text-center" >
                        <a href="{{ $partner->link }}" target="_blank">
                            <img src="{{ $partner->image }}"
                                 class="partner-logo opacity-75 hover-opacity" style='width:4rem'>
                        </a>
                    </div>
                @endforeach

            </div>
        </div>

    </div>
</section>