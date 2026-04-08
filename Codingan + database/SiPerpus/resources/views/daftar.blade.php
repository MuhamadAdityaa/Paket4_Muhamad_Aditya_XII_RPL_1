<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Daftar — SiPerpus</title>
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
            --teal-400: #1D9E75;
            --teal-600: #0F6E56;
            --coral-400: #D85A30;
            --red-soft: #FCEBEB;
            --red-text: #A32D2D;
            --green-soft: #EAF3DE;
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

        /* Steps indicator */
        .steps {
            position: relative;
            z-index: 2;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 0;
            padding: 2rem 0;
        }

        .step-item {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            padding: 0.85rem 0;
            position: relative;
        }

        .step-item:not(:last-child)::after {
            content: '';
            position: absolute;
            left: 17px;
            top: calc(0.85rem + 34px);
            width: 2px;
            height: calc(100% - 34px);
            background: rgba(255, 255, 255, 0.12);
        }

        .step-dot {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            border: 1.5px solid rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 0.78rem;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.5);
        }

        .step-dot.active {
            background: var(--green-100);
            border-color: var(--green-100);
            color: var(--green-800);
        }

        .step-dot.done {
            background: var(--teal-400);
            border-color: var(--teal-400);
        }

        .step-dot.done svg {
            width: 14px;
            height: 14px;
            stroke: #fff;
        }

        .step-text {
            padding-top: 5px;
        }

        .step-title {
            font-size: 0.88rem;
            font-weight: 500;
            color: #fff;
        }

        .step-item:not(.current) .step-title {
            color: rgba(255, 255, 255, 0.4);
        }

        .step-desc {
            font-size: 0.75rem;
            color: rgba(255, 255, 255, 0.35);
            margin-top: 0.2rem;
            font-weight: 300;
        }

        .step-item.current .step-desc {
            color: rgba(255, 255, 255, 0.55);
        }

        /* Info box bottom */
        .info-box {
            position: relative;
            z-index: 2;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 1rem 1.25rem;
            display: flex;
            gap: 0.75rem;
            align-items: flex-start;
        }

        .info-icon {
            width: 32px;
            height: 32px;
            background: rgba(29, 158, 117, 0.2);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .info-icon svg {
            width: 16px;
            height: 16px;
            stroke: #5DCAA5;
        }

        .info-text p {
            font-size: 0.78rem;
            color: rgba(255, 255, 255, 0.55);
            line-height: 1.5;
            font-weight: 300;
        }

        .info-text strong {
            color: rgba(255, 255, 255, 0.8);
            font-weight: 500;
        }

        /* ── RIGHT PANEL ── */
        .panel-right {
            width: 52%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #faf8f3;
            padding: 2.5rem;
            overflow-y: auto;
        }

        .register-box {
            width: 100%;
            max-width: 420px;
            padding: 0.5rem 0;
        }

        .register-header {
            margin-bottom: 2rem;
        }

        .register-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 700;
            color: var(--green-900);
            line-height: 1.15;
        }

        .register-header p {
            font-size: 0.88rem;
            color: #7a7a72;
            margin-top: 0.4rem;
            font-weight: 300;
        }

        /* Form */
        .form-group {
            margin-bottom: 1.1rem;
        }

        .form-label {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.78rem;
            font-weight: 500;
            color: var(--green-800);
            letter-spacing: 0.04em;
            text-transform: uppercase;
            margin-bottom: 0.45rem;
        }

        .form-label .badge-role {
            font-size: 0.68rem;
            background: var(--green-soft);
            color: var(--green-600);
            padding: 1px 7px;
            border-radius: 20px;
            text-transform: none;
            letter-spacing: 0;
            font-weight: 400;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap svg.ico {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            width: 15px;
            height: 15px;
            color: #aaa;
            pointer-events: none;
        }

        .form-input {
            width: 100%;
            padding: 0.7rem 1rem 0.7rem 2.5rem;
            border: 1.5px solid #ddd8cc;
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.88rem;
            color: var(--green-900);
            background: #fff;
            outline: none;
            transition: border-color 0.18s, box-shadow 0.18s;
        }

        .form-input::placeholder {
            color: #c0bbb2;
        }

        .form-input:focus {
            border-color: var(--green-400);
            box-shadow: 0 0 0 3px rgba(99, 153, 34, 0.12);
        }

        .form-input.error {
            border-color: #E24B4A;
            box-shadow: 0 0 0 3px rgba(226, 75, 74, 0.1);
        }

        .form-hint {
            font-size: 0.72rem;
            color: #aaa9a1;
            margin-top: 0.3rem;
            padding-left: 0.2rem;
        }

        .form-hint.err {
            color: var(--red-text);
        }

        /* Password strength */
        .strength-bar {
            display: flex;
            gap: 4px;
            margin-top: 0.5rem;
        }

        .strength-seg {
            height: 3px;
            flex: 1;
            border-radius: 2px;
            background: #e2dcd2;
            transition: background 0.2s;
        }

        .strength-label {
            font-size: 0.7rem;
            margin-top: 0.3rem;
            color: #aaa;
        }

        /* Toggle password visibility */
        .toggle-pw {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            padding: 2px;
            color: #aaa;
            display: flex;
            align-items: center;
        }

        .toggle-pw svg {
            width: 15px;
            height: 15px;
        }

        .toggle-pw:hover {
            color: var(--green-600);
        }

        /* Role info */
        .role-info {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            background: var(--green-soft);
            border: 1px solid #C0DD97;
            border-radius: 10px;
            padding: 0.75rem 1rem;
            margin-bottom: 1.5rem;
        }

        .role-info svg {
            width: 15px;
            height: 15px;
            stroke: var(--green-600);
            flex-shrink: 0;
        }

        .role-info span {
            font-size: 0.8rem;
            color: var(--green-800);
            line-height: 1.4;
        }

        /* Submit */
        .btn-register {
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
            margin-top: 0.5rem;
            margin-bottom: 1.25rem;
        }

        .btn-register:hover {
            background: var(--green-600);
        }

        .btn-register:active {
            transform: scale(0.98);
        }

        .login-prompt {
            text-align: center;
            font-size: 0.85rem;
            color: #7a7a72;
        }

        .login-prompt a {
            color: var(--teal-400);
            font-weight: 500;
            text-decoration: none;
        }

        .login-prompt a:hover {
            text-decoration: underline;
        }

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
                <svg viewBox="0 0 24 24" fill="none" stroke="#27500A" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" />
                </svg>
            </div>
            <div class="brand-name">SiPerpus</div>
            <div class="brand-sub">Sistem Informasi Perpustakaan</div>
        </div>



        <div class="info-box">
            <div class="info-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10" />
                    <line x1="12" y1="8" x2="12" y2="12" />
                    <line x1="12" y1="16" x2="12.01" y2="16" />
                </svg>
            </div>
            <div class="info-text">
                <p><strong>Akun siswa</strong> — Setelah mendaftar, kamu dapat langsung login dan melakukan peminjaman
                    buku.</p>
            </div>
        </div>
    </div>

    <!-- RIGHT -->
    <div class="panel-right">
        <div class="register-box">
            <div class="register-header">
                <h1>Buat Akun<br>Baru ✏️</h1>
                <p>Daftarkan diri kamu sebagai anggota perpustakaan</p>
            </div>

            <form onsubmit="handleRegister(event)" novalidate action="{{ route('daftar.store') }}" method="POST">
                @csrf
                <!-- Nama -->
                <div class="form-group">
                    <label class="form-label" for="nama">Nama Lengkap</label>
                    <div class="input-wrap">
                        <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                        <input class="form-input" type="text" id="name" name="name"
                            placeholder="Contoh: Budi Santoso" autocomplete="name" />
                        @error('name')
                            <small style="color:red;">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="form-hint" id="hint-nama">Masukkan nama lengkap sesuai identitas</div>
                </div>

                <!-- Username -->
                <div class="form-group">
                    <label class="form-label" for="username">Username</label>
                    <div class="input-wrap">
                        <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                        <input class="form-input" type="text" id="username" name="username"
                            placeholder="Contoh: budi123" autocomplete="username" oninput="validateUsername()" />
                        @error('username')
                            <small style="color:red;">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="form-hint" id="hint-username">Gunakan huruf, angka, atau underscore
                    </div>
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <div class="input-wrap">
                        <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" />
                            <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                        </svg>
                        <input class="form-input" type="password" id="password" name="password"
                            placeholder="Minimal 6 karakter" autocomplete="new-password" oninput="checkStrength()" />
                        @error('password')
                            <small style="color:red;">{{ $message }}</small>
                        @enderror
                        <button type="button" class="toggle-pw" onclick="togglePw('password', this)">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Konfirmasi Password -->
                <div class="form-group" style="margin-bottom:1.5rem;">
                    <label class="form-label" for="confirm">Konfirmasi Password</label>
                    <div class="input-wrap">
                        <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" />
                            <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                        </svg>
                        <input class="form-input" type="password" id="confirm" name="confirm"
                            placeholder="Ulangi password" autocomplete="new-password" oninput="checkConfirm()" />
                        @error('confirm')
                            <small style="color:red;">{{ $message }}</small>
                        @enderror
                        <button type="button" class="toggle-pw" onclick="togglePw('confirm', this)">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                        </button>
                    </div>
                    <div class="form-hint" id="hint-confirm"></div>
                </div>

                <!-- Role info -->
                {{-- <div class="role-info">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path
                            d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                    </svg>
                    <span>Akun akan didaftarkan sebagai <strong>Siswa</strong>. Role dapat diubah oleh admin.</span>
                </div> --}}

                <button type="submit" class="btn-register">Daftar Sekarang</button>
            </form>

            <div class="login-prompt">
                Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
            </div>
        </div>
    </div>

    <script>
        function togglePw(id, btn) {
            const inp = document.getElementById(id);
            const isHidden = inp.type === 'password';
            inp.type = isHidden ? 'text' : 'password';
            btn.querySelector('svg').innerHTML = isHidden ?
                '<line x1="1" y1="1" x2="23" y2="23" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>' :
                '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
        }

        // function validateUsername() {
        //     const val = document.getElementById('username').value;
        //     const inp = document.getElementById('username');
        //     const hint = document.getElementById('hint-username');
        //     const ok = /^[a-zA-Z0-9_]{4,}$/.test(val);
        //     if (val.length === 0) {
        //         inp.classList.remove('error');
        //         hint.className = 'form-hint';
        //         hint.textContent = 'Gunakan huruf, angka, atau underscore. Min. 4 karakter';
        //     } else if (!ok) {
        //         inp.classList.add('error');
        //         hint.className = 'form-hint err';
        //         hint.textContent = 'Username tidak valid. Hanya huruf, angka, dan _ diperbolehkan';
        //     } else {
        //         inp.classList.remove('error');
        //         hint.className = 'form-hint';
        //         hint.textContent = '✓ Username tersedia';
        //         hint.style.color = '#3B6D11';
        //     }
        // }

        // function checkStrength() {
        //     const pw = document.getElementById('password').value;
        //     const segs = [document.getElementById('seg1'), document.getElementById('seg2'),
        //         document.getElementById('seg3'), document.getElementById('seg4')
        //     ];
        //     const lbl = document.getElementById('strength-label');
        //     let score = 0;
        //     if (pw.length >= 6) score++;
        //     if (pw.length >= 10) score++;
        //     if (/[A-Z]/.test(pw) && /[a-z]/.test(pw)) score++;
        //     if (/[0-9]/.test(pw) && /[^a-zA-Z0-9]/.test(pw)) score++;

        //     const colors = ['#E24B4A', '#EF9F27', '#97C459', '#3B6D11'];
        //     const labels = ['Lemah', 'Cukup', 'Kuat', 'Sangat Kuat'];
        //     segs.forEach((s, i) => s.style.background = i < score ? colors[score - 1] : '#e2dcd2');
        //     lbl.textContent = pw.length === 0 ? 'Kekuatan password' : labels[score - 1] || 'Terlalu pendek';
        //     lbl.style.color = pw.length === 0 ? '#aaa' : colors[score - 1] || '#E24B4A';
        // }

        // function checkConfirm() {
        //     const pw = document.getElementById('password').value;
        //     const cf = document.getElementById('confirm').value;
        //     const inp = document.getElementById('confirm');
        //     const hint = document.getElementById('hint-confirm');
        //     if (cf.length === 0) {
        //         inp.classList.remove('error');
        //         hint.textContent = '';
        //         return;
        //     }
        //     if (pw !== cf) {
        //         inp.classList.add('error');
        //         hint.className = 'form-hint err';
        //         hint.textContent = 'Password tidak cocok';
        //     } else {
        //         inp.classList.remove('error');
        //         hint.className = 'form-hint';
        //         hint.textContent = '✓ Password cocok';
        //         hint.style.color = '#3B6D11';
        //     }
        // }

        // function handleRegister(e) {
        //     e.preventDefault();
        //     const nama = document.getElementById('nama').value.trim();
        //     const username = document.getElementById('username').value.trim();
        //     const pw = document.getElementById('password').value;
        //     const cf = document.getElementById('confirm').value;

        //     if (!nama || !username || !pw || !cf) {
        //         alert('Harap isi semua field.');
        //         return;
        //     }
        //     if (pw !== cf) {
        //         alert('Password tidak cocok.');
        //         return;
        //     }
        //     if (pw.length < 6) {
        //         alert('Password minimal 6 karakter.');
        //         return;
        //     }

        //     const btn = document.querySelector('.btn-register');
        //     btn.textContent = 'Mendaftarkan...';
        //     btn.disabled = true;
        //     setTimeout(() => {
        //         btn.textContent = 'Daftar Sekarang';
        //         btn.disabled = false;
        //         alert('Pendaftaran berhasil! (Demo)');
        //     }, 1200);
        // }
    </script>
</body>

</html>
