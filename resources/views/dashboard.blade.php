@extends('layouts.app')

@section('title', 'Projets | Portfolio')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/style2.css') }}">
@endpush

@section('content')
<div class="container">
    <div class="slide">
        @forelse($projects as $project)
            <div class="item" style="background-image: url({{ $project->image ? asset('storage/' . $project->image) : asset('images/consult.png') }});">
                <div class="content">
                    <div class="name">{{ $project->name }}</div>
                    <div class="des">{{ Str::limit($project->description, 150) }}</div>
                    <button>Voir Plus</button>
                </div>
            </div>
        @empty
            <div class="item" style="background-color: #333;">
                <div class="content">
                    <div class="name">Aucun projet</div>
                    <div class="des">Il n'y a pas encore de projets dans la base de données.</div>
                </div>
            </div>
        @endforelse
    </div>

    <div class="button">
        <button class="prev"><i class="fa-solid fa-arrow-left"></i></button>
        <button class="next"><i class="fa-solid fa-arrow-right"></i></button>
    </div>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/app.js') }}"></script>
@endpush
