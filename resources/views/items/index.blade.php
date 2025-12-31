@extends('layouts.app')

@section('content')
<h2>Items</h2>

<a href="{{ route('items.create') }}" class="btn btn-custom mb-3">Add Item</a>

<form method="GET" action="{{ route('items.index') }}" class="row mb-4">
    <div class="col-md-4">
        <input
            type="text"
            name="search"
            class="form-control"
            placeholder="Search by title or creator"
            value="{{ request('search') }}"
        >
    </div>

    <div class="col-md-4">
        <select name="exhibit_id" class="form-control">
            <option value="">All Exhibits</option>
            @foreach($exhibits as $exhibit)
                <option value="{{ $exhibit->id }}"
                    {{ request('exhibit_id') == $exhibit->id ? 'selected' : '' }}>
                    {{ $exhibit->title }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-2">
        <button class="btn btn-custom w-100">Search</button>
    </div>

    <div class="col-md-2">
        <a href="{{ route('items.index') }}" class="btn btn-secondary w-100">
            Reset
        </a>
    </div>
</form>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table">
    <thead>
        <tr>
            <th>Title</th>
            <th>Creator</th>
            <th>Description</th>
            <th>Exhibits</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($items as $item)
        <tr>
            <td>{{ $item->title }}</td>
            <td>{{ optional($item->creator)->name ?? 'Unknown' }}</td> 
            <td>{{ $item->description }}</td>
            <td>{{ $item->exhibit->title ?? 'None' }}</td>

         
            <td>
                <a href="{{ route('items.show', $item) }}">View</a> |
                <a href="{{ route('items.edit', $item) }}">Edit</a> |
                
                <form action="{{ route('items.destroy', $item) }}" method="POST" style="display:inline" onsubmit="return confirm('Are you sure you want to delete this item?');">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-link text-danger">Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="text-center">No items found.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
