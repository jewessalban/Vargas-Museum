@extends('layouts.app')

@section('content')
<div class="hero mb-5">
    <div class="hero-content container">
        <h1>Welcome to the Museum</h1>
        <p>Experience art, culture, and history in a timeless setting</p>
        @auth
            <a href="{{ route('dashboard') }}" class="btn btn-custom mt-3">Go to Dashboard</a>
        @else
            <a href="{{ route('login') }}" class="btn btn-custom mt-3">Login to Explore</a>
        @endauth
    </div>
</div>

@endsection

