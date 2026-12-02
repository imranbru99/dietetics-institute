@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Dietspan offers Meal-Planning Skills Diagnostic, Therapeutic Diet Math Coaching, Dietary Guidelines Block, Couch Street Prep Lab, Dietetics Practicum Cohort, and Clinical Mentor Progress Review across Portland, Pearl District, Alberta Arts, Beaverton & Metro Portland.</p>
        <div class="grid-3">
            @foreach([
                ['meal-planning-skills-diagnostic','Meal-Planning Skills Diagnostic','https://images.unsplash.com/photo-1490812557786-973e3c34416f?auto=format&fit=crop&w=1600&q=80'],
                ['therapeutic-diet-math-coaching','Therapeutic Diet Math Coaching','https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=1600&q=80'],
                ['dietary-guidelines-block','Dietary Guidelines Block','https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=1600&q=80'],
                ['couch-street-prep-lab','Couch Street Prep Lab','https://images.unsplash.com/photo-1504671680128-2caa36037eff?auto=format&fit=crop&w=1600&q=80'],
                ['dietetics-practicum-cohort','Dietetics Practicum Cohort','https://images.unsplash.com/photo-1414236376506-123c00ac93ea?auto=format&fit=crop&w=1600&q=80'],
                ['clinical-mentor-progress-review','Clinical Mentor Progress Review','https://images.unsplash.com/photo-1563373866735-c96b36c8d0f8?auto=format&fit=crop&w=1600&q=80'],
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
