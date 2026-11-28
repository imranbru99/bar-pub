@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Oakladle runs nightly pub service, private back-room events, brunch, kegerators for buyouts, and trivia nights for Chicago\'s Near Northwest neighborhoods.</p>
        <div class="grid-3">
            @foreach([
                ['nightly-pub','Nightly Pub Service','https://images.unsplash.com/photo-1514933651103-005eec06c04b?auto=format&fit=crop&w=1600&q=80'],
                ['private-back-room','Private Back Room','https://images.unsplash.com/photo-1572116469696-31de0f17cc34?auto=format&fit=crop&w=1600&q=80'],
                ['weekend-brunch','Weekend Brunch','https://images.unsplash.com/photo-1551024709-8cd1b965a809?auto=format&fit=crop&w=1600&q=80'],
                ['full-buyout','Full Buyout','https://images.unsplash.com/photo-1543007630-9710e4a00a20?auto=format&fit=crop&w=1600&q=80'],
                ['trivia-league','Trivia / League Night','https://images.unsplash.com/photo-1605275032267-cb8c0b1f0b0d?auto=format&fit=crop&w=1600&q=80'],
                ['keg-event','Keg Event Package','https://images.unsplash.com/photo-1470337458703-46ad1756a187?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
