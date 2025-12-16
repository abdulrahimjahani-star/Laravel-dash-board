@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Animation Utilities</h1>

    <div class="row">

        <!-- Example 1 -->
        <div class="col-lg-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">Grow In Animation</h6>
                </div>
                <div class="card-body">
                    <div class="animated--grow-in">
                        This div uses the <code>.animated--grow-in</code> class to animate in.
                    </div>
                </div>
            </div>
        </div>

        <!-- Example 2 -->
        <div class="col-lg-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">Fade In Animation</h6>
                </div>
                <div class="card-body">
                    <div class="animated--fade-in">
                        This div uses the <code>.animated--fade-in</code> class to fade in.
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
