@extends('layouts.app')

@section('content')
<h2>Exhibits</h2>

<a href="{{ route('exhibits.create') }}" class="btn btn-custom mb-3">Add Exhibit</a>

<table class="table">
  <thead>
        <tr>
            <th>Title</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    @foreach($exhibits as $exhibit)
    <tr>
        <td>{{ $exhibit->title }}</td>
        <td>{{ $exhibit->description }}</td>
        <td>
            <a href="{{ route('exhibits.show', $exhibit) }}">View</a> |
            <a href="{{ route('exhibits.edit', $exhibit) }}">Edit</a> |
            <form action="{{ route('exhibits.destroy', $exhibit) }}" method="POST" style="display:inline">
                @csrf @method('DELETE')
                <button class="btn btn-link text-danger">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
