<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio - @yield('title')</title>
    <style>
        :root {
            --color-bg: #F5F5F7;
            --color-surface: #FFFFFF;
            --color-text-primary: #1D1D1F;
            --color-text-secondary: #6E6E73;
            --color-text-tertiary: #86868B;
            --color-accent: #2D5F3F;
            --color-accent-light: #4A7C59;
            --color-accent-hover: #3D6F4F;
            --color-border: #D2D2D7;
            --color-success: #34C759;
            --color-warning: #FF9500;
            --color-danger: #FF3B30;
            --radius-sm: 12px;
            --radius-md: 20px;
            --radius-lg: 24px;
            --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.04);
            --shadow-md: 0 4px 16px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 8px 24px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "SF Pro Display", "Segoe UI", Roboto, "Helvetica Neue", sans-serif;
            background-color: var(--color-bg);
            color: var(--color-text-primary);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        .navbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border-bottom: 1px solid var(--color-border);
        }

        .navbar-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar-brand {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--color-text-primary);
            text-decoration: none;
            letter-spacing: -0.02em;
        }

        .navbar-left {
            display: flex;
            align-items: center;
            gap: 2rem;
        }

        .navbar-menu {
            display: flex;
            gap: 0.5rem;
            list-style: none;
        }

        .navbar-menu a {
            color: var(--color-text-secondary);
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: var(--radius-sm);
            font-size: 0.9375rem;
            font-weight: 400;
            transition: var(--transition);
        }

        .navbar-menu a:hover {
            color: var(--color-text-primary);
            background: rgba(0, 0, 0, 0.03);
        }

        .navbar-right {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-badge {
            padding: 0.5rem 1rem;
            background: var(--color-bg);
            border-radius: var(--radius-sm);
            font-size: 0.875rem;
            color: var(--color-text-secondary);
            border: 1px solid var(--color-border);
        }

        .user-badge.admin {
            background: rgba(45, 95, 63, 0.1);
            color: var(--color-accent);
            border-color: var(--color-accent);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 3rem 2rem;
        }

        .hero {
            text-align: left;
            padding: 4rem 0 3rem;
        }

        h1 {
            font-size: 3rem;
            font-weight: 700;
            color: var(--color-text-primary);
            letter-spacing: -0.03em;
            line-height: 1.1;
            margin-bottom: 1rem;
        }

        .subtitle {
            font-size: 1.25rem;
            color: var(--color-text-secondary);
            font-weight: 400;
            line-height: 1.5;
            max-width: 600px;
        }

        .section-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--color-text-primary);
            letter-spacing: -0.02em;
            margin-bottom: 2rem;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 1.5rem;
        }

        .card {
            background: var(--color-surface);
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
            border: 1px solid var(--color-border);
        }

        .card:hover {
            box-shadow: var(--shadow-md);
            transform: translateY(-4px);
        }

        .card-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background: var(--color-bg);
        }

        .card-content {
            padding: 1.5rem;
        }

        .card-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--color-text-primary);
            margin-bottom: 0.75rem;
            text-decoration: none;
            display: block;
            letter-spacing: -0.01em;
        }

        .card-title:hover {
            color: var(--color-accent);
        }

        .card-meta {
            font-size: 0.875rem;
            color: var(--color-text-tertiary);
            margin-bottom: 1rem;
        }

        .card-actions {
            display: flex;
            gap: 0.5rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.625rem 1.25rem;
            border-radius: var(--radius-sm);
            font-size: 0.9375rem;
            font-weight: 500;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: var(--transition);
            font-family: inherit;
        }

        .btn-primary {
            background: var(--color-accent);
            color: white;
        }

        .btn-primary:hover {
            background: var(--color-accent-hover);
        }

        .btn-secondary {
            background: var(--color-bg);
            color: var(--color-text-primary);
            border: 1px solid var(--color-border);
        }

        .btn-secondary:hover {
            background: rgba(0, 0, 0, 0.03);
        }

        .btn-warning {
            background: var(--color-warning);
            color: white;
        }

        .btn-warning:hover {
            background: #E68900;
        }

        .btn-danger {
            background: var(--color-danger);
            color: white;
        }

        .btn-danger:hover {
            background: #E6342A;
        }

        .btn-sm {
            flex: 1;
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
        }

        .alert {
            padding: 1rem 1.25rem;
            border-radius: var(--radius-md);
            margin-bottom: 2rem;
            font-size: 0.9375rem;
        }

        .alert-success {
            background: rgba(52, 199, 89, 0.1);
            color: #248A3D;
            border: 1px solid rgba(52, 199, 89, 0.2);
        }

        .alert-danger {
            background: rgba(255, 59, 48, 0.1);
            color: #D70015;
            border: 1px solid rgba(255, 59, 48, 0.2);
        }

        .form-container {
            max-width: 600px;
        }

        .form-card {
            background: var(--color-surface);
            border-radius: var(--radius-lg);
            padding: 2rem;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--color-border);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            font-size: 0.9375rem;
            font-weight: 500;
            color: var(--color-text-primary);
            margin-bottom: 0.5rem;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid var(--color-border);
            border-radius: var(--radius-sm);
            font-size: 1rem;
            font-family: inherit;
            background: var(--color-surface);
            color: var(--color-text-primary);
            transition: var(--transition);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--color-accent);
            box-shadow: 0 0 0 3px rgba(45, 95, 63, 0.1);
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg width='12' height='8' viewBox='0 0 12 8' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1 1.5L6 6.5L11 1.5' stroke='%236E6E73' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            padding-right: 3rem;
        }

        .form-error {
            color: var(--color-danger);
            font-size: 0.875rem;
            margin-top: 0.5rem;
        }

        .form-actions {
            display: flex;
            gap: 0.75rem;
            margin-top: 2rem;
        }

        .detail-container {
            max-width: 800px;
        }

        .detail-card {
            background: var(--color-surface);
            border-radius: var(--radius-lg);
            padding: 2.5rem;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--color-border);
        }

        .detail-image {
            width: 100%;
            max-height: 400px;
            object-fit: cover;
            border-radius: var(--radius-md);
            margin-bottom: 2rem;
        }

        .detail-section {
            margin-bottom: 2rem;
        }

        .detail-label {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--color-text-secondary);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.5rem;
        }

        .detail-value {
            font-size: 1rem;
            color: var(--color-text-primary);
            line-height: 1.6;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--color-accent);
            text-decoration: none;
            font-size: 0.9375rem;
            font-weight: 500;
            margin-bottom: 1.5rem;
        }

        .back-link:hover {
            color: var(--color-accent-hover);
        }

        .footer {
            background: var(--color-surface);
            border-top: 1px solid var(--color-border);
            padding: 3rem 2rem;
            text-align: center;
            margin-top: 4rem;
        }

        .footer p {
            color: var(--color-text-secondary);
            font-size: 0.875rem;
            margin: 0.5rem 0;
        }

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
        }

        .empty-state-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.3;
        }

        .empty-state-text {
            color: var(--color-text-secondary);
            font-size: 1.125rem;
            margin-bottom: 1.5rem;
        }

        @media (max-width: 768px) {
            h1 {
                font-size: 2rem;
            }

            .section-title {
                font-size: 1.5rem;
            }

            .navbar-menu {
                gap: 0.25rem;
            }

            .navbar-menu a {
                padding: 0.5rem 0.75rem;
                font-size: 0.875rem;
            }

            .grid {
                grid-template-columns: 1fr;
            }

            .container {
                padding: 2rem 1rem;
            }

            .form-card,
            .detail-card {
                padding: 1.5rem;
            }

            .form-actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }

            .navbar-content {
                flex-direction: column;
                gap: 1rem;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-content">
            <div class="navbar-left">
                <a href="{{ route('home') }}" class="navbar-brand">Portfolio</a>
                <ul class="navbar-menu">
                    <li><a href="{{ route('projects.index') }}">Projets</a></li>
                    <li><a href="{{ route('competences.index') }}">Compétences</a></li>
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <li><a href="{{ route('nouveau') }}">Nouveau</a></li>
                        @endif
                    @endauth
                </ul>
            </div>
            <div class="navbar-right">
                @auth
                    <span class="user-badge {{ auth()->user()->role === 'admin' ? 'admin' : '' }}">
                        {{ auth()->user()->name }} ({{ auth()->user()->role === 'admin' ? 'Admin' : 'Utilisateur' }})
                    </span>
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-secondary" style="padding: 0.5rem 1rem; font-size: 0.875rem;">
                            Déconnexion
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-secondary" style="padding: 0.5rem 1rem; font-size: 0.875rem;">
                        Connexion
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </div>

    <footer class="footer">
        <p>Portfolio 2026</p>
        <p>LPTI DAR</p>
    </footer>
</body>
</html>