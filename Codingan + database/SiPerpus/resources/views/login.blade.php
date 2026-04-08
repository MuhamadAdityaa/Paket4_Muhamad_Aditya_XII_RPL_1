<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login — SiPerpus</title>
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
            --amber-400: #BA7517;
            --amber-50: #FAEEDA;
            --teal-50: #E1F5EE;
            --teal-400: #1D9E75;
            --teal-600: #0F6E56;
            --coral-400: #D85A30;
        }

        html,
        body {
            height: 100%;
            font-family: 'DM Sans', sans-serif;
            background-color: #f4f0e8;
        }

        body {
            display: flex;
            min-height: 100vh;
            overflow: hidden;
        }

        /* ── LEFT PANEL ── */
        .panel-left {
            position: relative;
            width: 48%;
            background-color: var(--green-800);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 3rem;
            overflow: hidden;
        }

        .panel-left::before {
            content: '';
            position: absolute;
            top: -120px;
            right: -120px;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: var(--green-600);
            opacity: 0.35;
        }

        .panel-left::after {
            content: '';
            position: absolute;
            bottom: -80px;
            left: -80px;
            width: 320px;
            height: 320px;
            border-radius: 50%;
            background: var(--teal-600);
            opacity: 0.25;
        }

        .brand {
            position: relative;
            z-index: 2;
        }

        .brand-icon {
            width: 52px;
            height: 52px;
            background: var(--green-100);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
        }

        .brand-icon svg {
            width: 28px;
            height: 28px;
        }

        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 700;
            color: #fff;
            letter-spacing: -0.5px;
            line-height: 1.1;
        }

        .brand-sub {
            font-size: 0.82rem;
            font-weight: 300;
            color: var(--green-100);
            letter-spacing: 0.15em;
            text-transform: uppercase;
            margin-top: 0.35rem;
        }

        .illustration {
            position: relative;
            z-index: 2;
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .book-stack {
            display: flex;
            gap: 10px;
            align-items: flex-end;
        }

        .book {
            border-radius: 4px 8px 8px 4px;
            position: relative;
        }

        .b1 {
            width: 52px;
            height: 130px;
            background: #97C459;
        }

        .b2 {
            width: 44px;
            height: 155px;
            background: #FAEEDA;
        }

        .b3 {
            width: 48px;
            height: 110px;
            background: #1D9E75;
        }

        .b4 {
            width: 38px;
            height: 140px;
            background: #D85A30;
        }

        .b5 {
            width: 50px;
            height: 95px;
            background: #C0DD97;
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

        .stats-row {
            position: relative;
            z-index: 2;
            display: flex;
            gap: 1.5rem;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 12px;
            padding: 1rem 1.25rem;
            flex: 1;
        }

        .stat-num {
            font-family: 'Playfair Display', serif;
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--green-100);
            line-height: 1;
        }

        .stat-label {
            font-size: 0.75rem;
            color: rgba(255, 255, 255, 0.55);
            margin-top: 0.3rem;
            font-weight: 300;
        }

        /* ── RIGHT PANEL ── */
        .panel-right {
            width: 52%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #faf8f3;
            padding: 2.5rem;
        }

        .login-box {
            width: 100%;
            max-width: 420px;
        }

        .login-header {
            margin-bottom: 2.5rem;
        }

        .login-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--green-900);
            line-height: 1.15;
        }

        .login-header p {
            font-size: 0.9rem;
            color: #7a7a72;
            margin-top: 0.5rem;
            font-weight: 300;
        }

        /* Form */
        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-label {
            display: block;
            font-size: 0.8rem;
            font-weight: 500;
            color: var(--green-800);
            letter-spacing: 0.04em;
            text-transform: uppercase;
            margin-bottom: 0.5rem;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap svg {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            color: #aaa;
            pointer-events: none;
        }

        .form-input {
            width: 100%;
            padding: 0.75rem 1rem 0.75rem 2.6rem;
            border: 1.5px solid #ddd8cc;
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.9rem;
            color: var(--green-900);
            background: #fff;
            outline: none;
            transition: border-color 0.18s, box-shadow 0.18s;
        }

        .form-input::placeholder {
            color: #bbb;
        }

        .form-input:focus {
            border-color: var(--green-400);
            box-shadow: 0 0 0 3px rgba(99, 153, 34, 0.12);
        }

        .btn-login {
            width: 100%;
            padding: 0.85rem;
            background: var(--green-800);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.95rem;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.18s, transform 0.1s;
            letter-spacing: 0.02em;
        }

        .btn-login:hover {
            background: var(--green-600);
        }

        .btn-login:active {
            transform: scale(0.98);
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin: 1.5rem 0;
            color: #bbb;
            font-size: 0.8rem;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e2dcd2;
        }

        .register-prompt {
            text-align: center;
            font-size: 0.85rem;
            color: #7a7a72;
        }

        .register-prompt a {
            color: var(--teal-400);
            font-weight: 500;
            text-decoration: none;
        }

        .register-prompt a:hover {
            text-decoration: underline;
        }

        /* Responsive */
        @media (max-width: 820px) {
            .panel-left {
                display: none;
            }

            .panel-right {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <!-- LEFT -->
    <div class="panel-left">
        <div class="brand">
            <div class="brand-icon">
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" stroke="#27500A" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" />
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" stroke="#27500A"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </div>
            <div class="brand-name">SiPerpus</div>
            <div class="brand-sub">Sistem Informasi Perpustakaan</div>
        </div>

        <div class="illustration">
            <div class="book-stack">
                <div class="book b1"></div>
                <div class="book b2"></div>
                <div class="book b3"></div>
                <div class="book b4"></div>
                <div class="book b5"></div>
            </div>
        </div>

        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-num">{{ $buku }}</div>
                <div class="stat-label">Total Buku</div>
            </div>
            <div class="stat-card">
                <div class="stat-num">{{ $user }}</div>
                <div class="stat-label">Anggota Aktif</div>
            </div>
            <div class="stat-card">
                <div class="stat-num">{{ $totalPinjaman }}</div>
                <div class="stat-label">Dipinjam</div>
            </div>
        </div>
    </div>

    <!-- RIGHT -->
    <div class="panel-right">
        <div class="login-box">
            <div class="login-header">
                <h1>Selamat<br>Datang 👋</h1>
                <p>Masuk untuk mengakses sistem perpustakaan</p>
            </div>

            <!-- Form -->
            <form onsubmit="handleLogin(event)" action="{{ Route('login.verifikasi') }}" method="POST">
                @csrf
                @if (session('error'))
                    <p style="color:red;">
                        {{ session('error') }}
                    </p>
                @endif
                <div class="form-group">
                    <label class="form-label" for="username">Username</label>
                    <div class="input-wrap">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                        <input class="form-input" type="text" id="username" name="username"
                            placeholder="Masukkan username" autocomplete="username" />
                    </div>
                </div>

                <div class="form-group" style="margin-bottom:1.75rem;">
                    <label class="form-label" for="password">Password</label>
                    <div class="input-wrap">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" />
                            <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                        </svg>
                        <input class="form-input" type="password" id="password" name="password"
                            placeholder="Masukkan password" autocomplete="current-password" />
                    </div>
                </div>

                <button type="submit" class="btn-login">Masuk</button>
            </form>

            <div class="divider">atau</div>

            <div class="register-prompt">
                Belum punya akun? <a href="{{ route('daftar') }}">Daftar sebagai anggota</a>
            </div>
        </div>
    </div>

    {{-- <script>
        function handleLogin(e) {
            e.preventDefault();
            const btn = document.querySelector('.btn-login');
            btn.textContent = 'Memproses...';
            btn.disabled = true;
            setTimeout(() => {
                btn.textContent = 'Masuk';
                btn.disabled = false;
                alert('Login berhasil! (Demo)');
            }, 1200);
        }
    </script> --}}
</body>

</html>
