@extends('layouts.app')

@section('content')
<h2>{{ $item->title }}</h2>

<p><strong>Creator:</strong>
    {{ $item->creator->name ?? 'Unknown' }}
</p>

<p><strong>Exhibit:</strong>
    {{ $item->exhibit->title ?? 'None' }}
</p>

<p><strong>Description:</strong></p>
<p>{{ $item->description ?? 'No description' }}</p>


<a href="{{ route('items.index') }}" class="btn btn-custom">Back to Items</a>
<a href="{{ route('items.edit', $item) }}" class="btn btn-secondary">Edit Item</a>
@endsection
