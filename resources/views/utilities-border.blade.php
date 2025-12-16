@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Border Utilities</h1>

    <div class="row">

        <!-- Example 1: Border Left -->
        <div class="col-lg-6">
            <div class="card mb-4 border-left-primary">
                <div class="card-body">
                    This card uses the <code>.border-left-primary</code> class for a left border.
                </div>
            </div>
        </div>

        <!-- Example 2: Border Bottom -->
        <div class="col-lg-6">
            <div class="card mb-4 border-bottom-success">
                <div class="card-body">
                    This card uses the <code>.border-bottom-success</code> class for a bottom border.
                </div>
            </div>
        </div>

        <!-- Example 3: Border Warning -->
        <div class="col-lg-6">
            <div class="card mb-4 border-left-warning">
                <div class="card-body">
                    This card uses the <code>.border-left-warning</code> class for a left border.
                </div>
            </div>
        </div>

        <!-- Example 4: Border Info -->
        <div class="col-lg-6">
            <div class="card mb-4 border-bottom-info">
                <div class="card-body">
                    This card uses the <code>.border-bottom-info</code> class for a bottom border.
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
