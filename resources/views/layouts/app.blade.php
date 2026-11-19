<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Gestor de Archivos')</title>
    <style>
        /* ── Reset y base ── */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: #f0f2f5;
            color: #1a1a2e;
            min-height: 100vh;
        }

        /* ── Navegación ── */
        nav {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 0 2rem;
            display: flex;
            align-items: center;
            gap: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,.15);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        nav .brand {
            font-size: 1.3rem;
            font-weight: 700;
            color: #fff;
            text-decoration: none;
            padding: 1rem 0;
            letter-spacing: .5px;
        }
        nav .links { display: flex; gap: .25rem; }
        nav .links a {
            color: rgba(255,255,255,.85);
            text-decoration: none;
            padding: .6rem 1.2rem;
            border-radius: 8px;
            font-weight: 500;
            transition: all .2s;
        }
        nav .links a:hover,
        nav .links a.active {
            background: rgba(255,255,255,.2);
            color: #fff;
        }

        /* ── Contenedor ── */
        .container {
            max-width: 1100px;
            margin: 2rem auto;
            padding: 0 1.5rem;
        }

        /* ── Alertas ── */
        .alert {
            padding: 1rem 1.25rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: .5rem;
        }
        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #6ee7b7;
        }
        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }

        /* ── Formulario de subida ── */
        .upload-card {
            background: #fff;
            border-radius: 14px;
            padding: 1.5rem 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 1px 4px rgba(0,0,0,.06);
        }
        .upload-card h2 {
            font-size: 1.1rem;
            margin-bottom: 1rem;
            color: #374151;
        }
        .form-row {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            align-items: flex-end;
        }
        .form-group {
            display: flex;
            flex-direction: column;
            gap: .35rem;
            flex: 1;
            min-width: 180px;
        }
        .form-group label {
            font-size: .85rem;
            font-weight: 600;
            color: #6b7280;
        }
        .form-group input[type="text"],
        .form-group input[type="file"] {
            padding: .55rem .75rem;
            border: 1.5px solid #d1d5db;
            border-radius: 8px;
            font-size: .9rem;
            transition: border .2s;
        }
        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102,126,234,.15);
        }

        /* ── Botones ── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            padding: .55rem 1.2rem;
            border: none;
            border-radius: 8px;
            font-size: .88rem;
            font-weight: 600;
            cursor: pointer;
            transition: all .2s;
            text-decoration: none;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: #fff;
        }
        .btn-primary:hover { opacity: .9; transform: translateY(-1px); }
        .btn-warning {
            background: #fbbf24;
            color: #78350f;
        }
        .btn-warning:hover { background: #f59e0b; }
        .btn-danger {
            background: #ef4444;
            color: #fff;
        }
        .btn-danger:hover { background: #dc2626; }
        .btn-sm { padding: .4rem .8rem; font-size: .8rem; }

        /* ── Errores de validación ── */
        .validation-errors {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 10px;
            padding: 1rem 1.25rem;
            margin-bottom: 1.5rem;
        }
        .validation-errors ul {
            list-style: none;
            padding: 0;
        }
        .validation-errors li {
            color: #dc2626;
            font-size: .88rem;
            padding: .15rem 0;
        }

        /* ── Galería de fotos ── */
        .photo-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
        }
        .photo-card {
            background: #fff;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 1px 4px rgba(0,0,0,.06);
            transition: transform .2s, box-shadow .2s;
        }
        .photo-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0,0,0,.1);
        }
        .photo-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .photo-card .card-body {
            padding: 1rem 1.25rem;
        }
        .photo-card .card-body h3 {
            font-size: 1rem;
            margin-bottom: .75rem;
            color: #1f2937;
        }

        /* ── Formulario de edición inline ── */
        .edit-form {
            background: #f9fafb;
            border-top: 1px solid #e5e7eb;
            padding: 1rem 1.25rem;
        }
        .edit-form .form-group { margin-bottom: .5rem; }
        .edit-form .form-group input { width: 100%; }

        .card-actions {
            display: flex;
            gap: .5rem;
            align-items: center;
            flex-wrap: wrap;
        }

        /* ── Tabla de documentos ── */
        .doc-table {
            width: 100%;
            background: #fff;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 1px 4px rgba(0,0,0,.06);
            border-collapse: collapse;
        }
        .doc-table th {
            background: #f9fafb;
            text-align: left;
            padding: .85rem 1.25rem;
            font-size: .82rem;
            font-weight: 700;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: .5px;
            border-bottom: 2px solid #e5e7eb;
        }
        .doc-table td {
            padding: .85rem 1.25rem;
            border-bottom: 1px solid #f3f4f6;
            vertical-align: middle;
        }
        .doc-table tr:last-child td { border-bottom: none; }
        .doc-table tr:hover td { background: #f9fafb; }
        .doc-link {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }
        .doc-link:hover { text-decoration: underline; }

        /* ── Empty state ── */
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #9ca3af;
        }
        .empty-state .icon { font-size: 3rem; margin-bottom: 1rem; }
        .empty-state p { font-size: 1.05rem; }

        /* ── Responsive ── */
        @media (max-width: 600px) {
            nav { padding: 0 1rem; gap: 1rem; flex-wrap: wrap; }
            .form-row { flex-direction: column; }
            .photo-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    {{-- ── Navegación ── --}}
    <nav>
        <a href="/" class="brand">☁️ CloudFiles</a>
        <div class="links">
            <a href="{{ route('photos.index') }}" class="{{ request()->routeIs('photos.*') ? 'active' : '' }}">📷 Fotos</a>
            <a href="{{ route('docs.index') }}" class="{{ request()->routeIs('docs.*') ? 'active' : '' }}">📄 Documentos</a>
        </div>
    </nav>

    {{-- ── Contenido ── --}}
    <div class="container">
        {{-- Mensajes flash --}}
        @if(session('success'))
            <div class="alert alert-success">✅ {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">❌ {{ session('error') }}</div>
        @endif

        {{-- Errores de validación --}}
        @if($errors->any())
            <div class="validation-errors">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>⚠️ {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>
