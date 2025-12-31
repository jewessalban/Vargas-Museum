@extends('layouts.app')

@section('content')
<h2>Create Exhibit</h2>

<form method="POST" action="{{ route('exhibits.store') }}">
    @csrf
    <input class="form-control mb-3" name="title" placeholder="Title">
    <textarea class="form-control mb-3" name="description" placeholder="Description"></textarea>
    <button class="btn btn-custom">Save</button>
</form>
@endsection
