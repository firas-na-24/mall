@extends('layouts.master')

@section('content')
<h2>Marketing / Ads</h2>
<a class="button" href="{{ route('admin.ads.create') }}">Add New Ad</a>

<table>
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Linked Item</th>
        <th>Position</th>
        <th>Active</th>
        <th>Actions</th>
    </tr>
    @foreach($ads as $ad)
    <tr>
        <td>{{ $ad->id }}</td>
        <td>{{ $ad->title }}</td>
        <td>{{ $ad->item->name ?? '-' }}</td>
        <td>{{ $ad->position }}</td>
        <td>{{ $ad->is_active ? 'Yes' : 'No' }}</td>
        <td>
            <a class="button" href="{{ route('admin.ads.edit', $ad->id) }}">Edit</a>
            <a class="button delete" href="{{ route('admin.ads.destroy', $ad->id) }}"
               onclick="event.preventDefault(); document.getElementById('delete-form-{{ $ad->id }}').submit();">Delete</a>

            <form id="delete-form-{{ $ad->id }}" action="{{ route('admin.ads.destroy', $ad->id) }}" method="POST" style="display: none;">
                @csrf
                @method('DELETE')
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
