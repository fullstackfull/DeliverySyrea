@extends('backend.partials.master')
@section('title')
My Wallets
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
                            <li class="breadcrumb-item active" aria-current="page">My Wallets</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- end pageheader -->

    <div class="row">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">

            @if($wallets->isEmpty())
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="fa fa-wallet fa-3x text-muted mb-3"></i>
                        <h4 class="text-muted">You don't have any wallets yet.</h4>
                    </div>
                </div>
            @else

            <!-- Total Stats Card -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fa fa-wallet"></i> My Wallets Summary</h5>
                    <a href="{{ route('wallet.recharge.form') }}" class="btn btn-success btn-sm">
            <i class="fa fa-plus-circle"></i> Recharge Wallet
        </a>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 col-sm-6 mb-3">
                            <div class="border rounded p-3 text-center">
                                <small class="text-muted d-block">Total Balance (All Wallets)</small>
                                <h3 class="mb-0 text-primary">{{ settings()->currency }} {{ number_format($totalBalance ?? 0, 2) }}</h3>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6 mb-3">
                            <div class="border rounded p-3 text-center">
                                <small class="text-muted d-block">Total Deposits</small>
                                <h3 class="mb-0 text-success">{{ settings()->currency }} {{ number_format($totalCredit ?? 0, 2) }}</h3>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6 mb-3">
                            <div class="border rounded p-3 text-center">
                                <small class="text-muted d-block">Total Withdrawals</small>
                                <h3 class="mb-0 text-danger">{{ settings()->currency }} {{ number_format($totalDebit ?? 0, 2) }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter Form -->
            <div class="card mb-4">
                <div class="card-body">
                    <form action="{{ route('wallet.request.show') }}" method="GET" id="filter-form">
                        <div class="row">
                            <div class="form-group col-12 col-sm-6 col-md-4 col-lg-2">
                                <label for="wallet_id">Wallet</label>
                                <select style="width: 100%" id="wallet_id" name="wallet_id" class="form-control select2">
                                    <option value="" selected>All Wallets</option>
                                    @foreach($wallets as $w)
                                        <option value="{{ $w->id }}" {{ ($request->wallet_id ?? '') == $w->id ? 'selected' : '' }}>
                                            #{{ $w->id }} - {{ $w->type }} ({{ $w->currency }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group col-12 col-sm-6 col-md-4 col-lg-2">
                                <label for="date">Date Range</label>
                                <input type="text" autocomplete="off" id="date" name="date" placeholder="Select Date Range" class="form-control date_range_picker" value="{{ old('date', $request->date ?? '') }}">
                            </div>

                            <div class="form-group col-12 col-sm-6 col-md-4 col-lg-2">
                                <label for="operation_type">Operation Type</label>
                                <select style="width: 100%" id="operation_type" name="operation_type" class="form-control select2">
                                    <option value="" selected>All Types</option>
                                    <option value="credit" {{ ($request->operation_type ?? '') == 'credit' ? 'selected' : '' }}>Deposit (Credit)</option>
                                    <option value="debit" {{ ($request->operation_type ?? '') == 'debit' ? 'selected' : '' }}>Withdrawal (Debit)</option>
                                </select>
                            </div>

                            <div class="form-group col-12 col-sm-6 col-md-4 col-lg-3">
                                <label for="search">Search</label>
                                <input id="search" type="text" name="search" placeholder="Search description / reference" autocomplete="off" class="form-control" value="{{ old('search', $request->search ?? '') }}">
                            </div>

                            <div class="form-group col-12 col-sm-6 col-md-12 col-lg-3 pt-1 pl-0">
                                <div class="col-12 pt-3 d-flex justify-content-end">
                                    <button type="submit" class="btn btn-sm btn-space btn-primary"><i class="fa fa-filter"></i> Filter</button>
                                    <a href="{{ route('wallet.request.show') }}" class="btn btn-sm btn-space btn-secondary ml-2"><i class="fa fa-eraser"></i> Clear</a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Wallets List -->
            <div class="row mb-4">
                @foreach($wallets as $wallet)
                    <div class="col-lg-4 col-md-6 mb-3">
                        <div class="card h-100 border-left-{{ $wallet->status == 'active' ? 'success' : 'danger' }}" style="border-left-width: 4px !important;">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="mb-0">
                                        <i class="fa fa-wallet text-primary"></i>
                                        Wallet #{{ $wallet->id }}
                                    </h5>
                                    @if($wallet->status == 'active')
                                        <span class="badge badge-success">Active</span>
                                    @else
                                        <span class="badge badge-danger">Frozen</span>
                                    @endif
                                </div>
                                <div class="mb-2">
                                    <small class="text-muted">Type:</small>
                                    <span class="badge badge-info ml-1">{{ $wallet->type }}</span>
                                    <span class="badge badge-secondary ml-1">{{ $wallet->currency }}</span>
                                </div>
                                <hr>
                                <div class="row text-center">
                                    <div class="col-4">
                                        <small class="text-muted d-block">Balance</small>
                                        <strong class="text-primary">{{ number_format($wallet->balance, 2) }}</strong>
                                    </div>
                                    <div class="col-4">
                                        <small class="text-muted d-block">Deposits</small>
                                        <strong class="text-success">{{ number_format($walletStats[$wallet->id]['totalCredit'] ?? 0, 2) }}</strong>
                                    </div>
                                    <div class="col-4">
                                        <small class="text-muted d-block">Withdrawals</small>
                                        <strong class="text-danger">{{ number_format($walletStats[$wallet->id]['totalDebit'] ?? 0, 2) }}</strong>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-light">
                                <small class="text-muted">Created: {{ $wallet->created_at ? $wallet->created_at->format('Y-m-d') : '-' }}</small>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Transactions Table -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fa fa-list"></i> Transaction History</h5>
                    <span class="badge badge-primary">{{ $transactions->total() }} Transaction(s)</span>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered">
                            <thead class="thead-light">
                                <tr>
                                    <th>#</th>
                                    <th>Wallet</th>
                                    <th>Amount</th>
                                    <th>Type</th>
                                    <th>Category</th>
                                    <th>Balance After</th>
                                    <th>Description</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transactions ?? [] as $transaction)
                                    <tr>
                                        <td>{{ $transaction->id }}</td>
                                        <td>
                                            <span class="badge badge-secondary">
                                                #{{ $transaction->my_wallet_id }} - {{ $transaction->myWallet->type ?? '-' }}
                                            </span>
                                        </td>
                                        <td>
                                            <strong class="{{ $transaction->operation_type == 'credit' ? 'text-success' : 'text-danger' }}">
                                                {{ $transaction->operation_type == 'credit' ? '+' : '-' }}
                                                {{ number_format($transaction->amount, 2) }}
                                            </strong>
                                        </td>
                                        <td>
                                            @if($transaction->operation_type == 'credit')
                                                <span class="badge badge-success">Deposit</span>
                                            @else
                                                <span class="badge badge-danger">Withdrawal</span>
                                            @endif
                                        </td>
                                        <td>{{ $transaction->category ?? '-' }}</td>
                                        <td>{{ number_format($transaction->balance_after, 2) }}</td>
                                        <td>{{ $transaction->description ?? '-' }}</td>
                                        <td>{{ $transaction->created_at ? $transaction->created_at->format('Y-m-d H:i') : '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4">
                                            <i class="fa fa-inbox fa-2x text-muted mb-2"></i>
                                            <p class="text-muted mb-0">No Transactions Found</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        @if(isset($transactions) && $transactions->hasPages())
                            {{ $transactions->appends(request()->query())->links() }}
                        @endif
                    </div>
                </div>
            </div>

            @endif

        </div>
    </div>
</div>
@endsection

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <script type="text/javascript" src="{{ static_asset('backend/js/date-range-picker/date-range-picker-custom.js') }}"></script>
    <script type="text/javascript">
        $(document).ready(function(){
            $('.select2').select2();
        });
    </script>
@endpush