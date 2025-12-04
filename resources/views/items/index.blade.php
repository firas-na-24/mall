@extends('layouts.master')

@section('content')
<h2>Items (Categories / Products)</h2>
<a class="button" href="{{ route('admin.items.create') }}">Add New Item</a>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Type</th>
        <th>Parent</th>
        <th>Price</th>
        <th>Color</th>
        <th>Actions</th>
    </tr>
    @foreach($items as $item)
    <tr>
        <td>{{ $item->id }}</td>
        <td>{{ $item->name }}</td>
        <td>{{ $item->item_type }}</td>
        <td>{{ $item->parent_id ?? '-' }}</td>
        <td>{{ $item->price ?? '-' }}</td>
        <td>{{ $item->color ?? '-' }}</td>
        <td>
            <a class="button" href="{{ route('admin.items.edit', $item->id) }}">Edit</a>
            <a class="button delete" href="{{ route('admin.items.destroy', $item->id) }}"
               onclick="event.preventDefault(); document.getElementById('delete-form-{{ $item->id }}').submit();">Delete</a>

            <form id="delete-form-{{ $item->id }}" action="{{ route('admin.items.destroy', $item->id) }}" method="POST" style="display: none;">
                @csrf
                @method('DELETE')
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
