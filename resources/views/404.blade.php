@extends('layouts.app')

@section('title', '404 Page')

@section('content')
<div class="text-center mt-5">
    <div class="error mx-auto" data-text="404">404</div>
    <p class="lead text-gray-800 mb-5">Page Not Found</p>
    <p class="text-gray-500 mb-0">It looks like you found a glitch in the matrix...</p>
    <a href="{{ route('dashboard') }}">&larr; Back to Dashboard</a>
</div>
@endsection
