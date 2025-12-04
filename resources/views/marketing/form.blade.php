@extends('layouts.master')

@section('content')
<h2>{{ isset($ad) ? 'Edit Ad' : 'Add New Ad' }}</h2>

<form action="{{ isset($ad) ? route('admin.ads.update', $ad->id) : route('admin.ads.store') }}" method="POST">
    @csrf
    @if(isset($ad)) @method('PUT') @endif

    <label>Title:</label>
    <input type="text" name="title" value="{{ $ad->title ?? '' }}" required><br><br>

    <label>Image URL:</label>
    <input type="text" name="image_url" value="{{ $ad->image_url ?? '' }}"><br><br>

    <label>Redirect URL:</label>
    <input type="text" name="redirect_url" value="{{ $ad->redirect_url ?? '' }}"><br><br>

    <label>Position:</label>
    <input type="text" name="position" value="{{ $ad->position ?? '' }}"><br><br>

    <label>Linked Item ID:</label>
    <input type="number" name="linked_item_id" value="{{ $ad->linked_item_id ?? '' }}"><br><br>

    <label>Active:</label>
    <input type="checkbox" name="is_active" {{ isset($ad) && $ad->is_active ? 'checked' : '' }}><br><br>

    <label>Start Date:</label>
    <input type="date" name="start_date" value="{{ isset($ad) ? $ad->start_date->format('Y-m-d') : '' }}"><br><br>

    <label>End Date:</label>
    <input type="date" name="end_date" value="{{ isset($ad) ? $ad->end_date->format('Y-m-d') : '' }}"><br><br>

    <button type="submit">{{ isset($ad) ? 'Update' : 'Create' }}</button>
</form>
@endsection
