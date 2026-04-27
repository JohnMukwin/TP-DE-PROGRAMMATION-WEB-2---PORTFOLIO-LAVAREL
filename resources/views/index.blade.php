@extends('layouts.app')

@section('title', 'Accueil | Portfolio')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
@endpush

@section('content')
    <section class="hero">
        <div class="text">
            <h1>Étudiant en Intelligence Artificielle</h1>
            <h3>MUKENGE MWENDAMBALI John</h3>
            <div class="separator"></div>    
            <p>Passionné par les technologies
            et l'innovation. Je m'intéresse particulièrement au machine learning,
            au développement d'applications intelligentes et à l'analyse de données. <br>
            À travers mes projets, je cherche à créer des solutions utiles et
            performantes en combinant programmation, analyse et créativité.</p>
            <a href="{{ url('/dashboard') }}"><button class="button">Discover Now</button></a>
        </div>
        
        <div class="image">
            <img src="{{ asset('images/john.jpeg') }}" alt="photo">
        </div>
    </section>
@endsection
