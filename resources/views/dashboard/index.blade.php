@extends('layouts.master')

@section('content')
<div class="dashboard">

    <!-- Left Ads -->
    <div class="ads-left">
        @foreach($ads->where('position', 'sidebar') as $ad)
            <div class="ad">
                <a href="{{ $ad->redirect_url }}">
                    <img src="{{ asset($ad->image_url) }}" alt="{{ $ad->title }}" />
                </a>
            </div>
        @endforeach
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <h2>Entities</h2>
        @foreach($entities as $entity)
            <div class="card">
                <h3>{{ $entity->name }}</h3>
                <p>{{ $entity->description ?? 'No description' }}</p>
            </div>
        @endforeach

        <h2>Items</h2>
        @foreach($items as $item)
            <div class="card">
                <h3>{{ $item->name }}</h3>
                <p>Price: {{ $item->price ?? '-' }}</p>
                <p>{{ $item->description ?? 'No description' }}</p>
            </div>
        @endforeach
    </div>

    <!-- Right Ads -->
    <div class="ads-right">
        @foreach($ads->where('position', 'homepage-banner') as $ad)
            <div class="ad">
                <a href="{{ $ad->redirect_url }}">
                    <img src="{{ asset($ad->image_url) }}" alt="{{ $ad->title }}" />
                </a>
            </div>
        @endforeach
    </div>

</div>

<style>
.dashboard {
    display: grid;
    grid-template-columns: 200px 1fr 200px;
    gap: 20px;
    padding: 20px;
    max-width: 1200px;
    margin: auto;
}
.ads-left, .ads-right {
    display: flex;
    flex-direction: column;
    gap: 15px;
}
.ads-left .ad img,
.ads-right .ad img {
    width: 100%;
    border-radius: 5px;
}
.main-content {
    display: flex;
    flex-direction: column;
    gap: 20px;
}
.card {
    background: white;
    padding: 15px;
    border-radius: 5px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}
</style>
@endsection
