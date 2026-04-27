@extends('layouts.app')

@section('title', 'Admin - Ajouter un Projet')

@push('styles')
    <style>
        .admin-container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 2rem;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--dark-brown);
        }
        input, textarea {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-family: inherit;
        }
        textarea {
            height: 150px;
            resize: vertical;
        }
        button[type="submit"] {
            background: var(--primary-green);
            color: white;
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
        }
    </style>
@endpush

@section('content')
<div class="admin-container">
    <h2>Ajouter un Nouveau Projet</h2>

    @if ($errors->any())
        <div style="background: #e74c3c; color: white; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label for="name">Nom du projet</label>
            <input type="text" name="name" id="name" required value="{{ old('name') }}">
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description" id="description" required>{{ old('description') }}</textarea>
        </div>

        <div class="form-group">
            <label for="image">Image du projet</label>
            <input type="file" name="image" id="image" accept="image/*">
        </div>

        <button type="submit">Enregistrer le projet</button>
    </form>
</div>
@endsection
