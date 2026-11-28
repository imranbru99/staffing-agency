@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Rosterwell fills temp roles, contract specialists, direct-hire searches, payroll of record, skills assessments, and volume hiring projects across the Twin Cities.</p>
        <div class="grid-3">
            @foreach([
                ['temp-staffing','Temp Staffing','https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=1600&q=80'],
                ['contract-roles','Contract Roles','https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?auto=format&fit=crop&w=1600&q=80'],
                ['direct-hire','Direct Hire','https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1600&q=80'],
                ['payroll-of-record','Payroll of Record','https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1600&q=80'],
                ['skills-assessment','Skills Assessment','https://images.unsplash.com/photo-1542744173-8eaa53b6f8ae?auto=format&fit=crop&w=1600&q=80'],
                ['volume-hiring','Volume Hiring','https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=1600&q=80'],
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
