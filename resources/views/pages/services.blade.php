@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Tissforge offers Social Science Skills Diagnostic, Field Methods Coaching, Survey Synthesis Review Block, Deonar Lab Studio, Graduate Social Policy Cohort, and Program Director Progress Review across Mumbai, Navi Mumbai, Thane, Bandra & MMR.</p>
        <div class="grid-3">
            @foreach([
                ['social-science-skills-diagnostic','Social Science Skills Diagnostic','https://images.unsplash.com/photo-1512453979678-79ea88e0a8f0?auto=format&fit=crop&w=1600&q=80'],
                ['field-methods-coaching','Field Methods Coaching','https://images.unsplash.com/photo-1486406146926-c627a92a1adb?auto=format&fit=crop&w=1600&q=80'],
                ['survey-synthesis-review-block','Survey Synthesis Review Block','https://images.unsplash.com/photo-1551884170-4ac0a4a63863?auto=format&fit=crop&w=1600&q=80'],
                ['deonar-lab-studio','Deonar Lab Studio','https://images.unsplash.com/photo-1507676180334-d03757bfdc3c?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-social-policy-cohort','Graduate Social Policy Cohort','https://images.unsplash.com/photo-1517245380407-10de1393bdab?auto=format&fit=crop&w=1600&q=80'],
                ['program-director-progress-review','Program Director Progress Review','https://images.unsplash.com/photo-1523050854053-8deb96d68b7a?auto=format&fit=crop&w=1600&q=80'],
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
