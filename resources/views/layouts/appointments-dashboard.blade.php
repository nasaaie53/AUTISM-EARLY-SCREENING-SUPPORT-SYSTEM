@extends('layouts.appointments')

@section('body')
    <div class="row g-4">
        <div class="col-lg-3">
            @include('appointments.partials.sidebar')
        </div>
        <div class="col-lg-9">
            @include('appointments.partials.flash')
            @yield('ap_content')
        </div>
    </div>
@endsection
