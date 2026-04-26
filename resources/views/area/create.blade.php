@extends('layouts.dashboard.old')

@section('template_title')
    إنشاء منطقة
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">

                <div class="card card-default">
                    <div class="card-header" style="background-color: #ff646d;">
                        <span class="card-title">إنشاء منطقة</span>
                    </div>
                    <div class="card-body bg-white">
                        <form method="POST" action="{{ route('areas.store') }}" role="form"
                              enctype="multipart/form-data">
                            @csrf

                            @include('area.form')

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('script')
    // Initialize the map
    var map = L.map('mapforpath').setView([31.3536, 34.2997], 13);

    // Set up the OpenStreetMap layer
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    // Initialize the FeatureGroup to store editable layers
    var drawnItems = new L.FeatureGroup();
    map.addLayer(drawnItems);

    // Initialize the draw control and pass it the FeatureGroup of editable layers
    var drawControl = new L.Control.Draw({
    edit: {
    featureGroup: drawnItems
    }
    });
    map.addControl(drawControl);

    // Handle the creation of new layers
    map.on(L.Draw.Event.CREATED, function (event) {
    var layer = event.layer;
    drawnItems.addLayer(layer);
    updateCoordinates();
    });

    // Handle the deletion of layers
    map.on(L.Draw.Event.DELETED, function (event) {
    updateCoordinates();
    });

    // Update the coordinates textarea
    function updateCoordinates() {
    var coordinates = [];
    drawnItems.eachLayer(function (layer) {
    if (layer instanceof L.Polyline) {
    var latlngs = layer.getLatLngs();
    latlngs.forEach(function(latlng) {
    coordinates.push({ lat: latlng.lat, lng: latlng.lng });
    });
    }
    });
    document.getElementById('map_paths').value = JSON.stringify(coordinates);
    }

    // Initialize the map with existing coordinates if available
    @if(old('map_paths') || isset($area))
        var existingCoordinates = {!! old('map_paths') ? old('map_paths') : (isset($area) ? json_encode($area->map_paths) : '[]') !!};
        if (existingCoordinates.length > 0) {
        var latlngs = existingCoordinates.map(function(coord) {
        return L.latLng(coord.lat, coord.lng);
        });
        var polyline = L.polyline(latlngs, {color: 'blue'}).addTo(map);
        drawnItems.addLayer(polyline);
        map.fitBounds(polyline.getBounds());
        }
    @endif
@endsection




{{--    <!DOCTYPE html>--}}
{{--<html>--}}
{{--<head>--}}
{{--    <title>Create Area</title>--}}
{{--    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />--}}
{{--    <style>--}}
{{--        #map {--}}
{{--            height: 500px;--}}
{{--            width: 100%;--}}
{{--        }--}}
{{--    </style>--}}
{{--</head>--}}
{{--<body>--}}
{{--<h1>Create Area</h1>--}}
{{--@if (session('success'))--}}
{{--    <div>{{ session('success') }}</div>--}}
{{--@endif--}}
{{--<form method="POST" action="{{ route('areas.store') }}">--}}
{{--    @csrf--}}
{{--    <div>--}}
{{--        <label for="name">Name:</label>--}}
{{--        <input type="text" id="name" name="name" required>--}}
{{--    </div>--}}
{{--    <div>--}}
{{--        <label for="path_coordinates">Path Coordinates:</label>--}}
{{--        <textarea id="path_coordinates" name="path_coordinates" readonly required></textarea>--}}
{{--    </div>--}}
{{--    <div id="map"></div>--}}
{{--    <button type="submit">Save</button>--}}
{{--</form>--}}

{{--<script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>--}}
{{--<script src="https://unpkg.com/leaflet-draw@1.0.4/dist/leaflet.draw.js"></script>--}}
{{--<link rel="stylesheet" href="https://unpkg.com/leaflet-draw@1.0.4/dist/leaflet.draw.css" />--}}


{{--<script>--}}
{{--    // Initialize the map--}}
{{--    var map = L.map('map').setView([31.3536, 34.2997], 13);--}}

{{--    // Set up the OpenStreetMap layer--}}
{{--    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {--}}
{{--        attribution: '&copy; OpenStreetMap contributors'--}}
{{--    }).addTo(map);--}}

{{--    // Initialize the FeatureGroup to store editable layers--}}
{{--    var drawnItems = new L.FeatureGroup();--}}
{{--    map.addLayer(drawnItems);--}}

{{--    // Initialize the draw control and pass it the FeatureGroup of editable layers--}}
{{--    var drawControl = new L.Control.Draw({--}}
{{--        edit: {--}}
{{--            featureGroup: drawnItems--}}
{{--        }--}}
{{--    });--}}
{{--    map.addControl(drawControl);--}}

{{--    // Handle the creation of new layers--}}
{{--    map.on(L.Draw.Event.CREATED, function (event) {--}}
{{--        var layer = event.layer;--}}
{{--        drawnItems.addLayer(layer);--}}
{{--        updateCoordinates();--}}
{{--    });--}}

{{--    // Handle the deletion of layers--}}
{{--    map.on(L.Draw.Event.DELETED, function (event) {--}}
{{--        updateCoordinates();--}}
{{--    });--}}

{{--    // Update the coordinates textarea--}}
{{--    function updateCoordinates() {--}}
{{--        var coordinates = [];--}}
{{--        drawnItems.eachLayer(function (layer) {--}}
{{--            if (layer instanceof L.Polyline) {--}}
{{--                var latlngs = layer.getLatLngs();--}}
{{--                latlngs.forEach(function(latlng) {--}}
{{--                    coordinates.push({ lat: latlng.lat, lng: latlng.lng });--}}
{{--                });--}}
{{--            }--}}
{{--        });--}}
{{--        document.getElementById('path_coordinates').value = JSON.stringify(coordinates);--}}
{{--    }--}}
{{--</script>--}}
{{--</body>--}}
{{--</html>--}}

