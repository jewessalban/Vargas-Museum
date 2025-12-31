@extends('layouts.app')

@section('content')
<h2 class="mb-4">Edit Item</h2>

<form method="POST" action="{{ route('items.update', $item) }}">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Title</label>
        <input class="form-control" name="title" value="{{ old('title', $item->title) }}" required>
        @error('title')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label>Creator</label>
        <input type="text" name="creator_name" class="form-control"
        value="{{ old('creator_name', $item->creator->name ?? '') }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea class="form-control" name="description">{{ old('description', $item->description) }}</textarea>
        @error('description')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label>Exhibit</label>
        <select name="exhibit_id" class="form-control" required>
        @foreach($exhibits as $exhibit)
            <option value="{{ $exhibit->id }}"
                {{ $item->exhibit_id == $exhibit->id ? 'selected' : '' }}>
                {{ $exhibit->title }}
            </option>
        @endforeach
    </select>
    </div>


    <button class="btn btn-custom">Update</button>
    <a href="{{ route('items.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
