@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Color Utilities</h1>

    <div class="row">

        <!-- Example 1: Primary Background -->
        <div class="col-lg-6 mb-4">
            <div class="card bg-primary text-white shadow">
                <div class="card-body">
                    Primary Background
                </div>
            </div>
        </div>

        <!-- Example 2: Success Background -->
        <div class="col-lg-6 mb-4">
            <div class="card bg-success text-white shadow">
                <div class="card-body">
                    Success Background
                </div>
            </div>
        </div>

        <!-- Example 3: Warning Background -->
        <div class="col-lg-6 mb-4">
            <div class="card bg-warning text-white shadow">
                <div class="card-body">
                    Warning Background
                </div>
            </div>
        </div>

        <!-- Example 4: Info Background -->
        <div class="col-lg-6 mb-4">
            <div class="card bg-info text-white shadow">
                <div class="card-body">
                    Info Background
                </div>
            </div>
        </div>

        <!-- Example 5: Light Background -->
        <div class="col-lg-6 mb-4">
            <div class="card bg-light shadow">
                <div class="card-body">
                    Light Background
                </div>
            </div>
        </div>

        <!-- Example 6: Dark Background -->
        <div class="col-lg-6 mb-4">
            <div class="card bg-dark text-white shadow">
                <div class="card-body">
                    Dark Background
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
