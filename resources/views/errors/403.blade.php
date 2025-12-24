@extends('layouts/blankLayout')

@section('title', '403 - Unauthorized')

@section('page-style')
    <!-- Page -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/pages/page-misc.css') }}" />
@endsection

@section('content')
    <!-- Error -->
    <div class="container-xxl container-p-y">
        <div class="misc-wrapper">
            <h1 class="mb-2 mx-2" style="font-size: 6rem; line-height: 6rem;">403</h1>
            <h4 class="mb-2">Unauthorized Access ⚠️</h4>
            <p class="mb-4 mx-2">You don't have permission to access this page or perform this action.</p>
            <div class="d-flex justify-content-center mt-5">
                <img src="{{ asset('assets/img/illustrations/page-misc-error.png') }}" alt="page-misc-error" width="225"
                    class="img-fluid" />
            </div>
            <div class="mt-4">
                <a href="{{ route('dashboard') }}" class="btn btn-primary waves-effect waves-light">
                    <i class="ti ti-arrow-left me-1"></i>
                    Back to Dashboard
                </a>
            </div>
            @if (isset($exception) && $exception->getMessage())
                <div class="mt-4">
                    <div class="alert alert-warning" role="alert">
                        <h5 class="alert-heading mb-2">
                            <i class="ti ti-alert-triangle me-2"></i>
                            Error Details
                        </h5>
                        <p class="mb-0">{{ $exception->getMessage() }}</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
    <!-- /Error -->
@endsection
