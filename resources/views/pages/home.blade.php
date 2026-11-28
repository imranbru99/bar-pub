@extends('layouts.app')

@section('title', 'Oakladle Public House')
@section('meta_description', 'Chicago pub nights with tap lists that match the cooler, private rooms that invoice deposits, and kitchen tickets that do not collide with last call.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Oakladle<br>Public House</h1>
        <p>Chicago pub nights with tap lists that match the cooler, private rooms that invoice deposits, and kitchen tickets that do not collide with last call.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book the back room</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See tap & kitchen menus</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Oakladle runs nightly pub service, private back-room events, brunch, kegerators for buyouts, and trivia nights for Chicago\'s Near Northwest neighborhoods.</p>
        <div class="grid-3">
            @foreach([
                ['private-back-room','Private Back Room','Deposits and capacity locked early.','https://images.unsplash.com/photo-1514933651103-005eec06c04b?auto=format&fit=crop&w=1600&q=80'],
                ['nightly-pub','Nightly Pub Service','Taps and kitchen paced together.','https://images.unsplash.com/photo-1572116469696-31de0f17cc34?auto=format&fit=crop&w=1600&q=80'],
                ['weekend-brunch','Weekend Brunch','Day pours and brunch plates.','https://images.unsplash.com/photo-1551024709-8cd1b965a809?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Wicker Park keeps Oakladle</h2>
        <p class="lede">Bar, kitchen, and private bookings share one ops stack — so regulars get consistency and events get deposits that stick.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Tap list truth</h3>
                <p>Keg levels and board pours sync so we never sell a dry line.</p>
            </div>
            <div class="panel">
                <h3>Back-room clarity</h3>
                <p>Private bookings include capacity, deposit, and FOH notes.</p>
            </div>
            <div class="panel">
                <h3>ERP behind the bar</h3>
                <p>Inventory, tabs, and schedules live in Filament for managers.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Oakladle ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>9</strong> Open bookings</div>
                    <div class="metric"><strong>$72k</strong> Month sales</div>
                    <div class="metric"><strong>64</strong> Tap & bottle SKUs</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
