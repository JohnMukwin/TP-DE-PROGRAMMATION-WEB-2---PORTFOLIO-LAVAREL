@extends('layouts.app')

@section('title', 'Admin - Messages de Contact')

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
            margin-bottom: 2rem;
        }
        .message-card {
            border: 1px solid #eee;
            padding: 1.5rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            background: #fdfdfd;
        }
        .message-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
            border-bottom: 1px solid #eee;
            padding-bottom: 0.5rem;
        }
        .message-sender {
            font-weight: bold;
            color: var(--primary-green);
        }
        .message-date {
            color: #888;
            font-size: 0.9rem;
        }
        .message-email {
            color: var(--secondary-gold);
            font-weight: 500;
        }
    </style>
@endpush

@section('content')
<div class="admin-container">
    <div class="admin-header">
        <h2>Messages Reçus</h2>
    </div>

    @forelse($messages as $message)
        <div class="message-card">
            <div class="message-header">
                <div>
                    <span class="message-sender">{{ $message->firstname }} {{ $message->lastname }}</span>
                    <br>
                    <span class="message-email">{{ $message->email }}</span>
                </div>
                <div class="message-date">
                    {{ $message->created_at->format('d/m/Y H:i') }}
                </div>
            </div>
            <div class="message-body">
                {{ nl2br(e($message->message)) }}
            </div>
        </div>
    @empty
        <p>Aucun message reçu pour le moment.</p>
    @endforelse
</div>
@endsection
