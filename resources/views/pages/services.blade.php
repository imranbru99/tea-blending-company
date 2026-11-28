@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Steamwell provides custom blend development, wholesale loose-leaf programs, private-label tins, hotel amenity kits, seasonal menu blends, and tasting workshops across Metro Portland.</p>
        <div class="grid-3">
            @foreach([
                ['custom-blend','Custom Blend Development','https://images.unsplash.com/photo-1564890369479-c4d0b8a3e0a2?auto=format&fit=crop&w=1600&q=80'],
                ['wholesale-leaf','Wholesale Loose Leaf','https://images.unsplash.com/photo-1576092768241-dec231879fc3?auto=format&fit=crop&w=1600&q=80'],
                ['private-label-tins','Private-Label Tins','https://images.unsplash.com/photo-1594631252845-29fc4cc8cde9?auto=format&fit=crop&w=1600&q=80'],
                ['hotel-amenity','Hotel Amenity Kits','https://images.unsplash.com/photo-1571934811356-5cc061b6821f?auto=format&fit=crop&w=1600&q=80'],
                ['seasonal-menu','Seasonal Menu Blends','https://images.unsplash.com/photo-1544787219-7f47ccb76574?auto=format&fit=crop&w=1600&q=80'],
                ['tasting-workshop','Tasting Workshops','https://images.unsplash.com/photo-1556679343-c7306c1976bc?auto=format&fit=crop&w=1600&q=80'],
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
