<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Centro de Cómputo</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-primary: #f8fafc;
            --bg-secondary: #ffffff;
            --bg-tertiary: #f1f5f9;
            --accent-primary: #2563eb;
            --accent-secondary: #3b82f6;
            --accent-hover: #1d4ed8;
            --text-primary: #0f172a;
            --text-secondary: #475569;
            --text-muted: #94a3b8;
            --border-color: #cbd5e1;
            
            --color-success: #15803d;
            --color-success-bg: #d1fae5;
            --color-info: #1d4ed8;
            --color-info-bg: #dbeafe;
            --color-warning: #b45309;
            --color-warning-bg: #fef3c7;
            --color-danger: #b91c1c;
            --color-danger-bg: #fee2e2;
            
            --border-radius: 8px;
            --transition-smooth: all 0.2s ease-in-out;
            --shadow-card: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px -1px rgba(0, 0, 0, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Outfit', sans-serif;
        }

        body {
            background-color: var(--bg-primary);
            color: var(--text-primary);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Top Navigation Navbar */
        .navbar {
            background-color: var(--bg-secondary);
            border-bottom: 1px solid var(--border-color);
            padding: 0 2rem;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
        }

        .brand-logo {
            width: 34px;
            height: 34px;
            background-color: var(--accent-primary);
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 1.15rem;
            color: white;
        }

        .brand-name {
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .navbar-menu {
            list-style: none;
            display: flex;
            gap: 1.5rem;
            align-items: center;
        }

        .menu-link {
            color: var(--text-secondary);
            text-decoration: none;
            font-weight: 500;
            padding: 0.5rem 0.75rem;
            border-radius: var(--border-radius);
            transition: var(--transition-smooth);
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .menu-link:hover {
            color: var(--accent-primary);
            background-color: var(--bg-tertiary);
        }

        .menu-link.active {
            color: var(--accent-primary);
            background-color: var(--color-info-bg);
            font-weight: 600;
        }

        /* Layout Container */
        .main-container {
            max-width: 1200px;
            width: 100%;
            margin: 2rem auto;
            padding: 0 1.5rem;
            flex-grow: 1;
        }

        /* Page Headers */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .page-header-title h1 {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .page-header-title p {
            color: var(--text-secondary);
            font-size: 0.9rem;
            margin-top: 0.2rem;
        }

        /* Action Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.5rem 1rem;
            border-radius: var(--border-radius);
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            transition: var(--transition-smooth);
            border: 1px solid transparent;
            font-size: 0.9rem;
        }

        .btn-primary {
            background-color: var(--accent-primary);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--accent-hover);
        }

        .btn-secondary {
            background-color: var(--bg-secondary);
            border-color: var(--border-color);
            color: var(--text-secondary);
        }

        .btn-secondary:hover {
            background-color: var(--bg-tertiary);
            color: var(--text-primary);
        }

        .btn-danger {
            background-color: #ef4444;
            color: white;
        }

        .btn-danger:hover {
            background-color: #dc2626;
        }

        /* Cards Layout */
        .card {
            background-color: var(--bg-secondary);
            border-radius: var(--border-radius);
            padding: 1.5rem;
            border: 1px solid var(--border-color);
            box-shadow: var(--shadow-card);
            margin-bottom: 1.5rem;
        }

        /* Alerts and Flash Notifications */
        .alert {
            padding: 0.75rem 1rem;
            border-radius: var(--border-radius);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-weight: 500;
            font-size: 0.9rem;
            border: 1px solid transparent;
        }

        .alert-success {
            background-color: var(--color-success-bg);
            color: var(--color-success);
            border-color: #bbf7d0;
        }

        .alert-danger {
            background-color: var(--color-danger-bg);
            color: var(--color-danger);
            border-color: #fecaca;
        }

        .alert-close {
            background: none;
            border: none;
            color: inherit;
            cursor: pointer;
            font-size: 1.1rem;
            opacity: 0.7;
            font-weight: bold;
        }

        .alert-close:hover {
            opacity: 1;
        }

        /* Data Tables */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius);
            background-color: var(--bg-secondary);
        }

        .custom-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .custom-table th {
            background-color: var(--bg-tertiary);
            padding: 0.75rem 1rem;
            font-weight: 600;
            color: var(--text-secondary);
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid var(--border-color);
        }

        .custom-table td {
            padding: 0.85rem 1rem;
            border-bottom: 1px solid #e2e8f0;
            color: var(--text-primary);
            font-size: 0.9rem;
            vertical-align: middle;
        }

        .custom-table tr:last-child td {
            border-bottom: none;
        }

        .custom-table tr:hover td {
            background-color: var(--bg-primary);
        }

        /* Status Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-disponible {
            background-color: var(--color-success-bg);
            color: var(--color-success);
        }

        .badge-en-uso {
            background-color: var(--color-info-bg);
            color: var(--color-info);
        }

        .badge-mantenimiento {
            background-color: var(--color-warning-bg);
            color: var(--color-warning);
        }

        .badge-baja {
            background-color: var(--color-danger-bg);
            color: var(--color-danger);
        }

        /* Form Styling */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }

        .form-grid-full {
            grid-column: span 2;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
            margin-bottom: 1rem;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            color: var(--text-secondary);
        }

        .form-control {
            background-color: var(--bg-secondary);
            border: 1px solid var(--border-color);
            border-radius: 6px;
            padding: 0.5rem 0.75rem;
            color: var(--text-primary);
            font-size: 0.9rem;
            transition: var(--transition-smooth);
            width: 100%;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--accent-primary);
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.15);
        }

        .form-control::placeholder {
            color: var(--text-muted);
        }

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }

        .invalid-feedback {
            color: var(--color-danger);
            font-size: 0.75rem;
            font-weight: 500;
            margin-top: 0.15rem;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 0.75rem;
            margin-top: 1.5rem;
            border-top: 1px solid #e2e8f0;
            padding-top: 1rem;
        }

        /* Action Icons */
        .actions-cell {
            display: flex;
            gap: 0.4rem;
            align-items: center;
        }

        .btn-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            border-radius: 4px;
            color: var(--text-secondary);
            text-decoration: none;
            transition: var(--transition-smooth);
            border: 1px solid var(--border-color);
            background-color: var(--bg-secondary);
            cursor: pointer;
            font-size: 0.8rem;
        }

        .btn-icon:hover {
            background-color: var(--bg-tertiary);
            color: var(--text-primary);
        }

        .btn-icon-view:hover {
            border-color: var(--accent-secondary);
            color: var(--accent-primary);
            background-color: var(--color-info-bg);
        }

        .btn-icon-edit:hover {
            border-color: #d97706;
            color: var(--color-warning);
            background-color: var(--color-warning-bg);
        }

        .btn-icon-delete:hover {
            border-color: #dc2626;
            color: var(--color-danger);
            background-color: var(--color-danger-bg);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .navbar {
                padding: 0 1rem;
                flex-direction: column;
                height: auto;
                padding-bottom: 1rem;
                gap: 0.5rem;
            }
            .navbar-menu {
                width: 100%;
                justify-content: center;
                gap: 0.5rem;
            }
            .form-grid {
                grid-template-columns: 1fr;
            }
            .form-grid-full {
                grid-column: span 1;
            }
        }
    </style>
</head>
<body>
    
    <!-- Top Navbar -->
    <nav class="navbar">
        <a href="{{ route('dashboard') }}" class="navbar-brand">
            
            <span class="brand-name">Inventario Centro de Cómputo</span>
        </a>
        
        <ul class="navbar-menu">
            <li>
                <a href="{{ route('dashboard') }}" class="menu-link {{ Request::routeIs('dashboard') ? 'active' : '' }}">
                     Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('equipos.index') }}" class="menu-link {{ Request::routeIs('equipos.*') ? 'active' : '' }}">
                    Equipos
                </a>
            </li>
            <li>
                <a href="{{ route('ubicaciones.index') }}" class="menu-link {{ Request::routeIs('ubicaciones.*') ? 'active' : '' }}">
                     Ubicaciones
                </a>
            </li>
            <li>
                <a href="{{ route('mantenimientos.index') }}" class="menu-link {{ Request::routeIs('mantenimientos.*') ? 'active' : '' }}">
                     Mantenimientos
                </a>
            </li>
        </ul>
    </nav>

    <!-- Main Container -->
    <main class="main-container">
        
        <!-- Flash Alert Messages -->
        @if(session('success'))
            <div class="alert alert-success">
                <span>✅ &nbsp; {{ session('success') }}</span>
                <button class="alert-close" onclick="this.parentElement.remove()">&times;</button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                <span>❌ &nbsp; {{ session('error') }}</span>
                <button class="alert-close" onclick="this.parentElement.remove()">&times;</button>
            </div>
        @endif

        <!-- Dynamic Page Headers -->
        <div class="page-header">
            <div class="page-header-title">
                <h1>@yield('header_title')</h1>
                <p>@yield('header_subtitle')</p>
            </div>
            <div>
                @yield('header_actions')
            </div>
        </div>

        <!-- Dynamic Content -->
        @yield('content')
        
    </main>

</body>
</html>
