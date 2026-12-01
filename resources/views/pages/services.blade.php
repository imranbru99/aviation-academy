@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Skyharbor offers Aviation Admissions, Pilot Degree Programs, Flight Line Practicum, FAA Certification Desk, Campus Housing & Registrar, and continuing aviation education pathways across Daytona Beach, Ormond Beach, Port Orange, DeLand & Volusia County.</p>
        <div class="grid-3">
            @foreach([
                ['aviation-admissions','Aviation Admissions','https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1600&q=80'],
                ['pilot-degree-programs','Pilot Degree Programs','https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=1600&q=80'],
                ['flight-line-practicum','Flight Line Practicum','https://images.unsplash.com/photo-1529078155058-3d7152042468?auto=format&fit=crop&w=1600&q=80'],
                ['faa-certification-desk','FAA Certification Desk','https://images.unsplash.com/photo-1582894783855-b87b9e14394a?auto=format&fit=crop&w=1600&q=80'],
                ['campus-housing-registrar','Campus Housing & Registrar','https://images.unsplash.com/photo-1464037865756-afa2134f3de1?auto=format&fit=crop&w=1600&q=80'],
                ['continuing-aviation-education','Continuing Aviation Education','https://images.unsplash.com/photo-1526240376374-a98a6e59184e?auto=format&fit=crop&w=1600&q=80'],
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
