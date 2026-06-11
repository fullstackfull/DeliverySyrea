

<style>
.footer-links li {
    margin-bottom: 8px;
}

.footer-links a {
    color: rgba(255,255,255,0.75);
    text-decoration: none;
    transition: 0.2s;
}

.footer-links a:hover {
    color: #fff;
    padding-left: 5px;
}

.social-icon {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: rgba(255,255,255,0.1);
    color: white;
    transition: 0.3s;
}

.social-icon:hover {
    background: white;
    color: #0d6efd;
    transform: translateY(-3px);
}

.app-icon {
    width: 42px;
    height: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: rgba(255,255,255,0.1);
    color: white;
    transition: 0.3s;
}

.app-icon:hover {
    background: white;
    color: #0d6efd;
}

</style>








<footer class="container-fluid bg-primary text-white position-relative overflow-hidden">

    <div class="container py-5">

        <div class="row g-4">

            {{-- Logo + About --}}
            <div class="col-lg-4 col-md-6">
                <a href="{{ url('/') }}" class="d-inline-block mb-3">
                    <img src="{{ settings()->light_logo_image }}" width="180" alt="Logo">
                </a>

                <p class="opacity-75 lh-lg">
                    {!! section(\App\Enums\SectionType::ABOUT,'about_us') !!}
                </p>

                {{-- Download App --}}
                <h6 class="fw-bold mt-4">{{ __('levels.download_app') }}</h6>

                <div class="d-flex gap-3 mt-3">
                    <a href="{{ section(\App\Enums\SectionType::APP_LINK,'playstore_link') }}"
                       class="app-icon" title="Play Store">
                        <i class="{{ section(\App\Enums\SectionType::APP_LINK,'playstore_icon') }}"></i>
                    </a>

                    <a href="{{ section(\App\Enums\SectionType::APP_LINK,'ios_link') }}"
                       class="app-icon" title="App Store">
                        <i class="{{ section(\App\Enums\SectionType::APP_LINK,'ios_icon') }}"></i>
                    </a>
                </div>
            </div>

            {{-- Services / Plans --}}
            <div class="col-lg-2 col-md-6">
                <h6 class="fw-bold mb-3">
                    {{ tenant() ? __('levels.available_services') : __('levels.pricing') }}
                </h6>

                <ul class="list-unstyled footer-links">
                    @if (tenant())
                        @foreach ($take_services as $service)
                            <li><a href="#">{{ $service->title }}</a></li>
                        @endforeach
                    @else
                        @foreach ($plans as $plan)
                            <li><a href="#">{{ $plan->name }}</a></li>
                        @endforeach
                    @endif
                </ul>
            </div>

            {{-- About Links --}}
            <div class="col-lg-2 col-md-6">
                <h6 class="fw-bold mb-3">{{ __('levels.about') }}</h6>

                <ul class="list-unstyled footer-links">
                    <li><a href="{{ route('get.faq.index') }}">{{ __('levels.faq') }}</a></li>
                    <li><a href="{{ route('aboutus.index') }}">{{ __('levels.about_us') }}</a></li>
                    <li><a href="{{ route('contact.send.page') }}">{{ __('levels.contact_us') }}</a></li>
                    <li><a href="{{ route('privacy.policy.index') }}">{{ __('levels.privacy_policy') }}</a></li>
                    <li><a href="{{ route('termsof.condition.index') }}">{{ __('levels.terms_of_use') }}</a></li>
                </ul>
            </div>

            {{-- Subscribe + Social --}}
            <div class="col-lg-4 col-md-6">

                <h6 class="fw-bold">
                    {{ section(\App\Enums\SectionType::SUBSCRIBE,'subscribe_title') }}
                </h6>

                <p class="opacity-75">
                    {{ section(\App\Enums\SectionType::SUBSCRIBE,'subscribe_description') }}
                </p>

                <form action="{{ route('subscribe.store') }}" method="post" class="position-relative mb-4">
                    @csrf
                    <input type="email"
                           class="form-control rounded-pill pe-5"
                           placeholder="{{ __('placeholder.enter_email') }}"
                           name="email"
                           required>

                    <button type="submit"
                            class="btn btn-light position-absolute top-0 end-0 mt-1 me-1 rounded-pill px-3">
                        <i class="fa fa-paper-plane"></i>
                    </button>
                </form>

                @error('email')
                    <small class="text-warning">{{ $message }}</small>
                @enderror

                <h6 class="fw-bold mt-4">{{ __('levels.social') }}</h6>

                <div class="d-flex flex-wrap gap-2 mt-3">
                    @foreach ($social_links as $social)
                        <a href="{{ $social->link }}"
                           class="social-icon"
                           title="{{ $social->name }}">
                            <i class="{{ $social->icon }}"></i>
                        </a>
                    @endforeach
                </div>
            </div>

        </div>

        {{-- Language Switcher --}}
        <div class="text-center mt-5">
            <div class="d-inline-flex gap-3">
                <a href="{{ route('setlocalization','en') }}" class="text-white opacity-75">
                    🇺🇸 English
                </a>
                <a href="{{ route('setlocalization','ar') }}" class="text-white opacity-75">
                    🇸🇦 Arabic
                </a>
            </div>
        </div>

    </div>

    <hr class="border-light opacity-25 m-0">

    <div class="text-center py-3">
        <small class="opacity-75">
            {{ @settings()->copyright }}
        </small>
    </div>
</footer>