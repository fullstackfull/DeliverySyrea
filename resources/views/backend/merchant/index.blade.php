@extends('backend.partials.master')
@section('title')
    {{ __('merchant.title') }}  {{ __('levels.list') }}
@endsection
@section('maincontent')
<div class="container-fluid  dashboard-content">
    <div class="row">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
            <div class="page-header">
                <div class="page-breadcrumb">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{route('dashboard.index')}}" class="breadcrumb-link">{{ __('levels.dashboard') }}</a></li>
                            <li class="breadcrumb-item"><a href="#" class="breadcrumb-link">{{ __('merchantmanage.title') }}</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('merchant.index') }}" class="breadcrumb-link">{{ __('merchant.title') }}</a></li>
                            <li class="breadcrumb-item"><a href="" class="breadcrumb-link active">{{ __('levels.list') }}</a></li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
            <div class="card">
                <div class="row pl-4 pr-4 pt-4">
                    <div class="col-10">
                        <div class="d-flex parcelsearchFlex">
                            <p class="h3">{{ __('merchant.title') }}</p>
                            <input id="Psearch" class="form-control parcelSearch d-lg-block" type="text" placeholder="Search..">
                        </div>
                    </div>
                    @if( hasPermission('merchant_create') == true || (auth()->check() && auth()->user()->user_type == 6) )
                    <div class="col-2">
                        <a href="{{route('merchant.create')}}" class="btn btn-primary btn-sm float-right" data-toggle="tooltip" data-placement="top" title="{{ __('levels.add') }}"><i class="fa fa-plus"></i></a>
                    </div>
                    @endif
                    <div class="col-12 d-lg-none mt-2">
                        <input id="Psearch" class="form-control " type="text" placeholder="Search..">
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="table" class="table   " style="width:100%">
                            <thead>
                                <tr>
                                    <th>{{ __('levels.id') }}</th>
                                    <th>{{ __('levels.unique_id') }}</th>  
                                    <th>{{ __('levels.details') }}</th>
                                    <th>{{ __('levels.hub') }}</th>
                                    <th>{{ __('levels.business_name') }}</th> 
                                    <th>{{ __('levels.phone') }}</th>
                                    <th>{{ __('levels.status') }}</th>
                                    <th>{{ __('levels.wallet_activation') }}</th>
                                    <th>{{ __('levels.current_balance') }}</th>
                                    <th style="background-color: #ff9800; color: white;">اشتراك بباقة</th>
                                    @if(
                                        hasPermission('merchant_view') == true ||
                                        hasPermission('merchant_update') == true ||
                                        hasPermission('merchant_delete') == true ||
                                        (auth()->check() && auth()->user()->user_type == 6)
                                     )
                                        <th>{{ __('levels.actions') }}</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @php $i=1; @endphp
                                @foreach($merchants as $merchant)
                                <tr>
                                    <td>{{$i++}}</td>
                                    <td>{{@$merchant->user->unique_id}}</td>
                                    <td>
                                        <div class="row">
                                            <div class="pr-3">
                                                <img src="{{$merchant->user->image}}" alt="user" class="rounded" width="40" height="40">
                                            </div>
                                            <div>
                                                <strong>{{$merchant->user->name}}</strong>
                                                <p>{{$merchant->user->email}}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{@$merchant->user->hub->name}}</td>
                                    <td>{{@$merchant->business_name}}</td>
                                    <td>{{@$merchant->user->mobile}}</td>
                                    <td>
                                        {!! $merchant->user->my_status !!}
                                    </td>
                                    <td>
                                        {!! $merchant->WalletStatus !!} 
                                    </td>
<td>
    @if( auth()->check() && auth()->user()->user_type == 6 )
        @php
            $wallet = \App\Models\MyWallet::where('user_id', $merchant->user_id)
                        ->where('type', 'recharge')
                        ->first();
        @endphp
        <small class="text-success font-weight-bold">
            <i class="fa fa-wallet"></i> 
            {{ settings()->currency }}{{ $wallet->balance ?? '0.00' }}
        </small>
    @else
        {{settings()->currency}}{{$merchant->current_balance}}
    @endif
</td> 
{{-- ✅ عمود زر الاشتراك بباقة --}}
<td style="text-align: center; vertical-align: middle;">
    <button type="button" 
            class="btn btn-warning plan-subscribe-btn" 
            data-merchant-id="{{ $merchant->user_id }}"
            data-merchant-name="{{ $merchant->user->name }}"
            data-toggle="modal" 
            data-target="#planSubscribeModal"
            style="background-color: #ff9800; color: white; font-weight: bold;">
        <i class="fa fa-star"></i> اشتراك بباقة
    </button>
</td>                                   @if(
                                        hasPermission('merchant_view') == true ||
                                        hasPermission('merchant_update') == true ||
                                        hasPermission('merchant_delete') == true ||
                                        (auth()->check() && auth()->user()->user_type == 6)
                                        )
                                        <td>
                                            <div class="row">
                                                <button tabindex="-1" data-toggle="dropdown" type="button" class="btn btn-primary dropdown-toggle dropdown-toggle-split"><span class="sr-only">Toggle Dropdown</span></button>
                                                <div class="dropdown-menu">
                                                    <a href="{{route('merchant.invoice.generate',$merchant->id)}}" class="dropdown-item"><i class="fa fa-file" aria-hidden="true"></i> Invoice Generate</a>
                                                    
                                                    @if( hasPermission('merchant_view') == true || (auth()->check() && auth()->user()->user_type == 6) )
                                                        <a href="{{route('merchant.view',$merchant->id)}}" class="dropdown-item"><i class="fa fa-eye" aria-hidden="true"></i> {{ __('levels.view') }}</a>
                                                    @endif
                                                 
                                                    @if( hasPermission('merchant_update') == true || (auth()->check() && auth()->user()->user_type == 6) )
                                                        <a href="{{route('merchant.edit',$merchant->id)}}" class="dropdown-item"><i class="fas fa-edit" aria-hidden="true"></i> {{ __('levels.edit') }}</a>
                                                    @endif

                                                    @if( hasPermission('merchant_delete') == true || (auth()->check() && auth()->user()->user_type == 6) )
                                                        <form id="delete" value="Test" action="{{route('merchant.delete',$merchant->id)}}" method="POST" data-title="{{ __('delete.merchant') }}">
                                                            @method('DELETE')
                                                            @csrf
                                                            <input type="hidden" name="" value="Merchant" id="deleteTitle">
                                                            <button type="submit" class="dropdown-item"><i class="fa fa-trash" aria-hidden="true"></i> {{ __('levels.delete') }}</button>
                                                        </form>
                                                    @endif

                                                    {{-- زر شحن المحفظة يظهر فقط لـ user_type == 6 --}}
                                                    @if( auth()->check() && auth()->user()->user_type == 6 )
                                                        <a href="#"
                                                           class="dropdown-item wallet-charge-btn"
                                                           data-merchant-id="{{ $merchant->id }}"
                                                           data-merchant-name="{{ $merchant->user->name }}"
                                                           data-toggle="modal"
                                                           data-target="#walletChargeModal">
                                                            <i class="fa fa-wallet" aria-hidden="true"></i> شحن المحفظة
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                    @endif
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="px-3 d-flex flex-row-reverse align-items-center">
                        <span>{{ $merchants->links() }}</span>
                        <p class="p-2 small">
                            {!! __('Showing') !!}
                            <span class="font-medium">{{ $merchants->firstItem() }}</span>
                            {!! __('to') !!}
                            <span class="font-medium">{{ $merchants->lastItem() }}</span>
                            {!! __('of') !!}
                            <span class="font-medium">{{ $merchants->total() }}</span>
                            {!! __('results') !!}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ============================================================ --}}
{{-- Modal شحن المحفظة — يظهر فقط لـ user_type == 6            --}}
{{-- ============================================================ --}}
@if( auth()->check() && (auth()->user()->user_type == 6 || auth()->user()->user_type == 1) )<div class="modal fade" id="walletChargeModal" tabindex="-1" role="dialog" aria-labelledby="walletChargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="walletChargeModalLabel">
                    <i class="fa fa-wallet mr-2"></i> شحن المحفظة
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

          <form id="walletChargeForm" action="" method="POST">

                @csrf
                <input type="hidden" name="merchant_id" id="walletMerchantId">

                <div class="modal-body">

                    {{-- اسم الميرشنت (للعرض فقط) --}}
                    <div class="form-group">
                        <label class="font-weight-bold">الماتجر / التاجر</label>
                        <p id="walletMerchantName" class="form-control-plaintext text-primary font-weight-bold"></p>
                    </div>

                    {{-- المبلغ --}}
                    <div class="form-group">
                        <label for="walletAmount" class="font-weight-bold">
                            المبلغ <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">{{ settings()->currency }}</span>
                            </div>
                            <input
                                type="number"
                                name="amount"
                                id="walletAmount"
                                class="form-control"
                                placeholder="0.00"
                                min="0.01"
                                step="0.01"
                                required>
                        </div>
                        <small class="form-text text-muted">أدخل المبلغ المراد إضافته إلى المحفظة.</small>
                    </div>

                    {{-- نوع العملية --}}
                    <div class="form-group">
                        <label for="walletTransactionType" class="font-weight-bold">نوع العملية</label>
                        <select name="transaction_type" id="walletTransactionType" class="form-control">
                            <option value="credit">إضافة رصيد (Credit)</option>
                            <option value="debit">خصم رصيد (Debit)</option>
                        </select>
                    </div>

                    {{-- ملاحظة --}}
                    <div class="form-group">
                        <label for="walletNote" class="font-weight-bold">ملاحظة</label>
                        <textarea
                            name="note"
                            id="walletNote"
                            class="form-control"
                            rows="3"
                            placeholder="سبب الشحن أو أي تفاصيل إضافية..."></textarea>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fa fa-times mr-1"></i> إلغاء
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="fa fa-check mr-1"></i> تأكيد الشحن
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
@endif
{{-- ============================================================ --}}
{{-- ============================================================ --}}
{{-- Modal الاشتراك بباقة                                        --}}
{{-- ============================================================ --}}
<div class="modal fade" id="planSubscribeModal" tabindex="-1" role="dialog" aria-labelledby="planSubscribeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="planSubscribeModalLabel">
                    <i class="fa fa-star mr-2"></i> اشتراك التاجر بباقة
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form id="planSubscribeForm" action="" method="POST">
                @csrf
                <input type="hidden" name="merchant_id" id="planMerchantId">

                <div class="modal-body">

                    <div class="form-group">
                        <label class="font-weight-bold">التاجر</label>
                        <p id="planMerchantName" class="form-control-plaintext text-primary font-weight-bold"></p>
                    </div>

                    <div class="form-group">
                        <label for="planId" class="font-weight-bold">
                            اختر الباقة <span class="text-danger">*</span>
                        </label>
                        <select name="plan_id" id="planId" class="form-control" required>
                            <option value="">-- اختر باقة --</option>
                            @foreach(\App\Models\MerchantPlan::where('status', 1)->get() as $plan)
                                <option value="{{ $plan->id }}" data-days="{{ $plan->days_count }}" data-price="{{ $plan->price }}">
                                    {{ $plan->name }} - {{ settings()->currency }}{{ $plan->price }} ({{ $plan->days_count }} يوم)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="startDate" class="font-weight-bold">تاريخ البداية</label>
                        <input type="date" name="start_date" id="startDate" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="form-group">
                        <label for="expiredDate" class="font-weight-bold">تاريخ الانتهاء</label>
                        <input type="date" name="expired_date" id="expiredDate" class="form-control" readonly>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-success">تأكيد الاشتراك</button>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection()

@push('scripts')
<script src="{{ static_asset('backend/js/parcel/parcel-search.js') }}"></script>

{{-- ✅ JavaScript لشحن المحفظة - فقط للسوبر أدمن --}}
@if( auth()->check() && auth()->user()->user_type == 6 )
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.wallet-charge-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var merchantId   = this.getAttribute('data-merchant-id');
                var merchantName = this.getAttribute('data-merchant-name');

                document.getElementById('walletMerchantId').value = merchantId;
                document.getElementById('walletMerchantName').textContent = merchantName;
                document.getElementById('walletChargeForm').action = '/merchant/charge/' + merchantId;
                document.getElementById('walletAmount').value           = '';
                document.getElementById('walletTransactionType').value  = 'credit';
                document.getElementById('walletNote').value             = '';
            });
        });
    });
</script>
@endif

{{-- ✅ JavaScript لزر الاشتراك بباقة - يعمل للجميع (سوبر أدمن + أدمن) --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // عند النقر على زر "اشتراك بباقة"
        document.querySelectorAll('.plan-subscribe-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var merchantId = this.getAttribute('data-merchant-id');
                var merchantName = this.getAttribute('data-merchant-name');

                document.getElementById('planMerchantId').value = merchantId;
                document.getElementById('planMerchantName').textContent = merchantName;
                document.getElementById('planSubscribeForm').action = '/super-admin/merchant-plan/subscribe/' + merchantId;
                
                document.getElementById('planId').value = '';
                document.getElementById('startDate').value = new Date().toISOString().split('T')[0];
                document.getElementById('expiredDate').value = '';
            });
        });

        // عند تغيير الباقة، احسب تاريخ الانتهاء تلقائياً
        document.getElementById('planId').addEventListener('change', function () {
            var selectedOption = this.options[this.selectedIndex];
            var days = selectedOption.getAttribute('data-days');
            var startDate = document.getElementById('startDate').value;
            
            if (days && startDate) {
                var start = new Date(startDate);
                start.setDate(start.getDate() + parseInt(days));
                document.getElementById('expiredDate').value = start.toISOString().split('T')[0];
            }
        });

        // عند تغيير تاريخ البداية، أعد حساب تاريخ الانتهاء
        document.getElementById('startDate').addEventListener('change', function () {
            var planSelect = document.getElementById('planId');
            var selectedOption = planSelect.options[planSelect.selectedIndex];
            var days = selectedOption.getAttribute('data-days');
            
            if (days && this.value) {
                var start = new Date(this.value);
                start.setDate(start.getDate() + parseInt(days));
                document.getElementById('expiredDate').value = start.toISOString().split('T')[0];
            }
        });
    });
</script>
@endpush