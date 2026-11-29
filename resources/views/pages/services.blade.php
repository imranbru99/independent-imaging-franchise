@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Lumenridge runs outpatient MRI, CT, ultrasound, digital X-ray, interventional lite procedures, and referring-provider portals across Charlotte metro franchise sites.</p>
        <div class="grid-3">
            @foreach([
                ['mri-exam','MRI Exam','https://images.unsplash.com/photo-1581594693702-fbdc51b2763b?auto=format&fit=crop&w=1600&q=80'],
                ['ct-exam','CT Exam','https://images.unsplash.com/photo-1559757148-5c350d0d3c56?auto=format&fit=crop&w=1600&q=80'],
                ['ultrasound-exam','Ultrasound Exam','https://images.unsplash.com/photo-1579684453423-f84349ef60b0?auto=format&fit=crop&w=1600&q=80'],
                ['digital-xray','Digital X-ray','https://images.unsplash.com/photo-1530026405186-ed1f139313f8?auto=format&fit=crop&w=1600&q=80'],
                ['interventional-lite','Interventional Lite','https://images.unsplash.com/photo-1579154204601-01588f351e67?auto=format&fit=crop&w=1600&q=80'],
                ['referrer-portal-desk','Referrer Portal Desk','https://images.unsplash.com/photo-1666214282256-6d7a8ddcf17d?auto=format&fit=crop&w=1600&q=80'],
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
