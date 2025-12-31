@extends('layouts.app')

@section('content')
<h2>Edit Exhibit</h2>

<form method="POST" action="{{ route('exhibits.update', $exhibit) }}">
    @csrf 
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Title</label>
        <input class="form-control" name="title" value="{{ old('title', $exhibit->title) }}" required>
        @error('title')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea class="form-control" name="description">{{ old('description', $exhibit->description) }}</textarea>
        @error('description')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <button class="btn btn-custom">Update</button>
    <a href="{{ route('exhibits.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
