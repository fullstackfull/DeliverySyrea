@extends('backend.partials.master')
@section('title')
Edit Company Transactions Settings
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
                            <li class="breadcrumb-item"><a href="{{ route('company.transactions.index') }}" class="breadcrumb-link">Company Transactions</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Edit Settings</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- end pageheader -->

    <div class="row">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fa fa-edit"></i> Edit Company Transactions Settings
                        @if($companyType == \App\Enums\CompanyType::DELIVERY)
                            <span class="badge badge-info ml-2">Delivery Company</span>
                        @else
                            <span class="badge badge-primary ml-2">Shipping Company</span>
                        @endif
                    </h5>
                </div>
                <div class="card-body">
                    
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('company.transactions.update') }}" method="POST" id="settings-form">
                        @csrf
                        @method('PUT')

                        <!-- Company Type (Read-only) -->
                        <div class="form-group row">
                            <label class="col-12 col-lg-3 col-form-label text-lg-right">
                                <strong>Company Type</strong>
                            </label>
                            <div class="col-12 col-lg-6">
                                <input type="text" class="form-control" 
                                    value="{{ $companyType == \App\Enums\CompanyType::DELIVERY ? 'Delivery Company' : 'Shipping Company' }}" 
                                    readonly>
                                <small class="form-text text-muted">
                                    Company type cannot be changed from here
                                </small>
                            </div>
                        </div>

                        <!-- Rate Per KG (Shipping only) -->
                        @if($companyType != \App\Enums\CompanyType::DELIVERY)
                            <div class="form-group row">
                                <label class="col-12 col-lg-3 col-form-label text-lg-right">
                                    <strong>Rate Per KG <span class="text-danger">*</span></strong>
                                </label>
                                <div class="col-12 col-lg-6">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">{{ settings()->currency }}</span>
                                        </div>
                                        <input type="number" name="rate_per_kg" id="rate_per_kg" 
                                            class="form-control @error('rate_per_kg') is-invalid @enderror" 
                                            value="{{ old('rate_per_kg', $companyOwner->rate_per_kg ?? 0) }}" 
                                            step="0.01" min="0" required>
                                        @error('rate_per_kg')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <small class="form-text text-muted">
                                        Shipping rate per kilogram
                                    </small>
                                </div>
                            </div>
                        @endif

                        <!-- Rate Per KM -->
                        <div class="form-group row">
                            <label class="col-12 col-lg-3 col-form-label text-lg-right">
                                <strong>Rate Per KM <span class="text-danger">*</span></strong>
                            </label>
                            <div class="col-12 col-lg-6">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">{{ settings()->currency }}</span>
                                    </div>
                                    <input type="number" name="delivery_rate_per_km" id="delivery_rate_per_km" 
                                        class="form-control @error('delivery_rate_per_km') is-invalid @enderror" 
                                        value="{{ old('delivery_rate_per_km', $companyOwner->delivery_rate_per_km ?? 0) }}" 
                                        step="0.01" min="0" required>
                                    @error('delivery_rate_per_km')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <small class="form-text text-muted">
                                    Delivery rate per kilometer
                                </small>
                            </div>
                        </div>

                        <hr class="my-4">
                        <h5 class="mb-3"><i class="fa fa-percentage"></i> Percentages Settings</h5>

                        <!-- Company Percentage -->
                        <div class="form-group row">
                            <label class="col-12 col-lg-3 col-form-label text-lg-right">
                                <strong>Company Percentage <span class="text-danger">*</span></strong>
                            </label>
                            <div class="col-12 col-lg-6">
                                <div class="input-group">
                                    <input type="number" name="company_percentage" id="company_percentage" 
                                        class="form-control @error('company_percentage') is-invalid @enderror" 
                                        value="{{ old('company_percentage', $companyOwner->company_percentage ?? 0) }}" 
                                        step="0.01" min="0" max="100" required>
                                    <div class="input-group-append">
                                        <span class="input-group-text">%</span>
                                    </div>
                                    @error('company_percentage')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <small class="form-text text-muted">
                                    Profit percentage for the company → goes to <span class="badge badge-warning">Profits Wallet</span>
                                </small>
                            </div>
                        </div>

                        <!-- Delivery Worker Percentage -->
                        <div class="form-group row">
                            <label class="col-12 col-lg-3 col-form-label text-lg-right">
                                <strong>Delivery Worker Percentage <span class="text-danger">*</span></strong>
                            </label>
                            <div class="col-12 col-lg-6">
                                <div class="input-group">
                                    <input type="number" name="delivery_worker_percentage" id="delivery_worker_percentage" 
                                        class="form-control @error('delivery_worker_percentage') is-invalid @enderror" 
                                        value="{{ old('delivery_worker_percentage', $companyOwner->delivery_worker_percentage ?? 0) }}" 
                                        step="0.01" min="0" max="100" required>
                                    <div class="input-group-append">
                                        <span class="input-group-text">%</span>
                                    </div>
                                    @error('delivery_worker_percentage')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <small class="form-text text-muted">
                                    Commission percentage for delivery worker → goes to <span class="badge badge-danger">Costs Wallet</span>
                                </small>
                            </div>
                        </div>

                        <!-- Total Percentages Display -->
                        <div class="form-group row">
                            <label class="col-12 col-lg-3 col-form-label text-lg-right">
                                <strong>Total Percentages</strong>
                            </label>
                            <div class="col-12 col-lg-6">
                                <div class="alert alert-info mb-0">
                                    <div class="row">
                                        <div class="col-6">
                                            <strong>Total:</strong> <span id="total_percentage">0.00</span>%
                                        </div>
                                        <div class="col-6">
                                            <strong>Remaining (Net):</strong> <span id="remaining_percentage">100.00</span>%
                                        </div>
                                    </div>
                                    <div id="percentage_warning" class="mt-2 d-none">
                                        <small class="text-danger">
                                            <i class="fa fa-exclamation-triangle"></i> 
                                            Total percentages cannot exceed 100%
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="form-group row">
                            <div class="col-12 col-lg-9 offset-lg-3">
                                <button type="submit" id="submit_btn" class="btn btn-primary btn-space">
                                    <i class="fa fa-check"></i> Save Settings
                                </button>
                                <a href="{{ route('company.transactions.index') }}" class="btn btn-secondary btn-space">
                                    <i class="fa fa-times"></i> Cancel
                                </a>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- end wrapper  -->
@endsection

@push('scripts')
<script type="text/javascript">
    $(document).ready(function() {
        
        // Calculate percentages on load
        calculatePercentages();
        
        // Calculate percentages on input change
        $('#company_percentage, #delivery_worker_percentage').on('input change', function() {
            calculatePercentages();
        });

        function calculatePercentages() {
            var companyPercentage = parseFloat($('#company_percentage').val()) || 0;
            var workerPercentage = parseFloat($('#delivery_worker_percentage').val()) || 0;
            var totalPercentage = companyPercentage + workerPercentage;
            var remainingPercentage = 100 - totalPercentage;

            $('#total_percentage').text(totalPercentage.toFixed(2));
            $('#remaining_percentage').text(remainingPercentage.toFixed(2));

            if (totalPercentage > 100) {
                $('#percentage_warning').removeClass('d-none');
                $('#submit_btn').prop('disabled', true);
            } else {
                $('#percentage_warning').addClass('d-none');
                $('#submit_btn').prop('disabled', false);
            }
        }

        // Confirm before submission
        $('#settings-form').on('submit', function(e) {
            var companyPercentage = parseFloat($('#company_percentage').val()) || 0;
            var workerPercentage = parseFloat($('#delivery_worker_percentage').val()) || 0;
            var totalPercentage = companyPercentage + workerPercentage;

            if (totalPercentage > 100) {
                e.preventDefault();
                alert('Total percentages cannot exceed 100%!');
                return false;
            }

            if (!confirm('Are you sure you want to update the company transaction settings?')) {
                e.preventDefault();
                return false;
            }
        });
    });
</script>
@endpush