@extends('backend.partials.master')
@section('title')
    {{ __('parcel.title') }} {{ __('levels.add') }}
@endsection
@section('maincontent')

    <!-- DEBUG INFO -->
    <div class="alert alert-info">
        <strong>DEBUG INFO:</strong><br>
        companyDeliveryId = {{ $companyDeliveryId }}<br>
        Type: {{ gettype($companyDeliveryId) }}<br>
        Condition (== 0): {{ $companyDeliveryId == 0 ? 'TRUE' : 'FALSE' }}<br>
        Condition (== 1): {{ $companyDeliveryId == 1 ? 'TRUE' : 'FALSE' }}<br>
        Pickup Centers Count: {{ $pickupCenters->count() }}
    </div>

    <div class="container-fluid dashboard-content">
        <!-- pageheader -->
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="page-header">
                    <div class="page-breadcrumb">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}" class="breadcrumb-link">{{ __('parcel.dashboard') }}</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('merchant-panel.parcel.index') }}" class="breadcrumb-link">{{ __('parcel.title') }}</a></li>
                                <li class="breadcrumb-item"><a href="" class="breadcrumb-link active">{{ __('levels.create') }}</a></li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <h2 class="pageheader-title">{{ __('parcel.create_parcel') }}</h2>
                        <form action="{{ route('merchant-panel.parcel.store') }}" method="POST" enctype="multipart/form-data" id="basicform">
                            @csrf
                            <div class="row">
                                <!-- Shop -->
                                <div class="form-group col-12 col-md-6">
                                    <label for="shopID">{{ __('parcel.shop') }}</label>
                                    <select style="width: 100%" id="shopID" class="form-control" name="shop_id" data-url="{{ route('merchant-panel.parcel.merchant.shops') }}">
                                        <option value="">{{ __('menus.select') }} {{ __('parcel.shop') }}</option>
                                        @foreach ($shops as $shop)
                                            <option value="{{ $shop->id }}" {{ old('shop_id', $merchantShop->id) == $shop->id ? 'selected' : '' }}>{{ $shop->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('shop_id')<small class="text-danger mt-2">{{ $message }}</small>@enderror
                                    <input type="hidden" id="inside_city" value="{{ $merchant->cod_charges['inside_city'] }}" />
                                    <input type="hidden" id="sub_city" value="{{ $merchant->cod_charges['sub_city'] }}" />
                                    <input type="hidden" id="outside_city" value="{{ $merchant->cod_charges['outside_city'] }}" />
                                </div>

                                <!-- Pickup Phone -->
                                <div class="form-group col-12 col-md-6">
                                    <label for="pickup_phone">{{ __('parcel.pickup_phone') }}</label>
                                    <input id="pickup_phone" type="text" name="pickup_phone" data-parsley-trigger="change" placeholder="{{ __('parcel.pickup_phone') }}" autocomplete="off" class="form-control" value="{{ old('pickup_phone', $merchantShop->contact_no) }}" required="">
                                    @error('pickup_phone')<small class="text-danger mt-2">{{ $message }}</small>@enderror
                                </div>

                                <!-- Pickup Address -->
                                <div class="form-group col-12 col-md-6">
                                    <label for="pickup_address">{{ __('parcel.pickup_address') }}</label>
                                    <input id="pickup_address" type="text" name="pickup_address" data-parsley-trigger="change" placeholder="{{ __('parcel.pickup_address') }}" autocomplete="off" class="form-control" value="{{ old('pickup_address', $merchantShop->address) }}" required="">
                                    <input type="hidden" id="pickup_lat" name="pickup_lat" required="" value="{{ $merchantShop->merchant_lat }}">
                                    <input type="hidden" id="pickup_long" name="pickup_long" required="" value="{{ $merchantShop->merchant_long }}">
                                    @error('pickup_address')<small class="text-danger mt-2">{{ $message }}</small>@enderror
                                </div>

                                <!-- Delivery Company -->
                                <div class="form-group col-12 col-md-6">
                                    <label for="delivery_company">Delivery Company</label>
                                    <select style="width: 100%" id="delivery_company" class="form-control select2" name="delivery_company" data-url="{{ route('merchant-panel.parcel.deliveryCategory.deliveryWeight') }}" required="">
                                        <option value="">Select Delivery Company</option>
                                        @foreach ($deliverycompany as $category)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('delivery_company')<small class="text-danger mt-2">{{ $message }}</small>@enderror
                                </div>

                                <!-- Cash Collection -->
                                <div class="form-group col-12 col-md-6">
                                    <label for="cash_collection">{{ __('parcel.cash_collection') }} <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control cash-collection" id="cash_collection" value="{{ old('cash_collection') }}" name="cash_collection" placeholder="{{ __('parcel.Cash_amount_including_delivery_charge') }}" required="">
                                    @error('cash_collection')<small class="text-danger mt-2">{{ $message }}</small>@enderror
                                </div>

                                <!-- Selling Price -->
                                <div class="form-group col-12 col-md-6">
                                    <label for="selling_price">{{ __('parcel.selling_price') }}</label>
                                    <input type="text" class="form-control cash-collection" id="selling_price" value="{{ old('selling_price') }}" name="selling_price" placeholder="{{ __('parcel.Selling_price_of_parcel') }}">
                                    @error('selling_price')<small class="text-danger mt-2">{{ $message }}</small>@enderror
                                </div>

                                <!-- Invoice -->
                                <div class="form-group col-12 col-md-6">
                                    <label for="invoice_no">{{ __('parcel.invoice') }}</label>
                                    <input id="invoice_no" type="text" name="invoice_no" data-parsley-trigger="change" placeholder="{{ __('parcel.enter_invoice_number') }}" autocomplete="off" class="form-control" value="{{ old('invoice_no') }}">
                                    @error('invoice_no')<small class="text-danger mt-2">{{ $message }}</small>@enderror
                                </div>

                                <!-- Category -->
                                <div class="form-group col-12 col-md-6">
                                    <label for="category_id">{{ __('parcel.category') }} <span class="text-danger">*</span></label>
                                    <select style="width: 100%" id="category_id" class="form-control select2" name="category_id" data-url="{{ route('merchant-panel.parcel.deliveryCategory.deliveryWeight') }}" required="">
                                        <option value="">{{ __('menus.select') }} {{ __('parcel.category') }}</option>
                                        @foreach ($deliveryCharges as $deliverycharge)
                                            <option value="{{ $deliveryCategories[$deliverycharge]->id }}" {{ old('category_id') == $deliveryCategories[$deliverycharge]->id ? 'selected' : '' }}>{{ $deliveryCategories[$deliverycharge]->title }}</option>
                                        @endforeach
                                    </select>
                                    @error('category_id')<small class="text-danger mt-2">{{ $message }}</small>@enderror
                                </div>

                                <!-- Weight -->
                                <div class="form-group col-12 col-md-6" id="categoryWeight">
                                    <label for="weightID">{{ __('parcel.weight') }} <span class="text-danger">*</span></label>
                                    <select style="width: 100%" id="weightID" class="form-control select2" name="weight">
                                        <option value="">{{ __('menus.select') }} {{ __('parcel.weight') }}</option>
                                    </select>
                                    @error('weight')<small class="text-danger mt-2">{{ $message }}</small>@enderror
                                </div>

                                <!-- Delivery Type -->
                                <div class="form-group col-12 col-md-6">
                                    <label for="delivery_type_id">{{ __('parcel.delivery_type') }} <span class="text-danger">*</span></label>
                                    <select style="width: 100%" class="form-control select2" id="delivery_type_id" name="delivery_type_id" required="">
                                        <option value="">{{ __('menus.select') }} {{ __('parcel.delivery_type') }}</option>
                                        @foreach ($deliveryTypes as $key => $status)
                                            <option @if ($status->key == 'same_day') value="1" @elseif($status->key == 'next_day') value="2" @elseif($status->key == 'sub_city') value="3" @elseif($status->key == 'outside_City') value="4" @endif>{{ __('deliveryType.' . $status->key) }}</option>
                                        @endforeach
                                    </select>
                                    @error('delivery_type_id')<small class="text-danger mt-2">{{ $message }}</small>@enderror
                                </div>

                                <!-- Customer Name -->
                                <div class="form-group col-12 col-md-6">
                                    <label for="customer_name">{{ __('parcel.customer_name') }} <span class="text-danger">*</span></label>
                                    <input id="customer_name" type="text" name="customer_name" data-parsley-trigger="change" placeholder="{{ __('parcel.customer_name') }}" autocomplete="off" class="form-control" value="{{ old('customer_name') }}" required="">
                                    @error('customer_name')<small class="text-danger mt-2">{{ $message }}</small>@enderror
                                </div>

                                <!-- Customer Phone -->
                                <div class="form-group col-12 col-md-6">
                                    <label for="phone">{{ __('parcel.customer_phone') }} <span class="text-danger">*</span></label>
                                    <input id="phone" type="text" name="customer_phone" data-parsley-trigger="change" placeholder="{{ __('parcel.customer_phone') }}" autocomplete="off" class="form-control" value="{{ old('customer_phone') }}" required="">
                                    @error('customer_phone')<small class="text-danger mt-2">{{ $message }}</small>@enderror
                                </div>
                            </div>

                            <!-- ========== Customer Address Section ========== -->
                            <!-- Hidden fields -->
                            <input type="hidden" id="lat" name="lat" required="" value="">
                            <input type="hidden" id="long" name="long" required="" value="">
                            <input type="hidden" id="customer_address" name="customer_address" required="" value="">

                            <div class="row">
                                <div class="form-group col-12 col-md-6">
                                    <label>{{ __('parcel.customer_address') }} <span class="text-danger">*</span></label>

                                    @if($companyDeliveryId == 1)
                                        <!-- ========== PICKUP CENTERS VERSION ========== -->
                                        <div class="alert alert-warning">
                                            <i class="fa fa-list"></i> Select a pickup center from the list
                                        </div>
                                        <select id="pickup_center_select" class="form-control" style="width: 100%;">
                                            <option value="">-- Select Pickup Center --</option>
                                            @foreach($pickupCenters as $center)
                                                <option value="{{ $center->id }}" 
                                                    data-lat="{{ $center->lat }}" 
                                                    data-lng="{{ $center->long }}" 
                                                    data-address="{{ $center->address }}">
                                                    {{ $center->name }} - {{ $center->address }}
                                                </option>
                                            @endforeach
                                        </select>
                                    @else
                                        <!-- ========== MAP VERSION ========== -->
                                        <div class="alert alert-success">
                                            <i class="fa fa-map"></i> Click on the map or drag the marker
                                        </div>
                                        <div class="input-group mb-2">
                                            <input id="customer_address_input" type="text" class="form-control" placeholder="Search or enter location...">
                                            <div class="input-group-append">
                                                <button type="button" class="btn btn-outline-secondary" onclick="searchCustomerLocation(document.getElementById('customer_address_input').value)">
                                                    <i class="fa fa-search"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <div id="customerMap" style="height: 300px; width: 100%; border: 2px solid #ddd;"></div>
                                    @endif

                                    @error('customer_address')<small class="text-danger mt-2">{{ $message }}</small>@enderror
                                    @error('lat')<small class="text-danger mt-2">{{ $message }}</small>@enderror
                                    @error('long')<small class="text-danger mt-2">{{ $message }}</small>@enderror
                                </div>

                                <div class="form-group col-12 col-md-6">
                                    <label for="note">{{ __('parcel.note') }}</label>
                                    <textarea id="note" name="note" class="form-control" rows="10">{{ old('note') }}</textarea>
                                    @error('note')<small class="text-danger mt-2">{{ $message }}</small>@enderror
                                </div>
                            </div>
                            <!-- ========== END Customer Address Section ========== -->

                            <div class="row">
                                @if (SettingHelper('fragile_liquid_status') == \App\Enums\Status::ACTIVE)
                                    <div class="col-md-6 mt-2">
                                        <label class="form-label" for="fv-full-name">{{ __('parcel.liquid_check_label') }}</label>
                                        <div class="row pt-1">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <div class="preview-block">
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input" id="fragileLiquid" data-amount="{{ SettingHelper('fragile_liquid_charge') }}" name="fragileLiquid" onclick="processCheck(this);">
                                                            <label class="custom-control-label" for="fragileLiquid">{{ __('parcel.liquid_fragile') }}</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                <div class="form-group col-md-6" id="PackagingID">
                                    <label for="packaging_id">{{ __('parcel.packaging') }}</label>
                                    <select style="width: 100%" id="packaging_id" class="form-control" name="packaging_id">
                                        <option value="">{{ __('menus.select') }} {{ __('parcel.packaging') }}</option>
                                        @foreach ($packagings as $packaging)
                                            <option data-packagingamount="{{ $packaging->price }}" value="{{ $packaging->id }}" {{ old('packaging_id') == $packaging->id ? 'selected' : '' }}>{{ $packaging->name }} ( {{ number_format($packaging->price, 2) }} Tk)</option>
                                        @endforeach
                                    </select>
                                    @error('packaging_id')<small class="text-danger mt-2">{{ $message }}</small>@enderror
                                </div>
                                <input type="hidden" id="merchant_id" name="merchant_id" value="{{ $merchant->id }}" />
                                <input type="hidden" id="merchantVat" name="vat_tex" value="0" />
                                <input type="hidden" id="merchantCodCharge" name="cod_charge" value="0" />
                                <input type="hidden" id="chargeDetails" name="chargeDetails" value="" />
                            </div>

                            <div class="row">
                                <div class="from-group col-12">
                                    <label class="custom-control custom-checkbox">
                                        <input type="checkbox" name="parcel_bank" class="custom-control-input"><span class="custom-control-label">{{ __('levels.parcel_bank') }}</span>
                                    </label>
                                </div>
                            </div>

                            <div class="row mt-2">
                                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 d-flex justify-content-end">
                                    <button type="submit" class="btn btn-space btn-primary">{{ __('levels.save') }}</button>
                                    <a href="{{ route('parcel.index') }}" class="btn btn-space btn-secondary">{{ __('levels.cancel') }}</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h2 class="pageheader-title">{{ __('parcel.charge_details') }}</h2>
                        <ul class="list-group">
                            <li class="list-group-item profile-list-group-item">
                                <span class="float-left font-weight-bold">{{ __('levels.title') }}</span>
                                <span class="float-right">{{ __('levels.amount') }}</span>
                            </li>
                            <li class="list-group-item profile-list-group-item">
                                <span class="float-left font-weight-bold">{{ __('parcel.Cash_Collection') }}</span>
                                <span class="float-right" id="totalCashCollection">{{ __('0.00') }}</span>
                            </li>
                            <li class="list-group-item profile-list-group-item">
                                <span class="float-left font-weight-bold">{{ __('parcel.Delivery_Charge') }}</span>
                                <span class="float-right" id="deliveryChargeAmount">{{ __('0.00') }}</span>
                            </li>
                            <li class="list-group-item profile-list-group-item">
                                <span class="float-left font-weight-bold">{{ __('reports.COD_Charge') }}</span>
                                <span class="float-right" id="codChargeAmount">{{ __('0.00') }}</span>
                            </li>
                            <li class="list-group-item profile-list-group-item hideShowLiquidFragile">
                                <span class="float-left font-weight-bold">{{ __('parcel.Liquid/Fragile_Charge') }}</span>
                                <span class="float-right" id="liquidFragileAmount">{{ __('0.00') }}</span>
                            </li>
                            <li class="list-group-item profile-list-group-item" id="packagingShow">
                                <span class="float-left font-weight-bold">{{ __('reports.P.Charge') }}</span>
                                <span class="float-right" id="packagingAmount">{{ __('0.00') }}</span>
                            </li>
                            <li class="list-group-item profile-list-group-item">
                                <span class="float-left font-weight-bold">{{ __('parcel.Total_Charge') }}</span>
                                <span class="float-right" id="totalDeliveryChargeAmount">{{ __('0.00') }}</span>
                            </li>
                            <li class="list-group-item profile-list-group-item">
                                <span class="float-left font-weight-bold">{{ __('parcel.Vat') }}</span>
                                <span class="float-right" id="VatAmount">{{ __('0.00') }}</span>
                            </li>
                            <li class="list-group-item profile-list-group-item">
                                <span class="float-left font-weight-bold">{{ __('parcel.Net_Payable') }}</span>
                                <span class="float-right" id="netPayable">{{ __('0.00') }}</span>
                            </li>
                            <li class="list-group-item profile-list-group-item">
                                <span class="float-left font-weight-bold">{{ __('parcel.Current_payable') }}</span>
                                <span class="float-right" id="currentPayable">{{ __('0.00') }}</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection()

@push('styles')
    @if($companyDeliveryId == 0)
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
        <style>
            #customerMap { border-radius: 10px; z-index: 1; }
            .leaflet-container { font-family: inherit; }
        </style>
    @endif
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush

@push('scripts')
    @if($companyDeliveryId == 0)
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    @endif
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    
    <script>
        var deliverChargeUrl = '{{ route('merchant-panel.parcel.deliveryCharge.get') }}';
        var merchantData = @json($merchant);
    </script>
    
    <script src="{{ static_asset('backend/js/merchant_panel/parcel/create.js') }}"></script>

    @if($companyDeliveryId == 1)
        <!-- ========== Pickup Centers Script ========== -->
        <script>
        document.addEventListener("DOMContentLoaded", function () {
            console.log('=== PICKUP CENTERS MODE ===');
            const pickupSelect = document.getElementById('pickup_center_select');
            if (pickupSelect) {
                console.log('Pickup select found');
                pickupSelect.addEventListener('change', function() {
                    const selectedOption = this.options[this.selectedIndex];
                    if (selectedOption.value) {
                        const lat = selectedOption.getAttribute('data-lat');
                        const lng = selectedOption.getAttribute('data-lng');
                        const address = selectedOption.getAttribute('data-address');

                        document.getElementById('lat').value = lat;
                        document.getElementById('long').value = lng;
                        document.getElementById('customer_address').value = address;
                        
                        console.log('Selected:', { lat, lng, address });
                    }
                });
            } else {
                console.log('ERROR: Pickup select NOT found');
            }
        });
        </script>
    @else
        <!-- ========== Map Script ========== -->
        <script>
        let customerMap, customerMarker;

        function initCustomerMap() {
            let defaultLat = 33.5138, defaultLng = 36.2765;
            customerMap = L.map('customerMap').setView([defaultLat, defaultLng], 12);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap', maxZoom: 19 }).addTo(customerMap);
            customerMarker = L.marker([defaultLat, defaultLng], { draggable: true }).addTo(customerMap);

            customerMarker.on('dragend', function () {
                let pos = customerMarker.getLatLng();
                setCustomerLocation(pos.lat, pos.lng);
                reverseGeocodeCustomer(pos.lat, pos.lng);
            });

            customerMap.on('click', function (e) {
                customerMarker.setLatLng(e.latlng);
                setCustomerLocation(e.latlng.lat, e.latlng.lng);
                reverseGeocodeCustomer(e.latlng.lat, e.latlng.lng);
            });

            setCustomerLocation(defaultLat, defaultLng);
        }

        function setCustomerLocation(lat, lng) {
            document.getElementById('lat').value = lat;
            document.getElementById('long').value = lng;
        }

        function searchCustomerLocation(query) {
            if (!query || query.trim() === '') return;
            fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}`)
                .then(res => res.json())
                .then(data => {
                    if (!data || data.length === 0) return;
                    let place = data[0];
                    let lat = parseFloat(place.lat), lon = parseFloat(place.lon);
                    customerMap.setView([lat, lon], 16);
                    customerMarker.setLatLng([lat, lon]);
                    setCustomerLocation(lat, lon);
                    document.getElementById('customer_address_input').value = place.display_name;
                    document.getElementById('customer_address').value = place.display_name;
                });
        }

        function reverseGeocodeCustomer(lat, lng) {
            fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
                .then(res => res.json())
                .then(data => {
                    if (data && data.display_name) {
                        document.getElementById('customer_address_input').value = data.display_name;
                        document.getElementById('customer_address').value = data.display_name;
                    }
                });
        }

        document.addEventListener("DOMContentLoaded", function () {
            initCustomerMap();
            document.getElementById('customer_address_input').addEventListener('keypress', function(e) {
                if (e.key === 'Enter') { e.preventDefault(); searchCustomerLocation(this.value); }
            });
        });
        </script>
    @endif
@endpush