@extends('backend.partials.master')
@section('title')
Recharge Wallet
@endsection

@section('maincontent')
<div class="container-fluid dashboard-content">
    <!-- pageheader -->
    <div class="row">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
            <div class="page-header">
                <div class="page-breadcrumb">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{route('dashboard.index')}}" class="breadcrumb-link">{{ __('levels.dashboard') }}</a></li>
                            <li class="breadcrumb-item"><a href="{{route('wallet.request.show')}}" class="breadcrumb-link">My Wallet</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Recharge</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- end pageheader -->

    <div class="row">
        <div class="col-xl-8 col-lg-10 col-md-12 mx-auto">
            
            <!-- Recharge Form Card -->
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fa fa-money-bill-wave"></i> Recharge My Wallet</h5>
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

                    <form action="{{ route('wallet.recharge.store') }}" method="POST">
                        @csrf

                        <!-- Select Wallet -->
                        <div class="form-group mb-3">
                            <label for="wallet_id" class="font-weight-bold">
                                <i class="fa fa-wallet"></i> Select Wallet <span class="text-danger">*</span>
                            </label>
                            <select name="wallet_id" id="wallet_id" class="form-control select2 @error('wallet_id') is-invalid @enderror" required>
                                <option value="">-- Choose a Wallet --</option>
                                @foreach($wallets as $wallet)
                                    <option value="{{ $wallet->id }}" {{ old('wallet_id') == $wallet->id ? 'selected' : '' }}
                                        {{ $wallet->status !== 'active' ? 'disabled' : '' }}>
                                        #{{ $wallet->id }} - {{ ucfirst($wallet->type) }} ({{ $wallet->currency }})
                                        - Balance: {{ number_format($wallet->balance, 2) }}
                                        @if($wallet->status !== 'active') [FROZEN] @endif
                                    </option>
                                @endforeach
                            </select>
                            @error('wallet_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Amount -->
                        <div class="form-group mb-3">
                            <label for="amount" class="font-weight-bold">
                                <i class="fa fa-coins"></i> Amount <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">{{ settings()->currency }}</span>
                                </div>
                                <input type="number" step="0.01" min="1" name="amount" id="amount"
                                    class="form-control @error('amount') is-invalid @enderror"
                                    value="{{ old('amount') }}" placeholder="Enter amount" required>
                                @error('amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Payment Method -->
                        <div class="form-group mb-3">
                            <label class="font-weight-bold">
                                <i class="fa fa-credit-card"></i> Payment Method <span class="text-danger">*</span>
                            </label>
                            <div class="row">
                                <div class="col-md-4 mb-2">
                                    <div class="custom-control custom-radio">
                                        <input type="radio" id="payment_cash" name="payment_method" value="cash"
                                            class="custom-control-input" {{ old('payment_method', 'cash') == 'cash' ? 'checked' : '' }} required>
                                        <label class="custom-control-label" for="payment_cash">
                                            <i class="fa fa-money-bill"></i> Cash
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="custom-control custom-radio">
                                        <input type="radio" id="payment_online" name="payment_method" value="online"
                                            class="custom-control-input" {{ old('payment_method') == 'online' ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="payment_online">
                                            <i class="fa fa-credit-card"></i> Online Payment
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="custom-control custom-radio">
                                        <input type="radio" id="payment_bank" name="payment_method" value="bank_transfer"
                                            class="custom-control-input" {{ old('payment_method') == 'bank_transfer' ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="payment_bank">
                                            <i class="fa fa-university"></i> Bank Transfer
                                        </label>
                                    </div>
                                </div>
                            </div>
                            @error('payment_method')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Reference Number -->
                        <div class="form-group mb-3">
                            <label for="reference" class="font-weight-bold">
                                <i class="fa fa-hashtag"></i> Reference Number (Optional)
                            </label>
                            <input type="text" name="reference" id="reference"
                                class="form-control @error('reference') is-invalid @enderror"
                                value="{{ old('reference') }}" placeholder="Transaction / Receipt number">
                            <small class="text-muted">Leave empty to auto-generate</small>
                            @error('reference')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Notes -->
                        <div class="form-group mb-3">
                            <label for="notes" class="font-weight-bold">
                                <i class="fa fa-sticky-note"></i> Notes (Optional)
                            </label>
                            <textarea name="notes" id="notes" rows="3"
                                class="form-control @error('notes') is-invalid @enderror"
                                placeholder="Any additional notes...">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Summary Box -->
                        <div class="alert alert-info mt-4">
                            <h6 class="mb-2"><i class="fa fa-info-circle"></i> Summary</h6>
                            <div class="d-flex justify-content-between mb-1">
                                <span>Amount to recharge:</span>
                                <strong id="summary-amount">{{ settings()->currency }} 0.00</strong>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Payment Method:</span>
                                <strong id="summary-method">-</strong>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('wallet.request.show') }}" class="btn btn-secondary">
                                <i class="fa fa-arrow-left"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="fa fa-check"></i> Confirm Recharge
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function(){
            $('.select2').select2();

            // Update summary dynamically
            function updateSummary() {
                const amount = parseFloat($('#amount').val()) || 0;
                const currency = '{{ settings()->currency }}';
                $('#summary-amount').text(currency + ' ' + amount.toFixed(2));

                const method = $('input[name="payment_method"]:checked').val();
                const methodNames = {
                    'cash': 'Cash',
                    'online': 'Online Payment',
                    'bank_transfer': 'Bank Transfer'
                };
                $('#summary-method').text(methodNames[method] || '-');
            }

            $('#amount').on('input', updateSummary);
            $('input[name="payment_method"]').on('change', updateSummary);
            updateSummary();
        });
    </script>
@endpush