<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Quiz Builder AI')</title>
    <style>
        :root {
            --bg: #f3f6fb;
            --card: #ffffff;
            --line: #e0e7f2;
            --text: #1f2937;
            --muted: #6b7280;
            --primary: #365cf5;
            --primary-dark: #2746c2;
            --success: #059669;
        }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Inter, Arial, sans-serif; background: var(--bg); color: var(--text); }
        .shell { display: grid; grid-template-columns: 260px 1fr; min-height: 100vh; }
        .sidebar { background: #111827; color: #fff; padding: 24px 18px; }
        .brand { font-weight: 800; font-size: 20px; margin-bottom: 24px; }
        .nav-link { display: block; color: #c7d2fe; text-decoration: none; padding: 10px 12px; border-radius: 8px; margin-bottom: 6px; }
        .nav-link:hover, .nav-link.active { background: #1f2937; color: #fff; }
        .main { padding: 24px; }
        .topbar { background: var(--card); border: 1px solid var(--line); border-radius: 12px; padding: 14px 18px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }
        .page-title { margin: 0; font-size: 20px; }
        .card { background: var(--card); border: 1px solid var(--line); border-radius: 12px; padding: 18px; }
        .grid { display: grid; gap: 16px; }
        .grid-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .grid-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .stat-value { font-size: 32px; font-weight: 800; margin: 6px 0; }
        .muted { color: var(--muted); font-size: 14px; }
        label { display: block; font-weight: 600; margin: 10px 0 6px; }
        input, select, textarea { width: 100%; border: 1px solid #cbd5e1; border-radius: 10px; padding: 10px; font-size: 14px; }
        textarea { min-height: 100px; }
        .btn { border: 0; border-radius: 10px; padding: 10px 14px; cursor: pointer; font-weight: 600; }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-light { background: #eff6ff; color: #1e3a8a; }
        .actions { display: flex; gap: 8px; margin-top: 14px; flex-wrap: wrap; }
        .badge { display: inline-block; background: #e0e7ff; color: #3730a3; border-radius: 999px; padding: 4px 10px; font-size: 12px; font-weight: 700; }
        .list { padding-left: 16px; margin: 10px 0 0; }
        .question-box { border: 1px dashed #bfdbfe; border-radius: 10px; padding: 12px; margin-top: 10px; background: #f8fbff; }
        .alert { background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 10px 12px; border-radius: 8px; margin-bottom: 12px; }
        @media (max-width: 960px) {
            .shell { grid-template-columns: 1fr; }
            .sidebar { padding: 14px; }
            .grid-2, .grid-3 { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<div class="shell">
    <aside class="sidebar">
        <div class="brand">Quiz Builder AI</div>
        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
        <a class="nav-link {{ request()->routeIs('quiz-builder.index') ? 'active' : '' }}" href="{{ route('quiz-builder.index') }}">Buat Soal</a>
    </aside>
    <main class="main">
        <div class="topbar">
            <h1 class="page-title">@yield('page_title', 'Dashboard')</h1>
            <span class="badge">Laravel + AI</span>
        </div>
        @yield('content')
    </main>
</div>
@stack('scripts')
</body>
</html>
