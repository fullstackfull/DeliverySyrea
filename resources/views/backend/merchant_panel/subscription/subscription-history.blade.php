@extends('backend.partials.master')
@section('title')
    {{ __('levels.subscription_history') }}
@endsection
@section('maincontent')
<!-- wrapper -->
<div class="container-fluid dashboard-content">
    <!-- pageheader -->
    <div class="row">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
            <div class="page-header">
                <div class="page-breadcrumb">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="{{ route('dashboard.index') }}" class="breadcrumb-link">{{ __('levels.dashboard') }}</a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="{{ route('merchant-subscription.subscription') }}" class="breadcrumb-link">{{ __('levels.subscription') }}</a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="javascript:void(0)" class="breadcrumb-link active">{{ __('levels.subscription_history') }}</a>
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- end pageheader -->

    <div class="row">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
            
            {{-- الاشتراك الحالي (إن وجد) --}}
            @php
                $currentSubscription = \App\Models\Merchant_subscription::with('plan')
                    ->where('user_id', auth()->id())
                    ->where('expired_date', '>=', \Carbon\Carbon::now()->toDateString())
                    ->first();
            @endphp

            @if($currentSubscription)
                <div class="card border-success mb-4">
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
                                <strong>Parcels Limit:</strong> {{ $currentSubscription->plan->parcel_count ?? 0 }}
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- جدول سجل الاشتراكات --}}
            <div class="card">
                <div class="row pl-4 pr-4 pt-4">
                    <div class="col-6">
                        <p class="h3">{{ __('levels.subscription_history') }}</p>
                    </div>
                    <div class="col-6 text-right">
                        <a href="{{ route('merchant-subscription.subscription') }}" class="btn btn-primary btn-sm">
                            <i class="fa fa-plus"></i> Upgrade / Renew Plan
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" style="width:100%">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('levels.plan') }}</th>
                                    <th>Price</th>
                                    <th>Parcels</th>
                                    <th>Delivery Men</th>
                                    <th>Duration</th>
                                    <th>Start Date</th>
                                    <th>Expiry Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $i = 0;
                                    $today = \Carbon\Carbon::now()->toDateString();
                                @endphp
                                @forelse ($subscriptions as $subscription)
                                    @php
                                        $isExpired = $subscription->expired_date < $today;
                                        $isActive  = !$isExpired;
                                    @endphp
                                    <tr>
                                        <td>{{ ++$i }}</td>
                                        <td>
                                            <strong>{{ $subscription->plan->name ?? '-' }}</strong>
                                            @if(!empty($subscription->plan->description))
                                                <br><small class="text-muted">{{ $subscription->plan->description }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="text-primary font-weight-bold">
                                                ${{ number_format($subscription->plan->price ?? 0, 2) }}
                                            </span>
                                        </td>
                                        <td>{{ $subscription->plan->parcel_count ?? 0 }}</td>
                                        <td>{{ $subscription->plan->deliveryman_count ?? 0 }}</td>
                                        <td>{{ $subscription->plan->days_count ?? 0 }} Days</td>
                                        <td>
                                            <span class="badge badge-info">
                                                {{ \Carbon\Carbon::parse($subscription->start_date)->format('Y-m-d') }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge {{ $isExpired ? 'badge-secondary' : 'badge-warning' }}">
                                                {{ \Carbon\Carbon::parse($subscription->expired_date)->format('Y-m-d') }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($isActive)
                                                <span class="badge badge-success">Active</span>
                                            @else
                                                <span class="badge badge-danger">Expired</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center py-4">
                                            <div class="alert alert-info mb-0">
                                                <i class="fa fa-info-circle"></i> No subscription history found.
                                                <br>
                                                <a href="{{ route('merchant-subscription.subscription') }}" class="btn btn-sm btn-primary mt-2">
                                                    Subscribe to a Plan
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    @if($subscriptions->count() > 0)
                        <div class="px-3 d-flex flex-row-reverse align-items-center">
                            <span>{{ $subscriptions->links() }}</span>
                            <p class="p-2 small">
                                {!! __('Showing') !!}
                                <span class="font-medium">{{ $subscriptions->firstItem() }}</span>
                                {!! __('to') !!}
                                <span class="font-medium">{{ $subscriptions->lastItem() }}</span>
                                {!! __('of') !!}
                                <span class="font-medium">{{ $subscriptions->total() }}</span>
                                {!! __('results') !!}
                            </p>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</div>
<!-- end wrapper -->
@endsection

@push('styles')
    <style>
        .table-hover tbody tr:hover {
            background-color: rgba(0, 123, 255, 0.05);
        }
        .badge {
            font-size: 0.85rem;
            padding: 0.4rem 0.6rem;
        }
    </style>
@endpush