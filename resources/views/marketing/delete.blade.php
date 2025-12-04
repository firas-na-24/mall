@extends('layouts.master')

@section('content')
<h2>Delete Ad</h2>
<p>Are you sure you want to delete {{ $ad->title }}?</p>

<form action="{{ route('admin.ads.destroy', $ad->id) }}" method="POST">
    @csrf
    @method('DELETE')
    <button type="submit">Yes, Delete</button>
    <a href="{{ route('admin.ads.index') }}">Cancel</a>
</form>
@endsection
