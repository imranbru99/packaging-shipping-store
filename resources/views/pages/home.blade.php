@extends('layouts.app')

@section('title', 'Cratewise Pack & Ship')
@section('meta_description', 'Portland packaging and shipping with custom crates, multi-carrier labels, and supply retail — so artwork, gear, and ecom returns leave the counter ready for freight.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Cratewise<br>Pack & Ship</h1>
        <p>Portland packaging and shipping with custom crates, multi-carrier labels, and supply retail — so artwork, gear, and ecom returns leave the counter ready for freight.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Get a pack quote</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse pack services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Cratewise Pack & Ship delivers custom packing, multi-carrier shipping, wooden crating, freight drop-off coordination, packing supply retail, and ecom return relabeling across Greater Portland.</p>
        <div class="grid-3">
            @foreach([
                ['custom-packing','Custom Packing','Measured, freight-ready packs.','https://images.unsplash.com/photo-1605745341112-85968b19335b?auto=format&fit=crop&w=1600&q=80'],
                ['wooden-crating','Wooden Crating','Art and gear crates.','https://images.unsplash.com/photo-1553413077-190dd305871c?auto=format&fit=crop&w=1600&q=80'],
                ['multi-carrier-shipping','Multi-Carrier Shipping','One desk, many carriers.','https://images.unsplash.com/photo-1566576912321-d58ddd7a6088?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Portland packs at Cratewise</h2>
        <p class="lede">A pack-and-ship counter that treats crates, labels, and supply SKUs as one system — not a tape gun and a rate shop tab.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Custom crate shop</h3>
                <p>Artwork and fragile gear get measured builds, not guess boxes.</p>
            </div>
            <div class="panel">
                <h3>Multi-carrier desk</h3>
                <p>UPS, FedEx, USPS, and freight quotes share one job card.</p>
            </div>
            <div class="panel">
                <h3>Retail that restocks</h3>
                <p>Tape, foam, and mailers track as inventory against open packs.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Cratewise ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>28</strong> Packs today</div>
                    <div class="metric"><strong>$41k</strong> Ship pipeline</div>
                    <div class="metric"><strong>160</strong> Supply SKUs</div>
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
