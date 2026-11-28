@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Ambergrove runs honey extraction, bottling, wholesale fulfillment, farm-stand retail, gift packing, and apiary tours for Northwest Michigan buyers.</p>
        <div class="grid-3">
            @foreach([
                ['extraction-run','Extraction Run','https://images.unsplash.com/photo-1587049352846-4a7b5795f71a?auto=format&fit=crop&w=1600&q=80'],
                ['bottling-lot','Bottling Lot','https://images.unsplash.com/photo-1471943311425-4f7a4e8b8c2c?auto=format&fit=crop&w=1600&q=80'],
                ['wholesale-fulfillment','Wholesale Fulfillment','https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=1600&q=80'],
                ['farm-stand-retail','Farm-Stand Retail','https://images.unsplash.com/photo-1488459716781-31db52582fe9?auto=format&fit=crop&w=1600&q=80'],
                ['gift-packing','Gift Packing','https://images.unsplash.com/photo-1513885535751-8b9238bd345a?auto=format&fit=crop&w=1600&q=80'],
                ['apiary-tour','Apiary Tour','https://images.unsplash.com/photo-1507427100689-2bf8574e32d4?auto=format&fit=crop&w=1600&q=80'],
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
