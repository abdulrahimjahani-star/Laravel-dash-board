@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Other Utilities</h1>

    <div class="row">

        <!-- Example: Small Text -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-body">
                    <p class="small text-gray-500">This is small gray text using the <code>small</code> class.</p>
                </div>
            </div>
        </div>

        <!-- Example: Text Transform -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-body">
                    <p class="text-uppercase">Uppercase Text</p>
                    <p class="text-lowercase">lowercase text</p>
                    <p class="text-capitalize">capitalize text</p>
                </div>
            </div>
        </div>

        <!-- Example: Font Weight -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-body">
                    <p class="font-weight-bold">Bold Text</p>
                    <p class="font-weight-light">Light Text</p>
                    <p class="font-weight-regular">Regular Text</p>
                </div>
            </div>
        </div>

        <!-- Example: Other Utilities -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-body">
                    <p class="text-center">Centered Text</p>
                    <p class="text-right">Right Aligned Text</p>
                    <p class="text-left">Left Aligned Text</p>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
