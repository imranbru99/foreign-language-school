@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Worldglyph offers Language School Admissions, World Language Programs, Immersion Conversation Labs, Proficiency Testing Desk, Campus Services & Registrar, and Continuing World Languages pathways across Chicago, Evanston, Oak Park, Naperville & Chicagoland.</p>
        <div class="grid-3">
            @foreach([
                ['language-school-admissions','Language School Admissions','https://images.unsplash.com/photo-1524178302751-05cacfc2303b?auto=format&fit=crop&w=1600&q=80'],
                ['world-language-programs','World Language Programs','https://images.unsplash.com/photo-1517245386807-bb43fc2e71f0?auto=format&fit=crop&w=1600&q=80'],
                ['immersion-conversation-labs','Immersion Conversation Labs','https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80'],
                ['proficiency-testing-desk','Proficiency Testing Desk','https://images.unsplash.com/photo-1516321318423-f86f620003bb?auto=format&fit=crop&w=1600&q=80'],
                ['campus-services-registrar','Campus Services & Registrar','https://images.unsplash.com/photo-1503676262908-1c51fdaa9353?auto=format&fit=crop&w=1600&q=80'],
                ['continuing-world-languages','Continuing World Languages','https://images.unsplash.com/photo-1513475382585-d06e58be0ef3?auto=format&fit=crop&w=1600&q=80'],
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
