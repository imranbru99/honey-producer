@extends('layouts.app')

@section('title', 'Ambergrove Honey Co')
@section('meta_description', 'Small-batch Michigan honey from yard to bottle — extraction, labeling, wholesale fulfillment, and farm-stand retail with inventory that matches what is actually on the shelf.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Ambergrove<br>Honey Co</h1>
        <p>Small-batch Michigan honey from yard to bottle — extraction, labeling, wholesale fulfillment, and farm-stand retail with inventory that matches what is actually on the shelf.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request wholesale pricing</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore honey products</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Ambergrove runs honey extraction, bottling, wholesale fulfillment, farm-stand retail, gift packing, and apiary tours for Northwest Michigan buyers.</p>
        <div class="grid-3">
            @foreach([
                ['extraction-run','Extraction Run','Lot-coded extraction with moisture checks.','https://images.unsplash.com/photo-1587049352846-4a7b5795f71a?auto=format&fit=crop&w=1600&q=80'],
                ['bottling-lot','Bottling Lot','Jar fills and labels matched to inventory.','https://images.unsplash.com/photo-1471943311425-4f7a4e8b8c2c?auto=format&fit=crop&w=1600&q=80'],
                ['wholesale-fulfillment','Wholesale Fulfillment','Case picks and delivery for grocers and cafes.','https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why buyers choose Ambergrove</h2>
        <p class="lede">A Traverse City producer that treats lot codes, moisture checks, and delivery windows as seriously as flavor notes.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Lot-tracked jars</h3>
                <p>Batch codes and moisture notes stay with every wholesale invoice.</p>
            </div>
            <div class="panel">
                <h3>Seasonal varietals</h3>
                <p>Wildflower, basswood, and late-summer blends labeled honestly.</p>
            </div>
            <div class="panel">
                <h3>ERP-run fulfillment</h3>
                <p>Orders, bottles, and delivery appointments live in one ops stack.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Ambergrove ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>38</strong> Open orders</div>
                    <div class="metric"><strong>$128k</strong> Pipeline</div>
                    <div class="metric"><strong>210</strong> Case lots</div>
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
