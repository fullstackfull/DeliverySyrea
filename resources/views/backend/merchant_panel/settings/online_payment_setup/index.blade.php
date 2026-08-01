@extends('backend.partials.master')
@section('title')
    {{ __('menus.online_payment_setup') }}
@endsection
@section('maincontent')
<div class="container-fluid  dashboard-content">
    <!-- pageheader -->
    <div class="row">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
            <div class="page-header">
                <div class="page-breadcrumb">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{route('dashboard.index')}}" class="breadcrumb-link">{{ __('menus.dashboard') }}</a></li>
                            <li class="breadcrumb-item"><a href="#" class="breadcrumb-link active">{{ __('menus.settings') }}</a></li>
                            <li class="breadcrumb-item"><a href="" class="breadcrumb-link active">{{ __('menus.online_payment_setup') }}</a></li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-6  col-md-6">
            <div class="card">
                <div class="card-body">
                    <h4 class="h4 mb-3">{{ __('levels.paypal') }}</h4>
                    <form action="{{route('merchant.online.payment.setup.update',\App\Enums\PayoutSetup::PAYPAL)}}"  method="POST" enctype="multipart/form-data" id="basicform">
                        @method('PUT')
                        @csrf
                        <div class="row">
                            <div class="col-12 ">
                                <div class="form-group">
                                    <label for="paypal_client_id">{{ __('levels.paypal_client_id') }}</label> <span class="text-danger">*</span>
                                    <input id="paypal_client_id" type="text" name="paypal_client_id" data-parsley-trigger="change" placeholder="{{ __('levels.paypal_client_id') }}" autocomplete="off" class="form-control @error('paypal_client_id') is-invalid @enderror" value="{{ old('paypal_client_id', MerchantSettings('paypal_client_id')) }}" require >
                                    @error('paypal_client_id')
                                        <small class="text-danger mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="paypal_client_secret">{{ __('levels.paypal_client_secret') }}</label> <span class="text-danger">*</span>
                                    <input id="paypal_client_secret" type="text" name="paypal_client_secret" data-parsley-trigger="change" placeholder="{{ __('levels.paypal_client_secret') }}" autocomplete="off" class="form-control @error('paypal_client_secret') is-invalid @enderror" value="{{ old('paypal_client_secret', MerchantSettings('paypal_client_secret')) }}" require >
                                    @error('paypal_client_secret')
                                    <small class="text-danger mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="paypal_mode">{{ __('levels.test_mode') }}</label> <span class="text-danger">*</span>
                                    <input id="paypal_mode" type="text" name="paypal_mode" data-parsley-trigger="change" placeholder="{{ __('levels.paypal_mode') }}" autocomplete="off" class="form-control @error('paypal_mode') is-invalid @enderror" value="{{ old('paypal_mode', MerchantSettings('paypal_mode')) }}" require >
                                    @error('paypal_mode')
                                    <small class="text-danger mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="form-group d-flex">
                                    <label for="switch-id">{{ __('levels.status') }}</label>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input switch-id ml-3" name="paypal_status"  id="switch-id" type="checkbox" role="switch"   @if(old('paypal_status', MerchantSettings('paypal_status')) == \App\Enums\Status::ACTIVE) checked @else @endif>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row pt-4">
                            <div class="col-12 text-right">
                                <button type="submit" class="btn btn-space btn-primary">{{ __('levels.save_change') }}</button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>

        <div class="col-lg-6  col-md-6">
            <div class="card">
                <div class="card-body">
                    <h4 class="h4 mb-3">{{ __('Razorpay') }}</h4>
                        <form action="{{route('merchant.online.payment.setup.update',\App\Enums\PayoutSetup::RAZORPAY)}}"  method="POST" enctype="multipart/form-data" id="basicform">
                            @method('PUT')
                            @csrf
                            <div class="row">
                                <div class="col-12 ">
                                    <div class="form-group">
                                        <label for="razorpay_key">{{ __('levels.razorpay_key') }}</label> <span class="text-danger">*</span>
                                        <input id="razorpay_key" type="text" name="razorpay_key" data-parsley-trigger="change" placeholder="{{ __('levels.razorpay_key') }}" autocomplete="off" class="form-control @error('razorpay_key') is-invalid @enderror" value="{{ old('razorpay_key', MerchantSettings('razorpay_key')) }}" require >
                                        @error('razorpay_key')
                                        <small class="text-danger mt-2">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="razorpay_secret">{{ __('levels.razorpay_secret') }}</label> <span class="text-danger">*</span>
                                        <input id="razorpay_secret" type="text" name="razorpay_secret" data-parsley-trigger="change" placeholder="{{ __('levels.razorpay_secret') }}" autocomplete="off" class="form-control @error('razorpay_secret') is-invalid @enderror" value="{{ old('razorpay_secret', MerchantSettings('razorpay_secret')) }}" require >
                                        @error('razorpay_secret')
                                        <small class="text-danger mt-2">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group d-flex">
                                        <label for="switch-id">{{ __('levels.status') }}</label>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input switch-id ml-3" name="razorpay_status"  id="switch-id" type="checkbox" role="switch"   @if(old('razorpay_status', MerchantSettings('razorpay_status')) == \App\Enums\Status::ACTIVE) checked @else @endif>
                                        </div>
                                    </div>

                                </div>
                            </div>
                                <div class="row pt-4">
                                    <div class="col-12 text-right">
                                        <button type="submit" class="btn btn-space btn-primary">{{ __('levels.save_change') }}</button>
                                    </div>
                                </div>
                        </form>
                </div>
            </div>
        </div>

        <div class="col-lg-6  col-md-6">
            <div class="card">
                <div class="card-body">
                    <h4 class="h4 mb-3">{{ __('levels.stripe') }}</h4>
                    <form action="{{route('merchant.online.payment.setup.update',\App\Enums\PayoutSetup::STRIPE)}}"  method="POST" enctype="multipart/form-data" id="basicform">
                        @method('PUT')
                        @csrf
                        <div class="row">
                            <div class="col-12 ">
                                <div class="form-group">
                                    <label for="stripe_publishable_key">{{ __('levels.stripe_publishable_key') }}</label> <span class="text-danger">*</span>
                                    <input id="stripe_publishable_key" type="text" name="stripe_publishable_key" data-parsley-trigger="change" placeholder="{{ __('levels.stripe_publishable_key') }}" autocomplete="off" class="form-control @error('stripe_publishable_key') is-invalid @enderror" value="{{ old('stripe_publishable_key', MerchantSettings('stripe_publishable_key')) }}" require >
                                    @error('stripe_publishable_key')
                                        <small class="text-danger mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="stripe_secret_key">{{ __('levels.stripe_secret_key') }}</label> <span class="text-danger">*</span>
                                    <input id="stripe_secret_key" type="text" name="stripe_secret_key" data-parsley-trigger="change" placeholder="{{ __('levels.stripe_secret_key') }}" autocomplete="off" class="form-control @error('stripe_secret_key') is-invalid @enderror" value="{{ old('stripe_secret_key', MerchantSettings('stripe_secret_key')) }}" require >
                                    @error('stripe_secret_key')
                                    <small class="text-danger mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="form-group d-flex">
                                    <label for="switch-id">{{ __('levels.status') }}</label>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input switch-id ml-3" name="stripe_status"  id="switch-id" type="checkbox" role="switch"   @if(old('stripe_status', MerchantSettings('stripe_status')) == \App\Enums\Status::ACTIVE) checked @else @endif>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row pt-4">
                            <div class="col-12 text-right">
                                <button type="submit" class="btn btn-space btn-primary">{{ __('levels.save_change') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-6  col-md-6">
            <div class="card">
                <div class="card-body">
                    <h4 class="h4 mb-3">{{ __('levels.skrill') }}</h4>
                    <form action="{{route('merchant.online.payment.setup.update',\App\Enums\PayoutSetup::SKRILL)}}"  method="POST" enctype="multipart/form-data" id="basicform">
                        @method('PUT')
                        @csrf
                        <div class="row">
                            <div class="col-12 ">
                                <div class="form-group">
                                    <label for="skrill_merchant_email">{{ __('levels.skrill_merchant_email') }}</label> <span class="text-danger">*</span>
                                    <input id="skrill_merchant_email" type="text" name="skrill_merchant_email" data-parsley-trigger="change" placeholder="{{ __('levels.skrill_merchant_email') }}" autocomplete="off" class="form-control @error('skrill_merchant_email') is-invalid @enderror" value="{{ old('skrill_merchant_email', MerchantSettings('skrill_merchant_email')) }}" require >
                                    @error('skrill_merchant_email')
                                        <small class="text-danger mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="form-group d-flex">
                                    <label for="switch-id">{{ __('levels.status') }}</label>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input switch-id ml-3" name="skrill_status"  id="switch-id" type="checkbox" role="switch"   @if(old('skrill_status', MerchantSettings('skrill_status')) == \App\Enums\Status::ACTIVE) checked @else @endif>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row pt-4">
                            <div class="col-12 text-right">
                                <button type="submit" class="btn btn-space btn-primary">{{ __('levels.save_change') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-6  col-md-6">
            <div class="card">
                <div class="card-body">
                    <h4 class="h4 mb-3">{{ __('levels.sslcommerz') }}</h4>

                    <form action="{{route('merchant.online.payment.setup.update',\App\Enums\PayoutSetup::SSL_COMMERZ)}}"  method="POST" enctype="multipart/form-data" id="basicform">
                        @method('PUT')
                        @csrf

                        <div class="row">
                            <div class="col-12 ">
                                <div class="form-group">
                                    <label for="sslcommerz_store_id">{{ __('levels.sslcommerz_store_id') }}</label> <span class="text-danger">*</span>
                                    <input id="sslcommerz_store_id" type="text" name="sslcommerz_store_id" data-parsley-trigger="change" placeholder="{{ __('levels.sslcommerz_store_id') }}" autocomplete="off" class="form-control @error('sslcommerz_store_id') is-invalid @enderror" value="{{ old('sslcommerz_store_id', MerchantSettings('sslcommerz_store_id')) }}" require >
                                    @error('sslcommerz_store_id')
                                        <small class="text-danger mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="sslcommerz_store_password">{{ __('levels.sslcommerz_store_password') }}</label> <span class="text-danger">*</span>
                                    <input id="sslcommerz_store_password" type="text" name="sslcommerz_store_password" data-parsley-trigger="change" placeholder="{{ __('levels.sslcommerz_store_password') }}" autocomplete="off" class="form-control @error('sslcommerz_store_password') is-invalid @enderror" value="{{ old('sslcommerz_store_password', MerchantSettings('sslcommerz_store_password')) }}" require >
                                    @error('sslcommerz_store_password')
                                    <small class="text-danger mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="form-group d-flex">
                                    <label for="switch-id">{{ __('levels.test_mode') }}</label>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input switch-id ml-3" name="sslcommerz_testmode"  id="switch-id" type="checkbox" role="switch"   @if(old('sslcommerz_testmode', MerchantSettings('sslcommerz_testmode')) == \App\Enums\Status::ACTIVE) checked @else @endif>
                                    </div>
                                </div>
                                <div class="form-group d-flex">
                                    <label for="switch-id">{{ __('levels.status') }}</label>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input switch-id ml-3" name="sslcommerz_status"  id="switch-id" type="checkbox" role="switch"   @if(old('sslcommerz_status', MerchantSettings('sslcommerz_status')) == \App\Enums\Status::ACTIVE) checked @else @endif>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row pt-4">
                            <div class="col-12 text-right">
                                <button type="submit" class="btn btn-space btn-primary">{{ __('levels.save_change') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-6  col-md-6">
            <div class="card">
                <div class="card-body">
                    <h4 class="h4 mb-3">{{ __('levels.aamarpay') }}</h4>

                    <form action="{{route('merchant.online.payment.setup.update',\App\Enums\PayoutSetup::AAMARPAY)}}"  method="POST" enctype="multipart/form-data" id="basicform">
                        @method('PUT')
                        @csrf
                        <div class="row">
                            <div class="col-12 ">
                                <div class="form-group">
                                    <label for="aamarpay_store_id">{{ __('levels.aamarpay_store_id') }}</label> <span class="text-danger">*</span>
                                    <input id="aamarpay_store_id" type="text" name="aamarpay_store_id" data-parsley-trigger="change" placeholder="{{ __('levels.aamarpay_store_id') }}" autocomplete="off" class="form-control @error('aamarpay_store_id') is-invalid @enderror" value="{{ old('aamarpay_store_id', MerchantSettings('aamarpay_store_id')) }}" require >
                                    @error('aamarpay_store_id')
                                        <small class="text-danger mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="aamarpay_signature_key">{{ __('levels.aamarpay_signature_key') }}</label> <span class="text-danger">*</span>
                                    <input id="aamarpay_signature_key" type="text" name="aamarpay_signature_key" data-parsley-trigger="change" placeholder="{{ __('levels.aamarpay_signature_key') }}" autocomplete="off" class="form-control @error('aamarpay_signature_key') is-invalid @enderror" value="{{ old('aamarpay_signature_key', MerchantSettings('aamarpay_signature_key')) }}" require >
                                    @error('aamarpay_signature_key')
                                        <small class="text-danger mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="form-group d-flex">
                                    <label for="switch-id">{{ __('levels.sendbox_mode') }}</label>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input switch-id ml-3" name="aamarpay_sendbox_mode"  id="switch-id" type="checkbox" role="switch"   @if(old('aamarpay_sendbox_mode', MerchantSettings('aamarpay_sendbox_mode')) == \App\Enums\Status::ACTIVE) checked @else @endif>
                                    </div>
                                </div>
                                <div class="form-group d-flex">
                                    <label for="switch-id">{{ __('levels.status') }}</label>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input switch-id ml-3" name="aamarpay_status"  id="switch-id" type="checkbox" role="switch"   @if(old('aamarpay_status', MerchantSettings('aamarpay_status')) == \App\Enums\Status::ACTIVE) checked @else @endif>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row pt-4">
                            <div class="col-12 text-right">
                                <button type="submit" class="btn btn-space btn-primary">{{ __('levels.save_change') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-6  col-md-6">
            <div class="card">
                <div class="card-body">
                    <h4 class="h4 mb-3">{{ __('levels.bkash') }}</h4>
                    <form action="{{route('merchant.online.payment.setup.update',\App\Enums\PayoutSetup::BKASH)}}"  method="POST" enctype="multipart/form-data" id="basicform">
                        @method('PUT')
                        @csrf
                        <div class="row">
                            <div class="col-12 ">
                                <div class="form-group">
                                    <label for="bkash_app_id">{{ __('levels.bkash_app_id') }}</label> <span class="text-danger">*</span>
                                    <input id="bkash_app_id" type="text" name="bkash_app_id" data-parsley-trigger="change" placeholder="{{ __('levels.bkash_app_id') }}" autocomplete="off" class="form-control @error('bkash_app_id') is-invalid @enderror" value="{{ old('bkash_app_id', MerchantSettings('bkash_app_id')) }}" require >
                                    @error('bkash_app_id')
                                        <small class="text-danger mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="bkash_app_secret">{{ __('levels.bkash_app_secret') }}</label> <span class="text-danger">*</span>
                                    <input id="bkash_app_secret" type="text" name="bkash_app_secret" data-parsley-trigger="change" placeholder="{{ __('levels.bkash_app_secret') }}" autocomplete="off" class="form-control @error('bkash_app_secret') is-invalid @enderror" value="{{ old('bkash_app_secret', MerchantSettings('bkash_app_secret')) }}" require >
                                    @error('bkash_app_secret')
                                        <small class="text-danger mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="bkash_username">{{ __('levels.bkash_username') }}</label> <span class="text-danger">*</span>
                                    <input id="bkash_username" type="text" name="bkash_username" data-parsley-trigger="change" placeholder="{{ __('levels.bkash_username') }}" autocomplete="off" class="form-control @error('bkash_username') is-invalid @enderror" value="{{ old('bkash_username', MerchantSettings('bkash_username')) }}" require >
                                    @error('bkash_username')
                                        <small class="text-danger mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="bkash_password">{{ __('levels.bkash_password') }}</label> <span class="text-danger">*</span>
                                    <input id="bkash_password" type="password" name="bkash_password" data-parsley-trigger="change" placeholder="{{ __('levels.bkash_password') }}" autocomplete="off" class="form-control @error('bkash_password') is-invalid @enderror" value="{{ old('bkash_password', MerchantSettings('bkash_password')) }}" require >
                                    @error('bkash_password')
                                        <small class="text-danger mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="form-group d-flex">
                                    <label for="switch-id">{{ __('levels.bkash_test_mode') }}</label>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input switch-id ml-3" name="bkash_test_mode"  id="switch-id" type="checkbox" role="switch"   @if(old('bkash_test_mode', MerchantSettings('bkash_test_mode')) == \App\Enums\Status::ACTIVE) checked @else @endif>
                                    </div>
                                </div>
                                <div class="form-group d-flex">
                                    <label for="switch-id">{{ __('levels.status') }}</label>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input switch-id ml-3" name="bkash_status"  id="switch-id" type="checkbox" role="switch"   @if(old('bkash_status', MerchantSettings('bkash_status')) == \App\Enums\Status::ACTIVE) checked @else @endif>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row pt-4">
                            <div class="col-12 text-right">
                                <button type="submit" class="btn btn-space btn-primary">{{ __('levels.save_change') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-6  col-md-6">
            <div class="card">
                <div class="card-body">
                    <h4 class="h4 mb-3">Paystack</h4>
                    <form action="{{route('merchant.online.payment.setup.update',\App\Enums\PayoutSetup::PAYSTACK)}}"  method="POST" enctype="multipart/form-data" id="basicform">
                        @method('PUT')
                        @csrf
                        <div class="row">
                            <div class="col-12 ">
                                <div class="form-group">
                                    <label for="paystack_secret_key">{{ __('levels.paystack_secret_key') }}</label> <span class="text-danger">*</span>
                                    <input id="paystack_secret_key" type="text" name="paystack_secret_key" data-parsley-trigger="change" placeholder="{{ __('levels.paystack_secret_key') }}" autocomplete="off" class="form-control @error('paystack_secret_key') is-invalid @enderror" value="{{ old('paystack_secret_key', MerchantSettings('paystack_secret_key')) }}" require >
                                    @error('paystack_secret_key')
                                        <small class="text-danger mt-2">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="paystack_callback_url">{{ __('levels.paystack_callback_url') }}</label> <span class="text-danger">*</span>
                                    <input id="paystack_callback_url" type="text" name="paystack_callback_url" data-parsley-trigger="change" placeholder="{{ __('levels.paystack_callback_url') }}" autocomplete="off" class="form-control @error('paystack_callback_url') is-invalid @enderror" value="{{ old('paystack_callback_url', MerchantSettings('paystack_callback_url')) }}" require >
                                    @error('paystack_callback_url')
                                        <small class="text-danger mt-2">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-group d-flex">
                                    <label for="switch-id">{{ __('levels.status') }}</label>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input switch-id ml-3" name="paystack_status"  id="switch-id" type="checkbox" role="switch"   @if(old('paystack_status', globalSettings('paystack_status')) == \App\Enums\Status::ACTIVE) checked @else @endif>
                                    </div>
                                </div>
                            </div>
                        </div>
                            <div class="row pt-4">
                                <div class="col-12 text-right">
                                    <button type="submit" class="btn btn-space btn-primary">{{ __('levels.save_change') }}</button>
                                </div>
                            </div>
                        </form>
                </div>
            </div>
        </div>
        <div class="col-lg-12 col-md-12 mt-4">
            <div class="card">
                <div class="card-header bg-light">
                    <h4 class="h4 mb-0 text-primary">
                        <i class="fas fa-key"></i> {{ __('menus.api_secrets') ?? 'إدارة مفاتيح API (API Secrets)' }}
                    </h4>
                </div>
                <div class="card-body">
                    <form id="secretsForm">
                        @csrf
                        <div class="row">
                            @foreach(\App\Enums\SecretType::cases() as $platform)
                                <div class="col-lg-6 mb-4">
                                    <div class="form-group">
                                        <label for="input-{{ $platform->value }}" class="font-weight-bold">
                                            {{ ucfirst($platform->value) }} API Secret
                                        </label>
                                        <div class="input-group">
                                            <input type="text" name="secrets[{{ $platform->value }}]"
                                                   class="form-control bg-light" id="input-{{ $platform->value }}"
                                                   value="{{ $secrets[$platform->value]->secret ?? '' }}" readonly>
                                            
                                            <button type="button" class="btn btn-primary btn-space"
                                                    onclick="generateAndSave('{{ $platform->value }}', this)">
                                                <i class="fas fa-sync-alt"></i> {{ __('levels.generate') ?? 'Generate' }}
                                            </button>
                                            <button type="button" class="btn btn-secondary btn-space"
                                                    onclick="copySecret('{{ $platform->value }}')" title="نسخ المفتاح">
                                                <i class="fas fa-copy"></i> {{ __('levels.copy') ?? 'Copy' }}
                                            </button>
                                        </div>
                                        <small class="form-text text-muted">اضغط على Generate لإنشاء وحفظ المفتاح تلقائياً في قاعدة البيانات.</small>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- end basic form -->
    </div>
</div>
<!-- end wrapper  -->
 @push('script')
<script>
async function generateAndSave(type, btnElement) {
    const uniqueSecret = 'sk_' + crypto.randomUUID().replace(/-/g, '') + Math.random().toString(36).substring(2, 10);
    const inputField = document.getElementById('input-' + type);
    const originalBtnText = btnElement.innerHTML;
    btnElement.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
    btnElement.disabled = true;
    inputField.value = uniqueSecret;

    try {
        const response = await fetch("{{ route('secrets.store') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ secrets: { [type]: uniqueSecret } })
        });

        const data = await response.json();
        if (response.ok && data.success) {
            alert('تم توليد وحفظ المفتاح لـ ' + type + ' بنجاح');
        } else {
            alert('حدث خطأ أثناء حفظ المفتاح');
            inputField.value = '';
        }
    } catch (error) {
        console.error('Error:', error);
        alert('فشل الاتصال بالخادم');
        inputField.value = '';
    } finally {
        btnElement.innerHTML = originalBtnText;
        btnElement.disabled = false;
    }
}

function copySecret(type) {
    const copyText = document.getElementById('input-' + type);
    if (!copyText.value) {
        alert('لا يوجد مفتاح لنسخه! يرجى توليد المفتاح أولاً.');
        return;
    }
    navigator.clipboard.writeText(copyText.value).then(() => {
        alert('تم نسخ المفتاح بنجاح');
    }).catch(err => {
        alert('فشل نسخ المفتاح، يرجى نسخه يدوياً');
    });
}
</script>
@endpush

@endsection()
