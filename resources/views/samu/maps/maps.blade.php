@extends('layouts.fullscreen')

@section('content')

    @section('custom_js_head')
        <style>
            #map {
                width: 100%;
                height: 94vh;
            }

            .ambulance-border {
                filter:
                    drop-shadow(0.2px 0 0 #000) drop-shadow(-0.2px 0 0 #000) drop-shadow(0 0.2px 0 #000) drop-shadow(0 -0.2px 0 #000);
            }
        </style>
    @endsection

    <h4><i class="fas fa-ambulance"></i> SAMU </h4>

    <div id="map"></div>

@endsection

@section('custom_js')
    <script src="{{ mix('js/app.js') }}"></script>
    <script src="{{ asset('/js/samu/call-maps.js') }}"></script>
@endsection