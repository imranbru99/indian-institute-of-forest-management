@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Iifmlane offers Forestry Skills Diagnostic, GIS & Inventory Coaching, Conservation Review Block, Nehru Nagar Lab Studio, Graduate Forest Policy Cohort, and Chair Progress Review across Bhopal, Nehru Nagar, Sehore, Hoshangabad & Central India.</p>
        <div class="grid-3">
            @foreach([
                ['forestry-skills-diagnostic','Forestry Skills Diagnostic','https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&w=1600&q=80'],
                ['gis-inventory-coaching','GIS & Inventory Coaching','https://images.unsplash.com/photo-1511497587373-2f60f96440df?auto=format&fit=crop&w=1600&q=80'],
                ['conservation-review-block','Conservation Review Block','https://images.unsplash.com/photo-1448375244171-4c6c97779122?auto=format&fit=crop&w=1600&q=80'],
                ['nehru-nagar-lab-studio','Nehru Nagar Lab Studio','https://images.unsplash.com/photo-1472390685664-f5dfa0b8b24a?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-forest-policy-cohort','Graduate Forest Policy Cohort','https://images.unsplash.com/photo-1500382017468-904228772af8?auto=format&fit=crop&w=1600&q=80'],
                ['chair-progress-review','Chair Progress Review','https://images.unsplash.com/photo-1451187583697-71c0209495ee?auto=format&fit=crop&w=1600&q=80'],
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
