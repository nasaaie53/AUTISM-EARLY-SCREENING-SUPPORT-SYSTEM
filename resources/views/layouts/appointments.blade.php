{{--
    Appointment module page frame.
    It sits INSIDE the team's layouts/app.blade.php, so the portal header, module nav and footer stay the same.
    Bootstrap + module CSS are scoped to ".ap-scope", so they cannot restyle the other modules' pages.
--}}
@extends('layouts.app')

@push('styles')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/ap-bootstrap.css') }}" rel="stylesheet">
    <link href="{{ asset('css/appointments.css') }}" rel="stylesheet">
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endpush

@section('content')
    <div class="ap-scope">
        @hasSection('heading')
            <section class="tn-banner">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('appointments.home') }}">Appointment Scheduling</a></li>
                        @yield('breadcrumb')
                    </ol>
                </nav>
                <h2>@yield('heading')</h2>
            </section>
        @endif

        @yield('body')
    </div>
@endsection
