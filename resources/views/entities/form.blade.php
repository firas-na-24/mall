@extends('layouts.master')

@section('content')
<h2>{{ isset($store) ? 'Edit Store' : 'Add New Store' }}</h2>

<form action="{{ isset($store) ? route('admin.stores.update', $store->id) : route('admin.stores.store') }}" method="POST">
    @csrf
    @if(isset($store)) @method('PUT') @endif

    <label>Name:</label>
    <input type="text" name="name" value="{{ $store->name ?? '' }}" required><br><br>

    <label>Phone:</label>
    <input type="text" name="phone" value="{{ $store->phone ?? '' }}"><br><br>

    <label>Description:</label>
    <textarea name="description">{{ $store->description ?? '' }}</textarea><br><br>

    <label>Floor Number:</label>
    <input type="number" name="floor_number" value="{{ $store->floor_number ?? '' }}"><br><br>

    <label>Slug:</label>
    <input type="text" name="slug" value="{{ $store->slug ?? '' }}"><br><br>

    <label>Is Active:</label>
    <input type="checkbox" name="is_active" {{ isset($store) && $store->is_active ? 'checked' : '' }}><br><br>

    <button type="submit">{{ isset($store) ? 'Update' : 'Create' }}</button>
</form>
@endsection
