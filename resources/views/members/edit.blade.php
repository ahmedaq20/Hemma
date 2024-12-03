@extends('layouts.dashboard.old')

@section('template_title')
    تعديل بيانات عضو لجنة
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="">
            <div class="col-md-12">

                <div class="card card-default">
                    <div class="card-header" style="background-color: #ff646d;">
                        <span class="card-title">  تعديل بيانات عضو لجنة</span>
                    </div>
                    <div class="card-body bg-white">
                        <form method="POST" action="{{ route('members.update', $member) }}" role="form"
                              enctype="multipart/form-data">
                            {{ method_field('PATCH') }}
                            @csrf

                            @include('members.form')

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
        var existingCoordinates = {!! old('map_paths', $area->map_paths ?? []) ?: '[]' !!};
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
