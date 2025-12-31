@extends('layouts.app')

@section('content')
<h2 class="mb-4">{{ $exhibit->title }}</h2>
<p>{{ $exhibit->description }}</p>

<h4 class="mt-4">Items in this Exhibit:</h4>
<div class="row mt-3">
    @foreach($exhibit->items as $item)
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h5 class="card-title">{{ $item->title }}</h5>
                <p class="card-text text-muted">{{ Str::limit($item->description, 80) }}</p>
                <a href="{{ route('items.show', $item->id) }}" class="btn btn-custom">View Item</a>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection
