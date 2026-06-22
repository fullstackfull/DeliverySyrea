@extends('backend.partials.master')
@section('title')
    {{ __('levels.subscription') }}
@endsection
@section('maincontent')
    <div class="container-fluid dashboard-content">
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="page-header">
                    <div class="page-breadcrumb">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}"
                                        class="breadcrumb-link">{{ __('levels.dashboard') }}</a></li>
                                <li class="breadcrumb-item"><a href="javascript:void(0)"
                                        class="breadcrumb-link active">{{ __('levels.subscription') }}</a></li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        {{-- Current Subscription --}}
       @php
    $currentSubscription = \App\Models\Merchant_subscription::with('plan')
        ->where('user_id', auth()->id())
        ->where('expired_date', '>=', \Carbon\Carbon::now()->toDateString())
        ->first();
@endphp

        @if($currentSubscription)
            <div class="row">
                <div class="col-xl-12">
                    <div class="card border-success">
                        <div class="card-header bg-success text-white">
                            <h4 class="mb-0"><i class="fa fa-check-circle"></i> Your Current Subscription</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <strong>Plan:</strong> {{ $currentSubscription->plan->name ?? '-' }}
                                </div>
                                <div class="col-md-3">
                                    <strong>Start Date:</strong> {{ $currentSubscription->start_date }}
                                </div>
                                <div class="col-md-3">
                                    <strong>Expiry Date:</strong> {{ $currentSubscription->expired_date }}
                                </div>
                                <div class="col-md-3">
                                    <strong>Parcel Count:</strong> {{ $currentSubscription->plan->parcel_count ?? 0 }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- Available Plans --}}
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="mb-0">Choose a Plan That Suits You</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @forelse($plans as $plan)
                                <div class="col-lg-4 col-md-6 mb-4">
                                    <div class="card h-100 shadow-sm {{ $currentSubscription && $currentSubscription->merchant_plan_id == $plan->id ? 'border-primary' : '' }}">
                                        <div class="card-header bg-primary text-white text-center">
                                            <h4 class="mb-0">{{ $plan->name }}</h4>
                                        </div>
                                        <div class="card-body text-center">
                                            <h2 class="text-primary mb-4">
                                                ${{ number_format($plan->price, 2) }}
                                            </h2>
                                            <ul class="list-unstyled mb-4">
                                                <li class="mb-2">
                                                    <i class="fa fa-box text-success"></i>
                                                    <strong>{{ $plan->parcel_count }}</strong> Parcels
                                                </li>
                                                <li class="mb-2">
                                                    <i class="fa fa-user text-success"></i>
                                                    <strong>{{ $plan->deliveryman_count }}</strong> Delivery Men
                                                </li>
                                                <li class="mb-2">
                                                    <i class="fa fa-calendar text-success"></i>
                                                    <strong>{{ $plan->days_count }}</strong> Days
                                                </li>
                                                @if($plan->description)
                                                    <li class="mt-3 text-muted">
                                                        <small>{{ $plan->description }}</small>
                                                    </li>
                                                @endif
                                            </ul>
                                        </div>
                                        <div class="card-footer text-center">
                                            @if($currentSubscription && $currentSubscription->merchant_plan_id == $plan->id)
                                                <span class="badge badge-success badge-lg">Current Plan</span>
                                            @else
                                                <form action="{{ route('merchant-subscription.payment') }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                                                    <button type="submit" class="btn btn-primary btn-lg btn-block">
                                                        <i class="fa fa-credit-card"></i> Subscribe Now
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12">
                                    <div class="alert alert-info text-center">
                                        <i class="fa fa-info-circle"></i> No plans available at the moment
                                    </div>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .card.shadow-sm:hover {
            transform: translateY(-5px);
            transition: all 0.3s ease;
            box-shadow: 0 8px 16px rgba(0,0,0,0.1) !important;
        }
        .badge-lg {
            font-size: 1.1rem;
            padding: 0.5rem 1rem;
        }
    </style>
@endpush