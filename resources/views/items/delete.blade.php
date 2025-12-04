@extends('layouts.master')

@section('content')
<h2>Delete Item</h2>
<p>Are you sure you want to delete {{ $item->name }}?</p>

<form action="{{ route('admin.items.destroy', $item->id) }}" method="POST">
    @csrf
    @method('DELETE')
    <button type="submit">Yes, Delete</button>
    <a href="{{ route('admin.items.index') }}">Cancel</a>
</form>
@endsection
