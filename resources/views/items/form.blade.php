@extends('layouts.master')

@section('content')
<h2>{{ isset($item) ? 'Edit Item' : 'Add New Item' }}</h2>

<form action="{{ isset($item) ? route('admin.items.update', $item->id) : route('admin.items.store') }}" method="POST">
    @csrf
    @if(isset($item)) @method('PUT') @endif

    <label>Name:</label>
    <input type="text" name="name" value="{{ $item->name ?? '' }}" required><br><br>

    <label>Slug:</label>
    <input type="text" name="slug" value="{{ $item->slug ?? '' }}"><br><br>

    <label>Description:</label>
    <textarea name="description">{{ $item->description ?? '' }}</textarea><br><br>

    <label>Type:</label>
    <select name="item_type">
        <option value="category" {{ (isset($item) && $item->item_type=='category') ? 'selected' : '' }}>Category</option>
        <option value="product" {{ (isset($item) && $item->item_type=='product') ? 'selected' : '' }}>Product</option>
    </select><br><br>

    <label>Parent ID (for products):</label>
    <input type="number" name="parent_id" value="{{ $item->parent_id ?? '' }}"><br><br>

    <label>Store ID (for categories):</label>
    <input type="number" name="store_id" value="{{ $item->store_id ?? '' }}"><br><br>

    <label>Price (for products):</label>
    <input type="number" name="price" value="{{ $item->price ?? '' }}"><br><br>

    <label>Color (for products):</label>
    <input type="text" name="color" value="{{ $item->color ?? '' }}"><br><br>

    <label>Image URL:</label>
    <input type="text" name="image_url" value="{{ $item->image_url ?? '' }}"><br><br>

    <button type="submit">{{ isset($item) ? 'Update' : 'Create' }}</button>
</form>
@endsection
