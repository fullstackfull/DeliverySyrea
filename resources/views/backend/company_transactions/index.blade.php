@extends('backend.partials.master')
@section('title')
Company Transactions Settings
@endsection

@section('maincontent')
<!-- wrapper  -->
<div class="container-fluid dashboard-content">
    <!-- pageheader -->
    <div class="row">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
            <div class="page-header">
                <div class="page-breadcrumb">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{route('dashboard.index')}}" class="breadcrumb-link">{{ __('levels.dashboard') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Company Transactions</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- end pageheader -->

    <div class="row">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
            
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Company Info Card -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fa fa-building"></i> Company Transactions Settings
                    </h5>
                    <a href="{{ route('company.transactions.edit') }}" class="btn btn-light btn-sm">
                        <i class="fa fa-edit"></i> Edit Settings
                    </a>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-muted">Company Type</h6>
                            <h4>
                                @if($companyType == \App\Enums\CompanyType::DELIVERY)
                                    <span class="badge badge-info">Delivery Company</span>
                                @else
                                    <span class="badge badge-primary">Shipping Company</span>
                                @endif
                            </h4>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Company Owner</h6>
                            <h4>{{ $companyOwner->name ?? '-' }}</h4>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pricing Settings -->
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fa fa-money-bill-wave"></i> Pricing Settings</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @if($companyType != \App\Enums\CompanyType::DELIVERY)
                            <!-- Rate Per KG (Shipping only) -->
                            <div class="col-md-6 mb-3">
                                <div class="border rounded p-3 h-100">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fa fa-weight fa-2x text-primary mr-3"></i>
                                        <div>
                                            <h6 class="mb-0 text-muted">Rate Per KG</h6>
                                            <small>Shipping rate per kilogram</small>
                                        </div>
                                    </div>
                                    <h3 class="text-primary mb-0">
                                        {{ settings()->currency }} {{ number_format($companyOwner->rate_per_kg ?? 0, 2) }}
                                    </h3>
                                </div>
                            </div>
                        @endif

                        <!-- Rate Per KM -->
                        <div class="col-md-6 mb-3">
                            <div class="border rounded p-3 h-100">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fa fa-road fa-2x text-success mr-3"></i>
                                    <div>
                                        <h6 class="mb-0 text-muted">Rate Per KM</h6>
                                        <small>Delivery rate per kilometer</small>
                                    </div>
                                </div>
                                <h3 class="text-success mb-0">
                                    {{ settings()->currency }} {{ number_format($companyOwner->delivery_rate_per_km ?? 0, 2) }}
                                </h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Percentages Settings -->
            <div class="card mb-4">
                <div class="card-header bg-warning text-white">
                    <h5 class="mb-0"><i class="fa fa-percentage"></i> Percentages Settings</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Company Percentage -->
                        <div class="col-md-6 mb-3">
                            <div class="border rounded p-3 h-100">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fa fa-building fa-2x text-warning mr-3"></i>
                                    <div>
                                        <h6 class="mb-0 text-muted">Company Percentage</h6>
                                        <small>Profit percentage for the company (goes to Profits Wallet)</small>
                                    </div>
                                </div>
                                <h3 class="text-warning mb-0">
                                    {{ number_format($companyOwner->company_percentage ?? 0, 2) }}%
                                </h3>
                            </div>
                        </div>

                        <!-- Delivery Worker Percentage -->
                        <div class="col-md-6 mb-3">
                            <div class="border rounded p-3 h-100">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fa fa-truck fa-2x text-danger mr-3"></i>
                                    <div>
                                        <h6 class="mb-0 text-muted">Delivery Worker Percentage</h6>
                                        <small>Commission percentage for delivery (goes to Costs Wallet)</small>
                                    </div>
                                </div>
                                <h3 class="text-danger mb-0">
                                    {{ number_format($companyOwner->delivery_worker_percentage ?? 0, 2) }}%
                                </h3>
                            </div>
                        </div>
                    </div>

                    <!-- Total Percentages -->
                    @php
                        $totalPercentage = ($companyOwner->company_percentage ?? 0) + ($companyOwner->delivery_worker_percentage ?? 0);
                        $remainingPercentage = 100 - $totalPercentage;
                    @endphp
                    <div class="alert alert-info mt-3">
                        <div class="row">
                            <div class="col-md-4">
                                <strong>Total Percentages:</strong> {{ number_format($totalPercentage, 2) }}%
                            </div>
                            <div class="col-md-4">
                                <strong>Remaining (Net):</strong> {{ number_format($remainingPercentage, 2) }}%
                            </div>
                            <div class="col-md-4">
                                <strong>Status:</strong>
                                @if($totalPercentage > 100)
                                    <span class="badge badge-danger">Invalid (Exceeds 100%)</span>
                                @elseif($totalPercentage == 100)
                                    <span class="badge badge-warning">All allocated</span>
                                @else
                                    <span class="badge badge-success">Valid</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Distribution Example -->
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0"><i class="fa fa-calculator"></i> Distribution Example</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">Example of how 100 {{ settings()->currency }} delivery charge would be distributed:</p>
                    
                    @php
                        $exampleCharge = 100;
                        $companyAmount = $exampleCharge * (($companyOwner->company_percentage ?? 0) / 100);
                        $workerAmount = $exampleCharge * (($companyOwner->delivery_worker_percentage ?? 0) / 100);
                        $netAmount = $exampleCharge - $companyAmount - $workerAmount;
                    @endphp

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="thead-light">
                                <tr>
                                    <th>Item</th>
                                    <th>Percentage</th>
                                    <th>Amount</th>
                                    <th>Destination Wallet</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong>Company Profit</strong></td>
                                    <td>{{ number_format($companyOwner->company_percentage ?? 0, 2) }}%</td>
                                    <td>{{ settings()->currency }} {{ number_format($companyAmount, 2) }}</td>
                                    <td><span class="badge badge-warning">Profits Wallet</span></td>
                                </tr>
                                <tr>
                                    <td><strong>Delivery Commission</strong></td>
                                    <td>{{ number_format($companyOwner->delivery_worker_percentage ?? 0, 2) }}%</td>
                                    <td>{{ settings()->currency }} {{ number_format($workerAmount, 2) }}</td>
                                    <td><span class="badge badge-danger">Costs Wallet</span></td>
                                </tr>
                                <tr>
                                    <td><strong>Net Amount</strong></td>
                                    <td>{{ number_format($remainingPercentage, 2) }}%</td>
                                    <td>{{ settings()->currency }} {{ number_format($netAmount, 2) }}</td>
                                    <td><span class="badge badge-danger">Costs Wallet</span></td>
                                </tr>
                                <tr class="table-primary">
                                    <td colspan="2"><strong>Total</strong></td>
                                    <td><strong>{{ settings()->currency }} {{ number_format($exampleCharge, 2) }}</strong></td>
                                    <td>-</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- end wrapper  -->
@endsection