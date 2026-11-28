@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Cratewise Pack & Ship delivers custom packing, multi-carrier shipping, wooden crating, freight drop-off coordination, packing supply retail, and ecom return relabeling across Greater Portland.</p>
        <div class="grid-3">
            @foreach([
                ['custom-packing','Custom Packing','https://images.unsplash.com/photo-1605745341112-85968b19335b?auto=format&fit=crop&w=1600&q=80'],
                ['multi-carrier-shipping','Multi-Carrier Shipping','https://images.unsplash.com/photo-1553413077-190dd305871c?auto=format&fit=crop&w=1600&q=80'],
                ['wooden-crating','Wooden Crating','https://images.unsplash.com/photo-1566576912321-d58ddd7a6088?auto=format&fit=crop&w=1600&q=80'],
                ['freight-drop-off','Freight Drop-Off','https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1600&q=80'],
                ['packing-supply-retail','Packing Supply Retail','https://images.unsplash.com/photo-1578574577315-52ac17532c2d?auto=format&fit=crop&w=1600&q=80'],
                ['ecom-return-relabel','Ecom Return Relabel','https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80'],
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
