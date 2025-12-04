@extends('layouts.master')

@section('content')
<h2>Delete Store</h2>
<p>Are you sure you want to delete {{ $store->name }}?</p>

<form action="{{ route('admin.stores.destroy', $store->id) }}" method="POST">
    @csrf
    @method('DELETE')
    <button type="submit">Yes, Delete</button>
    <a href="{{ route('admin.stores.index') }}">Cancel</a>
</form>
@endsection
