@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">Dashboard</h2>
    <p>Welcome!<strong>{{ auth()->user()->name }}</strong> Manage your museum exhibits and items here.</p>

    <div class="row mt-4">
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm text-center p-4">
                <h5 class="card-title">Exhibits</h5>
                <p class="card-text text-muted">View, add, or manage all exhibits in your museum.</p>
                <a href="{{ route('exhibits.index') }}"
                 class="btn btn-custom">Go to Exhibits</a>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm text-center p-4">
                <h5 class="card-title">Items</h5>
                <p class="card-text text-muted">View, add, or manage items associated with exhibits.</p>
                <a href="{{ route('items.index') }}"
                 class="btn btn-custom">Go to Items</a>
            </div>
        </div>
    </div>

    <div class="mt-5 text-center">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-custom">Logout</button>
        </form>
    </div>
</div>
@endsection
