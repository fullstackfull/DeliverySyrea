@extends('backend.partials.master')

@section('title')
    {{ __('hub.title') }} {{ __('levels.add') }}
@endsection

@section('maincontent')
<div class="container-fluid dashboard-content">

    <!-- breadcrumb -->
    <div class="row">
        <div class="col-12">
            <div class="page-header">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}">{{ __('levels.dashboard') }}</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('hubs.index') }}">{{ __('hub.title') }}</a></li>
                        <li class="breadcrumb-item active">{{ __('levels.create') }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <!-- form -->
    <div class="row">
        <div class="col-xl-6">
            <div class="card">
                <div class="card-body">

                    <h2>{{ __('hub.create_hub') }}</h2>

                    <form action="{{ route('hubs.store') }}" method="POST">
                        @csrf

                        <!-- name -->
                        <div class="form-group">
                            <label>{{ __('levels.name') }}</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <!-- phone -->
                        <div class="form-group">
                            <label>{{ __('levels.phone') }}</label>
                            <input type="text" name="phone" class="form-control" required>
                        </div>

                        <!-- address + map -->
                        <div class="form-group">
                            <label>{{ __('levels.address') }}</label>

                            <input type="hidden" name="lat" id="lat">
                            <input type="hidden" name="long" id="long">

                            <input type="text"
                                   name="address"
                                   id="address"
                                   class="form-control"
                                   placeholder="Select location"
                                   required>

                            <div id="map" style="height: 300px; margin-top: 10px;"></div>
                        </div>

                        <!-- status -->
                        <div class="form-group">
                            <label>{{ __('levels.status') }}</label>
                            <select name="status" class="form-control">
                                @foreach (trans('status') as $key => $status)
                                    <option value="{{ $key }}">{{ $status }}</option>
                                @endforeach
                            </select>
                        </div>

                        <button class="btn btn-primary">Save</button>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection


{{-- ================= STYLE ================= --}}
@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<style>
    #map {
        width: 100%;
        height: 300px;
        border-radius: 10px;
    }
</style>
@endpush


{{-- ================= SCRIPT ================= --}}
@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
let map;
let marker;

/**
 * INIT MAP
 */
function initMap() {

let defaultLat = 33.5138; // Damascus
let defaultLng = 36.2765;

    map = L.map('map').setView([defaultLat, defaultLng], 12);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    marker = L.marker([defaultLat, defaultLng], {
        draggable: true
    }).addTo(map);

    // drag marker
    marker.on('dragend', function () {
        let pos = marker.getLatLng();
        setLocation(pos.lat, pos.lng);
        reverseGeocode(pos.lat, pos.lng);
    });

    // click map
    map.on('click', function (e) {
        marker.setLatLng(e.latlng);
        setLocation(e.latlng.lat, e.latlng.lng);
        reverseGeocode(e.latlng.lat, e.latlng.lng);
    });

    setLocation(defaultLat, defaultLng);
}

/**
 * SET LAT LNG
 */
function setLocation(lat, lng) {
    document.getElementById('lat').value = lat;
    document.getElementById('long').value = lng;
}


function searchLocation(query) {
    fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${query}`)
        .then(res => res.json())
        .then(data => {
            if (!data.length) return;

            let place = data[0];

            let lat = place.lat;
            let lon = place.lon;

            map.setView([lat, lon], 15);
            marker.setLatLng([lat, lon]);

            setLocation(lat, lon);
            document.getElementById('address').value = place.display_name;
        });
}
/**
 * REVERSE GEOCODING (OpenStreetMap Nominatim)
 */
function reverseGeocode(lat, lng) {
    fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
        .then(res => res.json())
        .then(data => {
            if (data && data.display_name) {
                document.getElementById('address').value = data.display_name;
            }
        });
}

/**
 * LOAD
 */
document.addEventListener("DOMContentLoaded", function () {

    initMap();

    document.getElementById('address').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            searchLocation(this.value);
        }
    });

});

document.getElementById('address').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        searchLocation(this.value);
    }
});
</script>
@endpush