@extends('layouts.fullscreen')

@section('content')

    @section('custom_css')
        <style>
            .ambulance-border {
                border: 2px solid #dc2626;
                border-radius: 50%;
                /* Remove this line if you want a square/rectangular box */
                background-color: #ffffff;
                box-sizing: border-box;
                /* Keeps the border inside your defined iconSize */
            }
        </style>
    @endsection

    @section('custom_js_head')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css"
            integrity="sha512-xodZBNTC5n17Xt2atTPuE1HxjVMSvLVW9ocqUKLsCC5CXdbqCmblAshOMAS6/keqq/sMZMZ19scR4PsZChSR7A=="
            crossorigin="" />
        <style>
            #map {
                width: 100%;
                height: 94vh;
            }
        </style>
    @endsection

    <h4><i class="fas fa-ambulance"></i> SAMU </h4>

    <div id="map"></div>

@endsection

@section('custom_js')
    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"
        integrity="sha512-XQoYMqMTK8LvdxXYG3nZ448hOEQiglfqkJs1NOQV44cWnUrBc8PkAOcXy20w0vlaXaVUearIOBhiXZ5V3ynxwA=="
        crossorigin=""></script>
    <script src="https://unpkg.com/axios/dist/axios.min.js"></script>
    <script src="{{ asset('/js/samu/call-maps.js') }}"></script>
@endsection