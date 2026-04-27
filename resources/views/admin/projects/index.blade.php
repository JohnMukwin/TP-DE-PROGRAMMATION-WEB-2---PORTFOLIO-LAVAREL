@extends('layouts.app')

@section('title', 'Admin - Projets')

@push('styles')
    <style>
        .admin-container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 2rem;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
        .btn-add {
            background: var(--primary-green);
            color: white;
            padding: 0.8rem 1.5rem;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        th {
            background: #f9f9f9;
        }
        .actions {
            display: flex;
            gap: 1rem;
        }
        .btn-edit { color: #b89e5e; text-decoration: none; font-weight: bold; }
        .btn-delete { color: #e74c3c; background: none; border: none; font-weight: bold; cursor: pointer; }
    </style>
@endpush

@section('content')
<div class="admin-container">
    <div class="admin-header">
        <h2>Gestion des Projets</h2>
        <a href="{{ route('admin.projects.create') }}" class="btn-add">Ajouter un Projet</a>
    </div>

    @if(session('success'))
        <div style="background: #2ecc71; color: white; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
            {{ session('success') }}
        </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>Image</th>
                <th>Nom</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($projects as $project)
            <tr>
                <td>
                    @if($project->image)
                        <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->name }}" width="80" style="border-radius: 8px;">
                    @else
                        N/A
                    @endif
                </td>
                <td>{{ $project->name }}</td>
                <td>{{ Str::limit($project->description, 50) }}</td>
                <td class="actions">
                    <a href="{{ route('admin.projects.edit', $project) }}" class="btn-edit">Modifier</a>
                    <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer ce projet ?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete">Supprimer</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
