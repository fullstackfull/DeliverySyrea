@extends('backend.partials.master')
@section('title')
Recharge Subordinate Wallet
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
                            <li class="breadcrumb-item"><a href="{{ route('wallet.request.index1') }}" class="breadcrumb-link">Wallets</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Recharge Subordinate Wallet</li>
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
                    <h5 class="mb-0"><i class="fa fa-money-bill-wave"></i> Recharge Subordinate Wallet</h5>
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

                    <form action="{{ route('company.wallet.recharge.store') }}" method="POST" id="recharge-form">
                        @csrf

                        <!-- Select Subordinate User -->
                        <div class="form-group row">
                            <label class="col-12 col-lg-3 col-form-label text-lg-right">
                                <strong>Select Subordinate User <span class="text-danger">*</span></strong>
                            </label>
                            <div class="col-12 col-lg-6">
                                <select name="subordinate_user_id" id="subordinate_user_id" class="form-control select2" required>
                                    <option value="">-- Select Subordinate User --</option>
                                    @foreach($subordinates as $sub)
                                        <option value="{{ $sub->id }}" 
                                            {{ old('subordinate_user_id', request('subordinate_user_id')) == $sub->id ? 'selected' : '' }}>
                                            {{ $sub->name }} 
                                            @if($sub->user_type == 2)
                                                (Merchant)
                                            @elseif($sub->user_type == 3)
                                                (Delivery)
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Select Wallet -->
                        <div class="form-group row">
                            <label class="col-12 col-lg-3 col-form-label text-lg-right">
                                <strong>Select Wallet <span class="text-danger">*</span></strong>
                            </label>
                            <div class="col-12 col-lg-6">
                                <select name="wallet_id" id="wallet_id" class="form-control select2" required>
                                    <option value="">-- Select Wallet --</option>
                                    @foreach($selectedUserWallets ?? [] as $wallet)
                                        <option value="{{ $wallet->id }}" 
                                            {{ old('wallet_id') == $wallet->id ? 'selected' : '' }}
                                            data-balance="{{ $wallet->balance }}"
                                            data-status="{{ $wallet->status }}">
                                            {{ ucfirst($wallet->type) }} - {{ $wallet->currency }} 
                                            (Balance: {{ number_format($wallet->balance, 2) }})
                                            @if($wallet->status == 'frozen')
                                                [Frozen]
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                                <small class="form-text text-muted">
                                    Wallets will be loaded automatically when selecting a subordinate user
                                </small>
                            </div>
                        </div>

                        <!-- Display Selected Wallet Info -->
                        <div id="wallet-info" class="alert alert-info d-none">
                            <strong>Wallet Information:</strong>
                            <span id="wallet-balance"></span>
                        </div>

                        <!-- Amount -->
                        <div class="form-group row">
                            <label class="col-12 col-lg-3 col-form-label text-lg-right">
                                <strong>Amount <span class="text-danger">*</span></strong>
                            </label>
                            <div class="col-12 col-lg-6">
                                <input type="number" name="amount" id="amount" 
                                    class="form-control @error('amount') is-invalid @enderror" 
                                    value="{{ old('amount') }}" 
                                    step="0.01" min="0.01" 
                                    placeholder="Enter amount" required>
                                @error('amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Payment Method -->
                        <div class="form-group row">
                            <label class="col-12 col-lg-3 col-form-label text-lg-right">
                                <strong>Payment Method <span class="text-danger">*</span></strong>
                            </label>
                            <div class="col-12 col-lg-6">
                                <select name="payment_method" id="payment_method" class="form-control @error('payment_method') is-invalid @enderror" required>
                                    <option value="">-- Select Payment Method --</option>
                                    <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                                    <option value="online" {{ old('payment_method') == 'online' ? 'selected' : '' }}>Online</option>
                                    <option value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                                    <option value="company_credit" {{ old('payment_method') == 'company_credit' ? 'selected' : '' }}>Company Credit</option>
                                </select>
                                @error('payment_method')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Reference -->
                        <div class="form-group row">
                            <label class="col-12 col-lg-3 col-form-label text-lg-right">
                                <strong>Reference Number</strong>
                            </label>
                            <div class="col-12 col-lg-6">
                                <input type="text" name="reference" id="reference" 
                                    class="form-control @error('reference') is-invalid @enderror" 
                                    value="{{ old('reference') }}" 
                                    placeholder="Reference number (optional)" maxlength="255">
                                @error('reference')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">
                                    Operation or invoice number (will be generated automatically if left empty)
                                </small>
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="form-group row">
                            <label class="col-12 col-lg-3 col-form-label text-lg-right">
                                <strong>Notes</strong>
                            </label>
                            <div class="col-12 col-lg-6">
                                <textarea name="notes" id="notes" rows="3" 
                                    class="form-control @error('notes') is-invalid @enderror" 
                                    placeholder="Any additional notes (optional)" maxlength="500">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="form-group row">
                            <div class="col-12 col-lg-9 offset-lg-3">
                                <button type="submit" class="btn btn-primary btn-space">
                                    <i class="fa fa-check"></i> Recharge Wallet
                                </button>
                                <a href="{{ route('wallet.request.index1') }}" class="btn btn-secondary btn-space">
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

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script type="text/javascript">
        $(document).ready(function(){ 
            // Initialize Select2
            $('.select2').select2({
                placeholder: "Select...",
                allowClear: true,
                dir: "rtl"
            });

            // When subordinate user changes - fetch their wallets via AJAX
            $('#subordinate_user_id').on('change', function() {
                var userId = $(this).val();
                var walletSelect = $('#wallet_id');
                
                // Clear current list
                walletSelect.empty().append('<option value="">-- Loading... --</option>');
                $('#wallet-info').addClass('d-none');
                
                if (!userId) {
                    walletSelect.empty().append('<option value="">-- Select Wallet --</option>');
                    return;
                }

                // Fetch wallets via AJAX
                $.ajax({
                    url: '{{ url("admin/get-user-wallets") }}/' + userId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        walletSelect.empty().append('<option value="">-- Select Wallet --</option>');
                        
                        if (response.wallets && response.wallets.length > 0) {
                            $.each(response.wallets, function(index, wallet) {
                                var statusText = wallet.status === 'frozen' ? ' [Frozen]' : '';
                                var optionText = wallet.type + ' - ' + wallet.currency + 
                                    ' (Balance: ' + parseFloat(wallet.balance).toFixed(2) + ')' + statusText;
                                
                                walletSelect.append(
                                    $('<option>', {
                                        value: wallet.id,
                                        text: optionText,
                                        'data-balance': wallet.balance,
                                        'data-status': wallet.status
                                    })
                                );
                            });
                        } else {
                            walletSelect.append('<option value="">-- No wallets found --</option>');
                        }
                        
                        walletSelect.trigger('change');
                    },
                    error: function(xhr, status, error) {
                        console.error('Error fetching wallets:', error);
                        walletSelect.empty().append('<option value="">-- Error loading --</option>');
                        alert('Error fetching wallets. Please try again.');
                    }
                });
            });

            // When wallet changes - display its information
            $('#wallet_id').on('change', function() {
                var selectedOption = $(this).find(':selected');
                var balance = selectedOption.data('balance');
                var status = selectedOption.data('status');
                
                if (balance !== undefined) {
                    $('#wallet-balance').text('Current Balance: ' + parseFloat(balance).toFixed(2));
                    $('#wallet-info').removeClass('d-none');
                    
                    if (status === 'frozen') {
                        $('#wallet-info').removeClass('alert-info').addClass('alert-warning');
                        $('#wallet-balance').append(' <strong class="text-danger">(Wallet is frozen - cannot recharge)</strong>');
                        $('#amount, #recharge-form button[type="submit"]').prop('disabled', true);
                    } else {
                        $('#wallet-info').removeClass('alert-warning').addClass('alert-info');
                        $('#amount, #recharge-form button[type="submit"]').prop('disabled', false);
                    }
                } else {
                    $('#wallet-info').addClass('d-none');
                    $('#amount, #recharge-form button[type="submit"]').prop('disabled', false);
                }
            });

            // Confirm before submission
            $('#recharge-form').on('submit', function(e) {
                var amount = parseFloat($('#amount').val());
                var selectedOption = $('#wallet_id').find(':selected');
                var status = selectedOption.data('status');
                
                if (status === 'frozen') {
                    e.preventDefault();
                    alert('Cannot recharge a frozen wallet!');
                    return false;
                }
                
                if (!confirm('Are you sure you want to recharge the wallet with amount: ' + amount.toFixed(2) + '?')) {
                    e.preventDefault();
                    return false;
                }
            });

            // Auto-load wallets if subordinate_user_id is specified
            @if(request('subordinate_user_id'))
                $('#subordinate_user_id').trigger('change');
            @endif
        });
    </script>
@endpush