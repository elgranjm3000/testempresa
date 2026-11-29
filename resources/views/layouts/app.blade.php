<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Biblioteca')</title>
    <style>
        :root {
            --bg: #f7f7f5;
            --surface: #ffffff;
            --text: #171717;
            --muted: #737373;
            --border: #e5e5e5;
            --border-strong: #d4d4d4;
            --accent: #171717;
            --accent-text: #ffffff;
            --focus: #2563eb;
            --danger: #b91c1c;
            --success: #047857;
            --success-bg: #ecfdf5;
            --success-border: #a7f3d0;
            --error-bg: #fef2f2;
            --error-border: #fecaca;
            --row-hover: #fafafa;
            --badge-bg: #f5f5f4;
            --shadow: 0 1px 2px rgba(0, 0, 0, .04);
        }

        @media (prefers-color-scheme: dark) {
            :root {
                --bg: #0c0c0e;
                --surface: #141417;
                --text: #f4f4f5;
                --muted: #a1a1aa;
                --border: #26262a;
                --border-strong: #3a3a40;
                --accent: #f4f4f5;
                --accent-text: #0c0c0e;
                --focus: #60a5fa;
                --danger: #f87171;
                --success: #6ee7b7;
                --success-bg: rgba(16, 185, 129, .10);
                --success-border: rgba(16, 185, 129, .35);
                --error-bg: rgba(239, 68, 68, .10);
                --error-border: rgba(239, 68, 68, .35);
                --row-hover: #18181c;
                --badge-bg: #1c1c21;
                --shadow: none;
            }
        }

        *, *::before, *::after { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            font-size: 15px;
            line-height: 1.55;
            -webkit-font-smoothing: antialiased;
        }

        a { color: inherit; }

        .container { width: 100%; max-width: 1040px; margin: 0 auto; padding: 0 24px; }

        .site-header { border-bottom: 1px solid var(--border); }
        .header-inner { display: flex; align-items: center; justify-content: space-between; gap: 24px; height: 64px; }
        .brand { display: inline-flex; align-items: center; gap: 10px; font-weight: 600; letter-spacing: -.01em; text-decoration: none; }
        .brand-mark { width: 10px; height: 10px; border-radius: 3px; background: var(--accent); }
        .site-nav { display: flex; align-items: center; gap: 4px; }
        .nav-link { padding: 6px 10px; border-radius: 7px; font-size: 14px; color: var(--muted); text-decoration: none; transition: color .15s, background .15s; }
        .nav-link:hover { color: var(--text); background: var(--badge-bg); }
        .nav-link.is-active { color: var(--text); font-weight: 500; }

        .main { padding: 40px 0 64px; }

        .page-head { display: flex; align-items: flex-end; justify-content: space-between; gap: 20px; flex-wrap: wrap; margin-bottom: 28px; }
        .page-head h1 { margin: 0; font-size: 28px; font-weight: 600; letter-spacing: -.025em; line-height: 1.2; }
        .page-subtitle { margin: 6px 0 0; color: var(--muted); font-size: 14px; }
        .page-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }

        .back-link { display: inline-block; margin-bottom: 14px; font-size: 13px; color: var(--muted); text-decoration: none; }
        .back-link:hover { color: var(--text); }

        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 6px;
            padding: 8px 14px; border: 1px solid transparent; border-radius: 8px;
            font: inherit; font-size: 14px; font-weight: 500; line-height: 1.2;
            text-decoration: none; cursor: pointer;
            transition: background .15s, border-color .15s, color .15s, opacity .15s;
        }
        .btn:focus-visible { outline: 2px solid var(--focus); outline-offset: 2px; }
        .btn-primary { background: var(--accent); color: var(--accent-text); }
        .btn-primary:hover { opacity: .88; }
        .btn-secondary { background: transparent; color: var(--text); border-color: var(--border-strong); }
        .btn-secondary:hover { background: var(--badge-bg); }
        .btn-danger { background: transparent; color: var(--danger); border-color: transparent; }
        .btn-danger:hover { background: var(--error-bg); }
        .btn-sm { padding: 5px 10px; font-size: 13px; }

        .toolbar { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 16px; }
        .toolbar .select { width: auto; min-width: 220px; }
        .clear-filter { font-size: 13px; color: var(--muted); text-decoration: none; }
        .clear-filter:hover { color: var(--text); text-decoration: underline; text-underline-offset: 3px; }

        .table-wrap { border: 1px solid var(--border); border-radius: 12px; background: var(--surface); overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        thead th {
            padding: 11px 18px; border-bottom: 1px solid var(--border); text-align: left;
            font-size: 11px; font-weight: 600; letter-spacing: .06em; text-transform: uppercase;
            color: var(--muted); white-space: nowrap;
        }
        tbody td { padding: 14px 18px; border-bottom: 1px solid var(--border); vertical-align: middle; }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover { background: var(--row-hover); }
        .cell-strong { font-weight: 500; }
        .cell-muted { color: var(--muted); }
        .clamp { display: block; max-width: 260px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .badge {
            display: inline-block; padding: 2px 9px; border: 1px solid var(--border);
            border-radius: 999px; background: var(--badge-bg); color: var(--muted);
            font-size: 12px; white-space: nowrap;
        }
        .th-actions, .cell-actions { text-align: right; white-space: nowrap; }
        .actions { display: inline-flex; align-items: center; gap: 6px; }
        .inline-form { display: inline; }
        .empty { padding: 40px 18px; text-align: center; color: var(--muted); }

        .card { background: var(--surface); border: 1px solid var(--border); border-radius: 12px; padding: 26px; box-shadow: var(--shadow); }
        .form { max-width: 560px; }
        .form-card { max-width: 560px; margin-bottom: 32px; }
        .field { margin-bottom: 18px; }
        .field-last { margin-bottom: 0; }
        .field label { display: block; margin-bottom: 6px; font-size: 13px; font-weight: 500; }
        .req { color: var(--muted); font-weight: 400; }

        .input, .select, .textarea {
            width: 100%; padding: 9px 12px; border: 1px solid var(--border-strong); border-radius: 8px;
            background: var(--surface); color: var(--text); font: inherit; font-size: 14px;
            transition: border-color .15s, box-shadow .15s;
        }
        .textarea { resize: vertical; min-height: 96px; }
        .input:focus-visible, .select:focus-visible, .textarea:focus-visible {
            outline: 2px solid var(--focus); outline-offset: 1px; border-color: var(--focus);
        }
        .input-invalid { border-color: var(--danger); }
        .field-error { margin: 6px 0 0; font-size: 12px; color: var(--danger); }

        .inline-field { display: flex; align-items: flex-start; gap: 10px; }
        .inline-field .input { flex: 1; }

        .form-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; margin-top: 24px; }

        .alert { padding: 12px 15px; border: 1px solid; border-radius: 10px; margin-bottom: 22px; font-size: 14px; }
        .alert-success { background: var(--success-bg); border-color: var(--success-border); color: var(--success); }
        .alert-error { background: var(--error-bg); border-color: var(--error-border); color: var(--danger); }
        .alert-error ul { margin: 0; padding-left: 18px; }
        .alert-error li + li { margin-top: 4px; }

        .section-title { margin: 0 0 14px; font-size: 15px; font-weight: 600; letter-spacing: -.01em; }
        .count { color: var(--muted); font-weight: 400; }

        .site-footer { border-top: 1px solid var(--border); padding: 22px 0 28px; }
        .footer-inner { display: flex; align-items: center; justify-content: space-between; gap: 16px; font-size: 13px; color: var(--muted); }

        .sr-only {
            position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px;
            overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; border: 0;
        }

        @media (max-width: 720px) {
            .container { padding: 0 18px; }
            .main { padding: 28px 0 48px; }
            .page-head h1 { font-size: 24px; }
            .col-desc { display: none; }
            .card { padding: 20px; }
            .inline-field { flex-direction: column; align-items: stretch; }
        }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a href="{{ route('books.index') }}" class="brand">
                <span class="brand-mark" aria-hidden="true"></span>
                <span>Biblioteca</span>
            </a>

            <nav class="site-nav" aria-label="Principal">
                <a href="{{ route('books.index') }}"
                   class="nav-link {{ request()->routeIs('books.*') ? 'is-active' : '' }}"
                   @if (request()->routeIs('books.*')) aria-current="page" @endif>Libros</a>
                <a href="{{ route('categories.index') }}"
                   class="nav-link {{ request()->routeIs('categories.*') ? 'is-active' : '' }}"
                   @if (request()->routeIs('categories.*')) aria-current="page" @endif>Categorías</a>
            </nav>
        </div>
    </header>

    <main class="container main">
        @if (session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <span>Biblioteca</span>
            <span>Laravel · {{ date('Y') }}</span>
        </div>
    </footer>
</body>
</html>
