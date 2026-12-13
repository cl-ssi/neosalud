@extends('layouts.app')

@section('custom_js_head')
    <style>
        #map {
            width: 100%;
            height: 400px;
        }
    </style>
@endsection

@section('content')

    @include('samu.nav')

    <h3 class="mb-3"><i class="fas fa-headset"></i> Nueva llamada
        <small class="float-right"><i class="far fa-calendar-alt"></i> Fecha de registro: {{ date('Y-m-d') }}</small>
    </h3>

    <!-- Create-->
    <form method="POST" action="{{ route('samu.call.store') }}" onkeydown="return event.key != 'Enter';">
        @csrf
        @method('POST')

        @include('samu.call.partials.message-for-script')

        @include('samu.call.form', ['call' => null])

    </form>

@endsection

@section('custom_js')
    <script>
        const API_KEY = '{{ env("API_KEY_HERE") }}';
    </script>
    <script src="{{ mix('js/app.js') }}"></script>
    <script src="{{ asset('/js/samu/call-form.js') }}"></script>
    <script src="{{ asset('/js/samu/call-search-location.js') }}"></script>
@endsection