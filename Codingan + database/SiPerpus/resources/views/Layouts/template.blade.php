<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard — SiPerpus</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=DM+Sans:wght@300;400;500&display=swap"
        rel="stylesheet" />
    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --green-50: #EAF3DE;
            --green-100: #C0DD97;
            --green-200: #97C459;
            --green-400: #639922;
            --green-600: #3B6D11;
            --green-800: #27500A;
            --green-900: #173404;
            --teal-50: #E1F5EE;
            --teal-400: #1D9E75;
            --teal-600: #0F6E56;
            --amber-50: #FAEEDA;
            --amber-400: #BA7517;
            --coral-50: #FAECE7;
            --coral-400: #D85A30;
            --bg: #f4f0e8;
            --surface: #faf8f3;
            --border: #e5dfd4;
        }

        html,
        body {
            min-height: 100%;
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--green-900);
        }

        /* ── NAVBAR ── */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 100;
            background: var(--green-800);
            height: 64px;
            display: flex;
            align-items: center;
            padding: 0 2.5rem;
            gap: 2rem;
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            text-decoration: none;
            flex-shrink: 0;
        }

        .nav-brand-icon {
            width: 34px;
            height: 34px;
            background: var(--green-100);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .nav-brand-icon svg {
            width: 18px;
            height: 18px;
        }

        .nav-brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 1.15rem;
            font-weight: 700;
            color: #fff;
            letter-spacing: -0.3px;
        }

        .nav-divider {
            width: 1px;
            height: 24px;
            background: rgba(255, 255, 255, 0.15);
            flex-shrink: 0;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 0.25rem;
            flex: 1;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.45rem 0.85rem;
            border-radius: 8px;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 400;
            color: rgba(255, 255, 255, 0.65);
            transition: background 0.15s, color 0.15s;
            cursor: pointer;
            border: none;
            background: transparent;
            font-family: 'DM Sans', sans-serif;
        }

        .nav-link svg {
            width: 15px;
            height: 15px;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
            flex-shrink: 0;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.08);
            color: #fff;
        }

        .nav-link.active {
            background: rgba(255, 255, 255, 0.12);
            color: #fff;
            font-weight: 500;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-shrink: 0;
        }

        .nav-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--green-600);
            border: 2px solid rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.78rem;
            font-weight: 500;
            color: var(--green-100);
            cursor: pointer;
        }

        .nav-username {
            font-size: 0.82rem;
            color: rgba(255, 255, 255, 0.75);
            font-weight: 400;
        }

        .nav-logout {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.4rem 0.85rem;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            background: transparent;
            color: rgba(255, 255, 255, 0.7);
            font-family: 'DM Sans', sans-serif;
            font-size: 0.82rem;
            cursor: pointer;
            transition: background 0.15s, color 0.15s;
        }

        .nav-logout svg {
            width: 14px;
            height: 14px;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .nav-logout:hover {
            background: rgba(220, 70, 50, 0.25);
            color: #ff9d8f;
            border-color: rgba(220, 70, 50, 0.35);
        }

        /* ── MAIN ── */
        .main {
            padding: 2.5rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        /* ── HERO GREETING ── */
        .hero {
            background: var(--green-800);
            border-radius: 18px;
            padding: 2.5rem 3rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -80px;
            right: -80px;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: var(--green-600);
            opacity: 0.35;
        }

        .hero::after {
            content: '';
            position: absolute;
            bottom: -60px;
            left: 40%;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: var(--teal-600);
            opacity: 0.2;
        }

        .hero-text {
            position: relative;
            z-index: 2;
        }

        .hero-greeting {
            font-size: 0.82rem;
            color: var(--green-100);
            font-weight: 300;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            margin-bottom: 0.5rem;
        }

        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 700;
            color: #fff;
            line-height: 1.2;
            margin-bottom: 0.6rem;
        }

        .hero-sub {
            font-size: 0.88rem;
            color: rgba(255, 255, 255, 0.55);
            font-weight: 300;
            max-width: 380px;
            line-height: 1.6;
        }

        .hero-actions {
            display: flex;
            gap: 0.75rem;
            margin-top: 1.5rem;
        }

        .btn-primary {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.65rem 1.25rem;
            background: var(--green-100);
            color: var(--green-900);
            border: none;
            border-radius: 9px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.85rem;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.15s;
        }

        .btn-primary svg {
            width: 14px;
            height: 14px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .btn-primary:hover {
            background: #d4ee9e;
        }

        .btn-outline-white {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.65rem 1.25rem;
            background: transparent;
            color: rgba(255, 255, 255, 0.75);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 9px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.85rem;
            font-weight: 400;
            cursor: pointer;
            transition: background 0.15s, color 0.15s;
        }

        .btn-outline-white svg {
            width: 14px;
            height: 14px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .btn-outline-white:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
        }

        .hero-illustration {
            position: relative;
            z-index: 2;
            display: flex;
            gap: 8px;
            align-items: flex-end;
            flex-shrink: 0;
        }

        .book {
            border-radius: 4px 8px 8px 4px;
            position: relative;
        }

        .book::after {
            content: '';
            position: absolute;
            left: 4px;
            top: 0;
            bottom: 0;
            width: 6px;
            background: rgba(0, 0, 0, 0.12);
            border-radius: 2px 0 0 2px;
        }

        .bk1 {
            width: 42px;
            height: 105px;
            background: #97C459;
        }

        .bk2 {
            width: 36px;
            height: 125px;
            background: #FAEEDA;
        }

        .bk3 {
            width: 40px;
            height: 90px;
            background: #1D9E75;
        }

        .bk4 {
            width: 32px;
            height: 115px;
            background: #D85A30;
        }

        .bk5 {
            width: 40px;
            height: 78px;
            background: #C0DD97;
        }

        /* ── STATS GRID ── */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 1.25rem 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            transition: box-shadow 0.15s;
            cursor: default;
        }

        .stat-card:hover {
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
        }

        .stat-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-icon svg {
            width: 18px;
            height: 18px;
            fill: none;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .stat-icon.green {
            background: var(--green-50);
        }

        .stat-icon.green svg {
            stroke: var(--green-600);
        }

        .stat-icon.teal {
            background: var(--teal-50);
        }

        .stat-icon.teal svg {
            stroke: var(--teal-400);
        }

        .stat-icon.amber {
            background: var(--amber-50);
        }

        .stat-icon.amber svg {
            stroke: var(--amber-400);
        }

        .stat-icon.coral {
            background: var(--coral-50);
        }

        .stat-icon.coral svg {
            stroke: var(--coral-400);
        }

        .stat-value {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 700;
            color: var(--green-900);
            line-height: 1;
        }

        .stat-label {
            font-size: 0.8rem;
            color: #7a7a72;
            font-weight: 400;
        }

        .stat-delta {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            font-size: 0.72rem;
            padding: 2px 8px;
            border-radius: 20px;
            font-weight: 500;
            width: fit-content;
        }

        .stat-delta.up {
            background: var(--green-50);
            color: var(--green-600);
        }

        .stat-delta.warn {
            background: var(--amber-50);
            color: var(--amber-400);
        }

        .stat-delta.info {
            background: var(--teal-50);
            color: var(--teal-600);
        }

        .stat-delta.down {
            background: var(--coral-50);
            color: var(--coral-400);
        }

        /* ── CONTENT GRID ── */
        .content-grid {
            display: grid;
            /* grid-template-columns: 1fr 360px; */
            gap: 1.25rem;
            margin-bottom: 2rem;
        }

        .panel {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
        }

        .panel-header {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--border);
        }

        .panel-title {
            font-size: 0.92rem;
            font-weight: 500;
            color: var(--green-900);
        }

        .panel-action {
            font-size: 0.78rem;
            color: var(--teal-400);
            text-decoration: none;
            font-weight: 500;
            cursor: pointer;
            border: none;
            background: none;
            font-family: 'DM Sans', sans-serif;
        }

        .panel-action:hover {
            text-decoration: underline;
        }

        /* Table */
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table th {
            text-align: left;
            font-size: 0.72rem;
            font-weight: 500;
            color: #9a9488;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            padding: 0.65rem 1.5rem;
            background: #f5f2ea;
            border-bottom: 1px solid var(--border);
        }

        .data-table td {
            padding: 0.85rem 1.5rem;
            font-size: 0.84rem;
            color: var(--green-900);
            border-bottom: 1px solid #f0ece2;
        }

        .data-table tr:last-child td {
            border-bottom: none;
        }

        .data-table tr:hover td {
            background: #f8f5ee;
        }

        .td-title {
            font-weight: 500;
        }

        .td-muted {
            color: #9a9488;
            font-size: 0.78rem;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.72rem;
            font-weight: 500;
        }

        .badge-green {
            background: var(--green-50);
            color: var(--green-600);
        }

        .badge-amber {
            background: var(--amber-50);
            color: var(--amber-400);
        }

        .badge-coral {
            background: var(--coral-50);
            color: var(--coral-400);
        }

        .badge-teal {
            background: var(--teal-50);
            color: var(--teal-600);
        }

        /* Activity feed */
        .activity-list {
            padding: 0.5rem 0;
        }

        .activity-item {
            display: flex;
            gap: 0.85rem;
            padding: 0.85rem 1.5rem;
            align-items: flex-start;
            border-bottom: 1px solid #f0ece2;
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .act-dot {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 2px;
        }

        .act-dot svg {
            width: 14px;
            height: 14px;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .act-dot.green {
            background: var(--green-50);
        }

        .act-dot.green svg {
            stroke: var(--green-600);
        }

        .act-dot.amber {
            background: var(--amber-50);
        }

        .act-dot.amber svg {
            stroke: var(--amber-400);
        }

        .act-dot.teal {
            background: var(--teal-50);
        }

        .act-dot.teal svg {
            stroke: var(--teal-400);
        }

        .act-dot.coral {
            background: var(--coral-50);
        }

        .act-dot.coral svg {
            stroke: var(--coral-400);
        }

        .act-content {
            flex: 1;
        }

        .act-text {
            font-size: 0.82rem;
            color: var(--green-900);
            line-height: 1.4;
        }

        .act-text strong {
            font-weight: 500;
        }

        .act-time {
            font-size: 0.7rem;
            color: #b0aa9f;
            margin-top: 0.2rem;
        }

        /* Quick actions */
        .quick-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .qa-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 1.25rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            cursor: pointer;
            transition: box-shadow 0.15s, border-color 0.15s;
            text-decoration: none;
        }

        .qa-card:hover {
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.07);
            border-color: var(--green-100);
        }

        .qa-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .qa-icon svg {
            width: 20px;
            height: 20px;
            fill: none;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .qa-icon.green {
            background: var(--green-50);
        }

        .qa-icon.green svg {
            stroke: var(--green-600);
        }

        .qa-icon.teal {
            background: var(--teal-50);
        }

        .qa-icon.teal svg {
            stroke: var(--teal-400);
        }

        .qa-icon.amber {
            background: var(--amber-50);
        }

        .qa-icon.amber svg {
            stroke: var(--amber-400);
        }

        .qa-icon.coral {
            background: var(--coral-50);
        }

        .qa-icon.coral svg {
            stroke: var(--coral-400);
        }

        .qa-text {}

        .qa-title {
            font-size: 0.88rem;
            font-weight: 500;
            color: var(--green-900);
        }

        .qa-desc {
            font-size: 0.76rem;
            color: #9a9488;
            margin-top: 0.15rem;
        }

        .qa-arrow {
            margin-left: auto;
            color: #c5bfb3;
            flex-shrink: 0;
        }

        .qa-arrow svg {
            width: 16px;
            height: 16px;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        /* Footer */
        .footer {
            text-align: center;
            font-size: 0.75rem;
            color: #b0aa9f;
            padding: 2rem 0 1rem;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            .navbar {
                padding: 0 1.25rem;
            }

            .main {
                padding: 1.25rem;
            }

            .hero {
                padding: 1.75rem;
            }

            .hero-illustration {
                display: none;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .quick-actions {
                grid-template-columns: 1fr;
            }

            .nav-username {
                display: none;
            }
        }
    </style>
    @yield('head')
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <a class="nav-brand" href="#">
            <div class="nav-brand-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="#27500A" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" />
                </svg>
            </div>
            <span class="nav-brand-name">SiPerpus</span>
        </a>

        <div class="nav-divider"></div>

        <div class="nav-links">
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}" onclick="setActive(this)">
                <svg viewBox="0 0 24 24">
                    <rect x="3" y="3" width="7" height="7" />
                    <rect x="14" y="3" width="7" height="7" />
                    <rect x="14" y="14" width="7" height="7" />
                    <rect x="3" y="14" width="7" height="7" />
                </svg>
                Dashboard
            </a>
            <a class="nav-link {{ request()->routeIs('buku.*') ? 'active' : '' }}" href="{{ route('buku.index') }}">
                <svg viewBox="0 0 24 24">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" />
                </svg>
                Data Buku
            </a>
            <a class="nav-link {{ request()->routeIs('transaksi.*') ? 'active' : '' }}" href="{{ route('transaksi.index') }}" onclick="setActive(this)">
                <svg viewBox="0 0 24 24">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                    <polyline points="14 2 14 8 20 8" />
                    <line x1="16" y1="13" x2="8" y2="13" />
                    <line x1="16" y1="17" x2="8" y2="17" />
                    <polyline points="10 9 9 9 8 9" />
                </svg>
                Transaksi
            </a>
            @if(Auth::user()->role === 'admin')
            <a class="nav-link {{ request()->routeIs('anggota.*') ? 'active' : '' }}" href="{{ route('anggota.index') }}" onclick="setActive(this)">
                <svg viewBox="0 0 24 24">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                    <circle cx="9" cy="7" r="4" />
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                </svg>
                Anggota
            </a>
            @endif
        </div>

        <div class="nav-right">
            {{-- <div class="nav-avatar">AD</div> --}}
            <span class="nav-username">{{ Auth::user()->username }}</span>\
            <form action="{{ route('logout') }}" method="POST"">
                @csrf
                <button class="nav-logout" onclick="handleLogout() ">
                    <svg viewBox="0 0 24 24">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                        <polyline points="16 17 21 12 16 7" />
                        <line x1="21" y1="12" x2="9" y2="12" />
                    </svg>
                    Logout
                </button>
            </form>
        </div>
    </nav>

    <!-- MAIN -->
    <main class="main">
        @yield('content')



        <!-- QUICK ACTIONS -->
        <!-- <div class="quick-actions">
      <a class="qa-card" href="#">
        <div class="qa-icon green">
          <svg viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
        </div>
        <div class="qa-text">
          <div class="qa-title">Kelola Data Buku</div>
          <div class="qa-desc">Tambah, edit, atau hapus koleksi buku</div>
        </div>
        <div class="qa-arrow"><svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg></div>
      </a>
      <a class="qa-card" href="#">
        <div class="qa-icon amber">
          <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
        </div>
        <div class="qa-text">
          <div class="qa-title">Kelola Transaksi</div>
          <div class="qa-desc">Catat peminjaman dan pengembalian buku</div>
        </div>
        <div class="qa-arrow"><svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg></div>
      </a>
      <a class="qa-card" href="#">
        <div class="qa-icon teal">
          <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
        <div class="qa-text">
          <div class="qa-title">Kelola Anggota</div>
          <div class="qa-desc">Lihat dan verifikasi data anggota</div>
        </div>
        <div class="qa-arrow"><svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg></div>
      </a>
      <a class="qa-card" href="#">
        <div class="qa-icon coral">
          <svg viewBox="0 0 24 24"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
        </div>
        <div class="qa-text">
          <div class="qa-title">Laporan & Statistik</div>
          <div class="qa-desc">Lihat rekap peminjaman dan koleksi</div>
        </div>
        <div class="qa-arrow"><svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg></div>
      </a>
    </div> -->

        <div class="footer">© 2026 SiPerpus — Sistem Informasi Perpustakaan Sekolah</div>

    </main>

    <script>
        // function setActive(el) {
        //     document.querySelectorAll('.nav-link').forEach(a => a.classList.remove('active'));
        //     el.classList.add('active');
        // }

        function handleLogout() {
            if (confirm('Yakin ingin logout?')) {
                alert('Logout berhasil!');
            }
        }
    </script>
</body>

</html>
