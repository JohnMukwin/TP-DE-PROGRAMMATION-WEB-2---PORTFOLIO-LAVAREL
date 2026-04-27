@extends('layouts.app')

@section('title', 'Contact | Portfolio')

@push('styles')
    <style>
        body {
            background: #e6d4b7;
        }
        main {
            padding: 4rem 5% 6rem;
            min-height: calc(100vh - 220px);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .contact-container {
            width: 100%;
            max-width: 1200px;
            display: flex;
            flex-direction: column;
            gap: 3.5rem;
            background: white;
            padding: 3.5rem 5%;
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.08);
        }
        .left-side {
            text-align: center;
        }
        .left-side h1 {
            font-size: clamp(2.4rem, 7vw, 3.8rem);
            margin-bottom: 1.2rem;
            color: #332213;
        }
        .subtitle {
            font-size: 1.15rem;
            color: #6b5a4e;
            margin-bottom: 2rem;
            font-style: italic;
        }
        .info-line {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 1.2rem;
            font-size: 1.1rem;
            color: #6b5a4e;
        }
        .info-line i {
            color: rgb(9, 114, 79);
            font-size: 1.5rem;
        }
        .right-side form {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }
        .name-group {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
        label {
            display: block;
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
            color: #6b5a4e;
            font-weight: 500;
        }
        input, textarea {
            width: 100%;
            padding: 1rem 1.4rem;
            border: 1px solid rgba(107,90,78,0.2);
            border-radius: 10px;
            font-family: inherit;
            font-size: 1.05rem;
            background: #fff;
            transition: all 0.22s;
        }
        input:focus, textarea:focus {
            outline: none;
            border-color: rgb(9, 114, 79);
            box-shadow: 0 0 0 3px rgba(9,114,79,0.12);
        }
        textarea {
            min-height: 150px;
            resize: vertical;
        }
        .required::after {
            content: " *";
            color: #c94d4d;
        }
        button[type="submit"] {
            align-self: center;
            padding: 0.9rem 2.5rem;
            font-size: 1.05rem;
            font-weight: 500;
            color: white;
            background: rgb(9, 114, 79);
            border: none;
            border-radius: 25px 25px 25px 5px;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 1rem;
        }
        button[type="submit"]:hover {
            background: rgb(7, 90, 62);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(9,114,79,0.3);
        }
        @media (min-width: 769px) {
            .contact-container {
                flex-direction: row;
                padding: 5rem 8%;
                gap: 5rem;
            }
            .left-side {
                text-align: left;
                flex: 1;
            }
            .name-group {
                grid-template-columns: 1fr 1fr;
            }
            button[type="submit"] {
                align-self: flex-start;
            }
        }
    </style>
@endpush

@section('content')
<main>
    <div class="contact-container">
        <div class="left-side">
            <h1>Contactez-moi ?</h1>
            <p class="subtitle">
                Passionné par l’IA appliquée et les systèmes qui apprennent vraiment.<br>
                Stages, side-projects, questions… je suis à l’écoute.
            </p>

            <div class="info-line">
                <i class="fa-regular fa-envelope"></i>
                <span>johnmukwin276@gmail.com</span>
            </div>

            @if(session('success'))
                <div style="background: #2ecc71; color: white; padding: 1rem; border-radius: 8px; margin-top: 1rem;">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div style="background: #e74c3c; color: white; padding: 1rem; border-radius: 8px; margin-top: 1rem; text-align: left;">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <div class="right-side">
            <form action="{{ url('/contact') }}" method="POST">
                @csrf
                <div class="name-group">
                    <div>
                        <label for="firstname">Prénom</label>
                        <input type="text" id="firstname" name="firstname" placeholder="Prénom" required>
                    </div>
                    <div>
                        <label for="lastname">Nom</label>
                        <input type="text" id="lastname" name="lastname" placeholder="Nom">
                    </div>
                </div>

                <div>
                    <label for="email" class="required">Email</label>
                    <input type="email" id="email" name="email" placeholder="hello@example.com" required>
                </div>

                <div>
                    <label for="message">Message</label>
                    <textarea id="message" name="message" placeholder="Votre message ici..." required></textarea>
                </div>

                <button type="submit">Envoyer</button>
            </form>
        </div>
    </div>
</main>
@endsection
