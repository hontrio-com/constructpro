<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} — {{ $title ?? 'Dashboard' }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --black: #09090b;
            --gray-950: #0f0f10;
            --gray-900: #18181b;
            --gray-800: #27272a;
            --gray-700: #3f3f46;
            --gray-600: #52525b;
            --gray-500: #71717a;
            --gray-400: #a1a1aa;
            --gray-300: #d4d4d8;
            --gray-200: #e4e4e7;
            --gray-100: #f4f4f5;
            --gray-50:  #fafafa;
            --white:    #ffffff;
            --sidebar-w: 220px;
        }
        body {
            font-family: 'Inter', -apple-system, sans-serif;
            background: var(--gray-50);
            color: var(--gray-900);
            font-size: 13.5px;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        /* ── SIDEBAR ── */
        .sidebar {
            position: fixed; top: 0; left: 0; bottom: 0;
            width: var(--sidebar-w);
            background: var(--white);
            border-right: 1px solid var(--gray-200);
            display: flex; flex-direction: column;
            z-index: 50;
        }
        .sidebar-logo {
            height: 56px;
            display: flex; align-items: center;
            padding: 0 18px;
            border-bottom: 1px solid var(--gray-100);
            gap: 10px;
        }
        .logo-icon {
            width: 28px; height: 28px;
            background: var(--black);
            border-radius: 7px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .logo-icon svg { width: 14px; height: 14px; fill: white; }
        .logo-name {
            font-size: 14px; font-weight: 700;
            letter-spacing: -0.3px;
            color: var(--gray-900);
        }

        .sidebar-tenant {
            margin: 10px 12px;
            padding: 8px 10px;
            background: var(--gray-50);
            border: 1px solid var(--gray-200);
            border-radius: 8px;
            display: flex; align-items: center; gap: 8px;
        }
        .tenant-dot {
            width: 6px; height: 6px; border-radius: 50%;
            background: #22c55e; flex-shrink: 0;
        }
        .tenant-name {
            font-size: 11.5px; font-weight: 600;
            color: var(--gray-700);
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }

        .sidebar-nav { flex: 1; padding: 8px 8px; overflow-y: auto; }
        .nav-group { margin-bottom: 4px; }
        .nav-group-label {
            font-size: 10.5px; font-weight: 600;
            color: var(--gray-400);
            text-transform: uppercase; letter-spacing: 0.7px;
            padding: 10px 10px 4px;
        }
        .nav-item {
            display: flex; align-items: center; gap: 9px;
            padding: 7px 10px;
            border-radius: 7px;
            color: var(--gray-600);
            font-size: 13px; font-weight: 500;
            cursor: pointer; text-decoration: none;
            transition: background 0.1s, color 0.1s;
            margin-bottom: 1px;
        }
        .nav-item:hover { background: var(--gray-100); color: var(--gray-900); }
        .nav-item.active {
            background: var(--gray-900); color: var(--white);
        }
        .nav-item .nav-icon {
            width: 16px; height: 16px; flex-shrink: 0; opacity: 0.7;
        }
        .nav-item.active .nav-icon { opacity: 1; }
        .nav-badge {
            margin-left: auto;
            background: #ef4444; color: white;
            font-size: 10px; font-weight: 700;
            border-radius: 9px; padding: 1px 5px;
            line-height: 1.4;
        }

        .sidebar-footer {
            padding: 10px 10px;
            border-top: 1px solid var(--gray-100);
        }
        .user-card {
            display: flex; align-items: center; gap: 9px;
            padding: 8px 10px; border-radius: 8px;
            cursor: pointer; transition: background 0.1s;
        }
        .user-card:hover { background: var(--gray-100); }
        .user-avatar {
            width: 30px; height: 30px; border-radius: 7px;
            background: var(--gray-900);
            display: flex; align-items: center; justify-content: center;
            font-size: 11px; font-weight: 700; color: white;
            flex-shrink: 0;
        }
        .user-name { font-size: 12.5px; font-weight: 600; color: var(--gray-800); }
        .user-role { font-size: 11px; color: var(--gray-400); }

        /* ── MAIN ── */
        .main { margin-left: var(--sidebar-w); min-height: 100vh; display: flex; flex-direction: column; }

        /* ── TOPBAR ── */
        .topbar {
            height: 56px;
            background: var(--white);
            border-bottom: 1px solid var(--gray-200);
            display: flex; align-items: center;
            padding: 0 24px;
            position: sticky; top: 0; z-index: 40;
            gap: 12px;
        }
        .topbar-title {
            font-size: 14px; font-weight: 600;
            color: var(--gray-900);
            flex: 1;
        }
        .topbar-actions { display: flex; align-items: center; gap: 8px; }
        .btn {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 7px 14px; border-radius: 7px;
            font-size: 13px; font-weight: 500;
            cursor: pointer; border: none;
            font-family: inherit; text-decoration: none;
            transition: all 0.15s;
            white-space: nowrap;
        }
        .btn-primary {
            background: var(--gray-900); color: white;
        }
        .btn-primary:hover { background: var(--gray-700); }
        .btn-secondary {
            background: var(--white); color: var(--gray-700);
            border: 1px solid var(--gray-200);
        }
        .btn-secondary:hover { background: var(--gray-50); }
        .btn-sm { padding: 5px 10px; font-size: 12px; }
        .btn-icon {
            width: 32px; height: 32px; padding: 0;
            display: flex; align-items: center; justify-content: center;
            background: var(--white); border: 1px solid var(--gray-200);
            border-radius: 7px; cursor: pointer;
            transition: background 0.1s;
        }
        .btn-icon:hover { background: var(--gray-50); }

        /* ── CONTENT ── */
        .content { padding: 24px; flex: 1; }

        /* ── CARDS ── */
        .card {
            background: var(--white);
            border: 1px solid var(--gray-200);
            border-radius: 10px;
            overflow: hidden;
        }
        .card-header {
            padding: 14px 18px;
            border-bottom: 1px solid var(--gray-100);
            display: flex; align-items: center; justify-content: space-between;
        }
        .card-title {
            font-size: 13.5px; font-weight: 600; color: var(--gray-900);
        }
        .card-body { padding: 18px; }

        /* ── STATS ── */
        .stats-grid {
            display: grid; grid-template-columns: repeat(4, 1fr);
            gap: 12px; margin-bottom: 20px;
        }
        .stat-card {
            background: var(--white);
            border: 1px solid var(--gray-200);
            border-radius: 10px;
            padding: 18px;
        }
        .stat-label {
            font-size: 11.5px; font-weight: 500;
            color: var(--gray-500);
            text-transform: uppercase; letter-spacing: 0.5px;
            margin-bottom: 8px;
        }
        .stat-value {
            font-size: 28px; font-weight: 700;
            color: var(--gray-900); letter-spacing: -0.5px;
            line-height: 1;
        }
        .stat-sub {
            font-size: 11.5px; color: var(--gray-400);
            margin-top: 6px;
        }
        .stat-up { color: #16a34a; }
        .stat-down { color: #dc2626; }

        /* ── TABLE ── */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th {
            text-align: left; padding: 9px 16px;
            font-size: 11px; font-weight: 600;
            color: var(--gray-500);
            text-transform: uppercase; letter-spacing: 0.5px;
            border-bottom: 1px solid var(--gray-100);
            white-space: nowrap;
        }
        td {
            padding: 11px 16px;
            border-bottom: 1px solid var(--gray-100);
            color: var(--gray-700);
            font-size: 13px;
        }
        tr:last-child td { border-bottom: none; }
        tbody tr:hover td { background: var(--gray-50); }

        /* ── BADGES ── */
        .badge {
            display: inline-flex; align-items: center; gap: 4px;
            padding: 2px 8px; border-radius: 20px;
            font-size: 11px; font-weight: 600;
            white-space: nowrap;
        }
        .badge-green  { background: #f0fdf4; color: #16a34a; }
        .badge-red    { background: #fef2f2; color: #dc2626; }
        .badge-yellow { background: #fefce8; color: #ca8a04; }
        .badge-blue   { background: #eff6ff; color: #2563eb; }
        .badge-gray   { background: var(--gray-100); color: var(--gray-600); }
        .badge-black  { background: var(--gray-900); color: white; }

        /* ── FORMS ── */
        .form-group { margin-bottom: 16px; }
        .form-label {
            display: block; font-size: 12.5px; font-weight: 500;
            color: var(--gray-700); margin-bottom: 5px;
        }
        .form-input {
            width: 100%; padding: 8px 11px;
            background: var(--white);
            border: 1px solid var(--gray-300);
            border-radius: 7px;
            font-size: 13.5px; color: var(--gray-900);
            font-family: inherit;
            transition: border-color 0.15s, box-shadow 0.15s;
            outline: none;
        }
        .form-input:focus {
            border-color: var(--gray-900);
            box-shadow: 0 0 0 3px rgba(9,9,11,0.08);
        }
        .form-select { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2371717a' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 10px center; padding-right: 30px; }
        .form-error { font-size: 11.5px; color: #dc2626; margin-top: 4px; }

        /* ── GRID ── */
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px; }

        /* ── ALERTS ── */
        .alert {
            padding: 10px 14px; border-radius: 8px;
            font-size: 13px; margin-bottom: 16px;
            display: flex; align-items: flex-start; gap: 8px;
        }
        .alert-success { background: #f0fdf4; border: 1px solid #bbf7d0; color: #15803d; }
        .alert-error   { background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; }

        /* ── DIVIDER ── */
        .divider { height: 1px; background: var(--gray-100); margin: 20px 0; }

        /* ── EMPTY STATE ── */
        .empty-state {
            text-align: center; padding: 48px 24px;
            color: var(--gray-400);
        }
        .empty-state-icon { font-size: 32px; margin-bottom: 12px; }
        .empty-state-title { font-size: 14px; font-weight: 600; color: var(--gray-600); margin-bottom: 4px; }
        .empty-state-desc { font-size: 13px; }
    </style>
</head>
<body>

{{-- SIDEBAR --}}
<div class="sidebar">
    <div class="sidebar-logo">
        <div class="logo-icon">
            <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22" style="fill:none;stroke:white;stroke-width:2"/></svg>
        </div>
        <span class="logo-name">ConstructPro</span>
    </div>

    <div class="sidebar-tenant">
        <div class="tenant-dot"></div>
        <div class="tenant-name">{{ auth()->user()->name ?? 'Firmă' }}</div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-group">
            <div class="nav-group-label">General</div>
            <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
                Dashboard
            </a>
        </div>

        <div class="nav-group">
            <div class="nav-group-label">Resurse Umane</div>
            <a href="{{ route('employees.index') }}" class="nav-item {{ request()->routeIs('employees.*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>
                Angajați
            </a>
            <a href="{{ route('sites.index') }}" class="nav-item {{ request()->routeIs('sites.*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg>
                Șantiere
            </a>
            <a href="{{ route('leaves.index') }}" class="nav-item {{ request()->routeIs('leaves.*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                Concedii
            </a>
            <a href="{{ route('departments.index') }}" class="nav-item {{ request()->routeIs('departments.*') ? 'active' : '' }}">
    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18M3 7v1a3 3 0 006 0V7m0 1a3 3 0 006 0V7m0 1a3 3 0 006 0V7H3l2-4h14l2 4"/></svg>
    Departamente
</a>
<a href="{{ route('positions.index') }}" class="nav-item {{ request()->routeIs('positions.*') ? 'active' : '' }}">
    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v16"/></svg>
    Funcții
</a>
        </div>

        <div class="nav-group">
            <div class="nav-group-label">Pontaj</div>
            <a href="{{ route('timesheets.index') }}" class="nav-item {{ request()->routeIs('timesheets.index') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                Pontaj Zilnic
            </a>
            <a href="{{ route('timesheets.bulk') }}" class="nav-item {{ request()->routeIs('timesheets.bulk') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
                Pontaj Masă
            </a>
        </div>

        <div class="nav-group">
            <div class="nav-group-label">Documente</div>
            <a href="{{ route('documents.index') }}" class="nav-item {{ request()->routeIs('documents.*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                Toate Documentele
            </a>
        </div>

        <div class="nav-group">
            <div class="nav-group-label">Sistem</div>
            <a href="{{ route('reports.timesheet') }}" class="nav-item {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                Rapoarte
            </a>
            <a href="{{ route('settings.index') }}" class="nav-item {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.07 4.93l-1.41 1.41M4.93 4.93l1.41 1.41M12 2v2M12 20v2M20 12h2M2 12h2M19.07 19.07l-1.41-1.41M4.93 19.07l1.41-1.41"/></svg>
                Setări
            </a>
        </div>
    </nav>

    <div class="sidebar-footer">
        <div class="user-card">
            <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 2)) }}</div>
            <div>
                <div class="user-name">{{ auth()->user()->name ?? '' }}</div>
                <div class="user-role">{{ auth()->user()->getRoleNames()->first() ?? 'user' }}</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}" style="margin-top:4px;">
            @csrf
            <button type="submit" class="nav-item" style="width:100%;border:none;background:none;text-align:left;">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"/></svg>
                Deconectare
            </button>
        </form>
    </div>
</div>

{{-- MAIN --}}
<div class="main">
    <div class="topbar">
        <div class="topbar-title">{{ $title ?? 'Dashboard' }}</div>
        <div class="topbar-actions">
            {{ $actions ?? '' }}
        </div>
    </div>

    <div class="content">
        @if(session('success'))
            <div class="alert alert-success">✓ {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">✕ {{ session('error') }}</div>
        @endif

        {{ $slot }}
    </div>
</div>

</body>
</html>