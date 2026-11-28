@extends('layouts.app')

@section('title', 'Torquehaven Precision')
@section('meta_description', 'Detroit CNC auto parts with PPAP packets, heat-treat lots, and ERP-tracked cells — so shops get dimensioned bins, not unmarked scrap.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Torquehaven<br>Precision</h1>
        <p>Detroit CNC auto parts with PPAP packets, heat-treat lots, and ERP-tracked cells — so shops get dimensioned bins, not unmarked scrap.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a machining quote</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse manufacturing cells</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Torquehaven offers CNC machining, PPAP lots, heat-treat coordination, aftermarket kits, and rush prototype cells across Metro Detroit.</p>
        <div class="grid-3">
            @foreach([
                ['cnc-lot','CNC Lot','Production machining with checks.','https://images.unsplash.com/photo-1581094794329-c8112a89af12?auto=format&fit=crop&w=1600&q=80'],
                ['ppap-packet','PPAP Packet','Layouts and material certs.','https://images.unsplash.com/photo-1565043589221-1a6fd9ae45c7?auto=format&fit=crop&w=1600&q=80'],
                ['aftermarket-kit','Aftermarket Kit','Bagged hardware kits for shops.','https://images.unsplash.com/photo-1504917595217-d4dc5ebe6122?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Metro Detroit trusts Torquehaven</h2>
        <p class="lede">A parts maker that treats print revisions, CMM checks, and ship releases as one job file — not sticky notes on a vise.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>PPAP-ready lots</h3>
                <p>Dimensional reports and material certs travel with every release.</p>
            </div>
            <div class="panel">
                <h3>Cell scheduling</h3>
                <p>CNC hours and heat-treat windows stay visible on the job.</p>
            </div>
            <div class="panel">
                <h3>ERP-tracked bins</h3>
                <p>Work orders, bar stock, and invoices share one part record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Torquehaven ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>31</strong> Open WO</div>
                    <div class="metric"><strong>$128k</strong> Pipeline</div>
                    <div class="metric"><strong>86</strong> Bar lots</div>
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
