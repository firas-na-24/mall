@extends('layouts.master')

@section('content')
<h2>Stores</h2>
<a class="button" href="{{ route('admin.stores.create') }}">Add New Store</a>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Phone</th>
        <th>Floor</th>
        <th>Actions</th>
    </tr>
    @foreach($stores as $store)
    <tr>
        <td>{{ $store->id }}</td>
        <td>{{ $store->name }}</td>
        <td>{{ $store->phone }}</td>
        <td>{{ $store->floor_number }}</td>
        <td>
            <a class="button" href="{{ route('admin.stores.edit', $store->id) }}">Edit</a>
            <a class="button delete" href="{{ route('admin.stores.destroy', $store->id) }}"
               onclick="event.preventDefault(); document.getElementById('delete-form-{{ $store->id }}').submit();">Delete</a>

            <form id="delete-form-{{ $store->id }}" action="{{ route('admin.stores.destroy', $store->id) }}" method="POST" style="display: none;">
                @csrf
                @method('DELETE')
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
