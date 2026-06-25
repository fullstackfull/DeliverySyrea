@extends('backend.partials.master')
@section('title')
New Wallets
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
                            <li class="breadcrumb-item"><a href="#" class="breadcrumb-link">Wallets</a></li>
                            <li class="breadcrumb-item"><a href="" class="breadcrumb-link active">List</a></li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- end pageheader -->

    <div class="row">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12"> 
            <!-- Filter Form -->
            <div class="card">
                <div class="card-body">
                    <form action="{{ url('admin/wallets') }}" method="GET" id="filter-form"> 
                        <div class="row">
                            <div class="form-group col-12 col-sm-6 col-md-4 col-lg-4 col-xl-2">
                                <label for="date">Date</label>
                                <input type="text" autocomplete="off" id="date" name="date" placeholder="Enter Date" class="form-control date_range_picker" value="{{ old('date', $request->date ?? '') }}">
                            </div>
                            <div class="form-group col-12 col-sm-6 col-md-4 col-lg-4 col-xl-2">
                                <label for="subordinate_id">Subordinate User</label>
                                <select style="width: 100%" id="subordinate_id" name="subordinate_id" class="form-control select2">
                                    <option value="" selected>Select Subordinate</option>
                                    @foreach($subordinateUsers ?? [] as $user)
                                        <option value="{{ $user->id }}" {{ ($request->subordinate_id ?? '') == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-12 col-sm-6 col-md-4 col-lg-4 col-xl-2">
                                <label for="wallet_type">Wallet Type</label>
                                <select style="width: 100%" id="wallet_type" name="wallet_type" class="form-control select2">
                                    <option value="" selected>Select Type</option>
                                    <option value="recharge" {{ ($request->wallet_type ?? '') == 'recharge' ? 'selected' : '' }}>Recharge</option>
                                    <option value="return" {{ ($request->wallet_type ?? '') == 'return' ? 'selected' : '' }}>Return</option>
                                    <option value="cod_float" {{ ($request->wallet_type ?? '') == 'cod_float' ? 'selected' : '' }}>COD Float</option>
                                </select>
                            </div>

                            <div class="form-group col-12 col-sm-6 col-md-4 col-lg-4 col-xl-2">
                                <label for="status">Status</label>
                                <select style="width: 100%" id="status" name="status" class="form-control select2">
                                    <option value="" selected>Select Status</option>
                                    <option value="active" {{ ($request->status ?? '') == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="frozen" {{ ($request->status ?? '') == 'frozen' ? 'selected' : '' }}>Frozen</option>
                                </select>
                            </div>

                            <div class="form-group col-12 col-sm-6 col-md-4 col-lg-4 col-xl-2">
                                <label for="merchant_id">Merchant</label>
                                <select style="width: 100%" id="merchant_id" name="merchant_id" class="form-control" data-url="{{ route('parcel.merchant.get') }}">
                                    <option value="" selected>Select Merchant</option>
                                </select>
                            </div> 

                            <div class="form-group col-12 col-sm-6 col-md-4 col-lg-4 col-xl-2">
                                <label for="search">Search</label>
                                <input id="search" type="text" name="search" placeholder="Search" autocomplete="off" class="form-control" value="{{ old('search', $request->search ?? '') }}">
                            </div>

                            <div class="form-group col-12 col-sm-6 col-md-4 col-lg-4 col-xl-2 pt-1 pl-0">
                                <div class="col-12 pt-3 d-flex justify-content text-right">
                                    <button type="submit" class="btn btn-sm btn-space btn-primary"><i class="fa fa-filter"></i> Filter</button>
                                    <a href="{{ url('admin/wallets') }}" class="btn btn-sm btn-space btn-secondary"><i class="fa fa-eraser"></i> Clear</a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row">
                <div class="col-lg-3 col-sm-6">
                    <div class="card">
                        <div class="card-body">
                            <p>Total Deposits</p>
                            <h3 class="mb-0">{{ settings()->currency }} {{ number_format($totalCredit ?? 0, 2) }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="card">
                        <div class="card-body">
                            <p>Total Withdrawals</p>
                            <h3 class="mb-0">{{ settings()->currency }} {{ number_format($totalDebit ?? 0, 2) }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6">
                                    <p>Active</p>
                                    <h3 class="mb-0">{{ $activeWalletsCount ?? 0 }}</h3>
                                </div>
                                <div class="col-lg-6">
                                    <p>Frozen</p>
                                    <h3 class="mb-0">{{ $frozenWalletsCount ?? 0 }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="card">
                        <div class="card-body">
                            <p>Total Balance</p>
                            <h3 class="mb-0">{{ settings()->currency }} {{ number_format($totalBalance ?? 0, 2) }}</h3>
                        </div>
                    </div>
                </div>
            </div>
           <!-- ========== Company Wallets Section ========== -->
<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="fa fa-building"></i> Company Wallets</h5>
    </div>
    
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <h4>Total Company Balance: {{ settings()->currency }} {{ number_format($companyTotalBalance ?? 0, 2) }}</h4>
            </div>
            <div class="col-md-6 text-right">
                <span class="badge badge-success">Active: {{ $companyActiveCount ?? 0 }}</span>
            </div>
        </div>
        
        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead class="thead-dark">
                    <tr>
                        <th>#</th>
                        <th>Company</th>
                        <th>Type</th>
                        <th>Currency</th>
                        <th>Balance</th>
                        <th>Status</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($companyWallets ?? [] as $wallet)
                        <tr>
                            <td>{{ $wallet->id }}</td>
                            <td>{{ $wallet->user->name ?? '-' }}</td>
                            <td>
                                <span class="badge badge-info">{{ $wallet->type }}</span>
                            </td>
                            <td>{{ $wallet->currency }}</td>
                            <td><strong>{{ number_format($wallet->balance, 2) }}</strong></td>
                            <td>
                                @if($wallet->status == 'active')
                                    <span class="badge badge-success">Active</span>
                                @else
                                    <span class="badge badge-danger">Frozen</span>
                                @endif
                            </td>
                            <td>{{ $wallet->created_at ? $wallet->created_at->format('Y-m-d H:i') : '-' }}</td>
                            <td>
                                <a href="{{ url('admin/wallets/' . $wallet->id) }}" class="btn btn-sm btn-primary">
                                    <i class="fa fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">No Company Wallets Found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            @if(isset($companyWallets))
                {{ $companyWallets->appends(request()->query())->links() }}
            @endif
        </div>
    </div>
</div>
<!-- ========== End Company Wallets Section ========== -->
            <!-- Tabs -->
            <div class="card">
                <div class="row pl-4 pr-4 pt-4">
                    <div class="col-6">
                        <p class="h3">Wallets</p>
                    </div>
                    <div class="col-6 text-right">
                        <!-- Recharge Subordinate Wallet Button (English) -->
                        <a href="{{ route('company.wallet.recharge.form') }}" 
                           class="btn btn-success btn-lg" title="Recharge Subordinate Wallet">
                            <i class="fa fa-plus-circle"></i> Recharge Subordinate Wallet
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <nav>
                        <div class="nav nav-tabs" id="nav-tab" role="tablist">
                            <button class="nav-link {{ !($request->tab ?? '') || $request->tab == 'wallets' ? 'active' : '' }}" 
                                id="nav-wallets-tab" data-bs-toggle="tab" data-bs-target="#nav-wallets" 
                                type="button" role="tab" aria-controls="nav-wallets" aria-selected="true">
                                Wallets
                            </button>
                            <button class="nav-link {{ ($request->tab ?? '') == 'transactions' ? 'active' : '' }}" 
                                id="nav-transactions-tab" data-bs-toggle="tab" data-bs-target="#nav-transactions" 
                                type="button" role="tab" aria-controls="nav-transactions" aria-selected="false">
                                Transactions
                            </button>
                        </div>
                    </nav>

                    <div class="tab-content" id="nav-tabContent">
                       <!-- Wallets Tab -->
<div class="tab-pane fade {{ !($request->tab ?? '') || $request->tab == 'wallets' ? 'show active' : '' }}" 
    id="nav-wallets" role="tabpanel" aria-labelledby="nav-wallets-tab" tabindex="0">
    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead class="thead-light">
                <tr>
                    <th>#</th>
                    <th>User</th>
                    <th>Type</th>
                    <th>Currency</th>
                    <th>Balance</th>
                    <th>Status</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($wallets ?? [] as $wallet)
                    <tr>
                        <td>{{ $wallet->id }}</td>
                        <td>{{ $wallet->user->name ?? '-' }}</td>
                        <td>
                            <span class="badge badge-info">{{ $wallet->type }}</span>
                        </td>
                        <td>{{ $wallet->currency }}</td>
                        <td>{{ number_format($wallet->balance, 2) }}</td>
                        <td>
                            @if($wallet->status == 'active')
                                <span class="badge badge-success">Active</span>
                            @else
                                <span class="badge badge-danger">Frozen</span>
                            @endif
                        </td>
                        <td>{{ $wallet->created_at ? $wallet->created_at->format('Y-m-d H:i') : '-' }}</td>
                        <td>
                            <a href="{{ url('admin/wallets/' . $wallet->id) }}" class="btn btn-sm btn-primary" title="View">
                                <i class="fa fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">No Data Found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @if(isset($wallets))
            {{ $wallets->appends(request()->query())->links() }}
        @endif
    </div>
</div>

                        <!-- Transactions Tab -->
                        <div class="tab-pane fade {{ ($request->tab ?? '') == 'transactions' ? 'show active' : '' }}" 
                            id="nav-transactions" role="tabpanel" aria-labelledby="nav-transactions-tab" tabindex="0">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Wallet</th>
                                            <th>User</th>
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
                                                <td>#{{ $transaction->my_wallet_id }}</td>
                                                <td>{{ $transaction->user->name ?? '-' }}</td>
                                                <td>
                                                    <span class="badge {{ $transaction->operation_type == 'credit' ? 'badge-success' : 'badge-danger' }}">
                                                        {{ $transaction->operation_type == 'credit' ? '+' : '-' }}
                                                        {{ number_format($transaction->amount, 2) }}
                                                    </span>
                                                </td>
                                                <td>{{ $transaction->operation_type }}</td>
                                                <td>{{ $transaction->category }}</td>
                                                <td>{{ number_format($transaction->balance_after, 2) }}</td>
                                                <td>{{ $transaction->description ?? '-' }}</td>
                                                <td>{{ $transaction->created_at ? $transaction->created_at->format('Y-m-d H:i') : '-' }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="9" class="text-center">No Transactions Found</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                                @if(isset($transactions))
                                    {{ $transactions->appends(request()->query())->links() }}
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- end wrapper  -->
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