@extends('layouts.app')

@section('content')
<h2 class="mb-4">Add New Item</h2>

<form method="POST" action="{{ route('items.store') }}">
    @csrf

    <div class="mb-3">
        <label class="form-label">Title</label>
        <input class="form-control" name="title" value="{{ old('title') }}" required>
        @error('title')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Creator</label>
        <input class="form-control" name="creator_name" value="{{ old('creator_name') }}" required>
        @error('creator_name')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <textarea class="form-control mb-3" name="description" placeholder="Description"></textarea>

    <div class="mb-3">
        <label class="form-label">Exhibit</label>
        <select class="form-control" name="exhibit_id" required>
            @foreach($exhibits as $exhibit)
                <option value="{{ $exhibit->id }}" {{ old('exhibit_id') == $exhibit->id ? 'selected' : '' }}>
                    {{ $exhibit->title }}
                </option>
            @endforeach
        </select>
        @error('exhibit_id')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <button class="btn btn-custom">Save Item</button>
    <a href="{{ route('items.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
