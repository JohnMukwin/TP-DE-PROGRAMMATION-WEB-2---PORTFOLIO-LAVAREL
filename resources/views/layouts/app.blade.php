<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portfolio')</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;700&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-green: #09724f;
            --secondary-gold: #b89e5e;
            --bg-beige: #e6d4b7;
            --dark-brown: #332213;
        }

        header {
            position: sticky;
            top: 0;
            z-index: 1000;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.8rem 5%;
            background: rgba(230, 212, 183, 0.8);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 2px solid rgba(51, 34, 19, 0.1);
            transition: all 0.3s ease;
        }

        .logo-container {
            display: flex;
            align-items: center;
            text-decoration: none;
        }

        .logo-box {
            background: var(--primary-green);
            color: white;
            padding: 0.4rem 1rem;
            border-radius: 12px 12px 2px 12px;
            font-weight: 800;
            font-size: 1.5rem;
            box-shadow: 0 4px 12px rgba(9, 114, 79, 0.2);
        }

        .logo-text {
            color: var(--dark-brown);
            font-weight: 700;
            font-size: 1.5rem;
            margin-left: 2px;
        }

        nav {
            display: flex;
            align-items: center;
            gap: 2rem;
        }

        nav a {
            text-decoration: none;
            color: var(--dark-brown);
            font-weight: 500;
            font-size: 1rem;
            position: relative;
            transition: color 0.3s ease;
        }

        nav a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary-green);
            transition: width 0.3s ease;
        }

        nav a:hover::after, nav a.active::after {
            width: 100%;
        }

        nav a:hover, nav a.active {
            color: var(--primary-green);
        }

        .signup-btn {
            background: var(--primary-green);
            color: white;
            border: none;
            padding: 0.7rem 1.6rem;
            border-radius: 30px 30px 30px 5px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(9, 114, 79, 0.15);
        }

        .signup-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(9, 114, 79, 0.25);
            background: #075a3e;
        }

        @media (max-width: 768px) {
            header {
                flex-direction: column;
                padding: 1rem;
                gap: 1rem;
            }
            nav {
                gap: 1rem;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @stack('styles')
</head>
<body>
    <header>
        <a href="{{ url('/') }}" class="logo-container">
            <span class="logo-box">Port</span>
            <span class="logo-text">Folio</span>
        </a>
        
        <nav>
            <a href="{{ url('/') }}" class="{{ Request::is('/') ? 'active' : '' }}">Accueil</a>
            <a href="{{ route('dashboard') }}" class="{{ Request::is('dashboard') ? 'active' : '' }}">Projets</a>
            <a href="{{ route('contact.show') }}" class="{{ Request::is('contact') ? 'active' : '' }}">Contact</a>
            @auth
                @if(auth()->user()->is_admin)
                    <a href="{{ route('admin.projects.index') }}" style="color: red; font-weight: bold;">Admin</a>
                    <a href="{{ route('admin.messages.index') }}" style="color: red; font-weight: bold;">Messages</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="signup-btn" style="background: transparent; color: var(--dark-brown); border: 1px solid var(--dark-brown); padding: 0.3rem 1rem;">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}"><button class="signup-btn">Connexion</button></a>
                <a href="{{ route('register') }}" style="margin-left: 10px;"><button class="signup-btn">S'inscrire</button></a>
            @endauth
        </nav>
    </header>

    @yield('content')

    <footer class="footer">
        <div class="social-icons">
            <a href="https://linkedin.com" target="_blank"><i class="fa-brands fa-linkedin-in"></i></a>
            <a href="https://github.com" target="_blank"><i class="fa-brands fa-github"></i></a>
            <a href="https://x.com" target="_blank"><i class="fa-brands fa-x-twitter"></i></a>
            <a href="https://instagram.com" target="_blank"><i class="fa-brands fa-instagram"></i></a>
        </div>

        <div class="footer-container">
            <div class="footer-column">
                <h3>Information About</h3>
                <ul>
                    <li>Explore Away</li>
                    <li>Strategic Plan</li>
                    <li>Libraries</li>
                </ul>
            </div>

            <div class="footer-column">
                <h3>Information For</h3>
                <ul>
                    <li>Prospective of travel</li>
                    <li>Visitors</li>
                    <li>Alumni</li>
                </ul>
            </div>

            <div class="footer-column">
                <h3>Quick Links</h3>
                <ul>
                    <li>Jobs and Vacancies</li>
                    <li>Maps</li>
                    <li>Giving to ExploreAway</li>
                </ul>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
