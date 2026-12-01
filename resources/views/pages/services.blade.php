@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Ndriharbor offers Dairy Science Skills Diagnostic, Process Analytics Coaching, Food Science Review Block, GT Road Lab Studio, Graduate Dairy Science Cohort, and Faculty Progress Review across Karnal, Panipat, Ambala, Kurukshetra & Haryana Dairy Belt.</p>
        <div class="grid-3">
            @foreach([
                ['dairy-science-skills-diagnostic','Dairy Science Skills Diagnostic','https://images.unsplash.com/photo-1560806882-85d6d3a9f4fe?auto=format&fit=crop&w=1600&q=80'],
                ['process-analytics-coaching','Process Analytics Coaching','https://images.unsplash.com/photo-1558642458-efe2e3c581a4?auto=format&fit=crop&w=1600&q=80'],
                ['food-science-review-block','Food Science Review Block','https://images.unsplash.com/photo-1516467504753-c44a72115e41?auto=format&fit=crop&w=1600&q=80'],
                ['gt-road-lab-studio','GT Road Lab Studio','https://images.unsplash.com/photo-1550586334-4bf75da4853c?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-dairy-science-cohort','Graduate Dairy Science Cohort','https://images.unsplash.com/photo-1568605114967-a6510ad0444d?auto=format&fit=crop&w=1600&q=80'],
                ['faculty-progress-review','Faculty Progress Review','https://images.unsplash.com/photo-1523050854053-8deb96d68b7a?auto=format&fit=crop&w=1600&q=80'],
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
