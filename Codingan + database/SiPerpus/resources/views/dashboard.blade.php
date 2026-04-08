@extends('layouts.template')

@section('head')
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link
    href="https://fonts.googleapis.com/css2?family=Noto+Serif:ital,wght@0,400;0,700;1,400&amp;family=Plus+Jakarta+Sans:wght@300;400;500;600;700&amp;display=swap"
    rel="stylesheet" />
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
    rel="stylesheet" />
<script id="tailwind-config">
    tailwind.config = {
        darkMode: "class",
        theme: {
            extend: {
                colors: {
                    secondary: "#4e662d",
                    "surface-container-lowest": "#ffffff",
                    "on-primary-container": "#92c270",
                    "tertiary-container": "#344e11",
                    "on-surface": "#1c1c17",
                    "on-tertiary": "#ffffff",
                    "primary-container": "#27500a",
                    "secondary-fixed": "#cfeda5",
                    "surface-container-high": "#ece8e0",
                    "on-primary-fixed-variant": "#27500a",
                    "on-surface-variant": "#43493c",
                    surface: "#fdf9f1",
                    "surface-container": "#f1ede5",
                    "on-primary-fixed": "#0a2100",
                    "surface-container-highest": "#e6e2da",
                    "on-secondary": "#ffffff",
                    "on-error": "#ffffff",
                    "surface-tint": "#3e6922",
                    "primary-fixed-dim": "#a3d480",
                    "inverse-primary": "#a3d480",
                    "error-container": "#ffdad6",
                    "inverse-surface": "#31302b",
                    "surface-dim": "#dddad2",
                    "primary-fixed": "#bef19a",
                    "surface-variant": "#e6e2da",
                    "surface-container-low": "#f7f3eb",
                    "on-secondary-fixed-variant": "#374d17",
                    "inverse-on-surface": "#f4f0e8",
                    error: "#ba1a1a",
                    tertiary: "#1f3600",
                    "tertiary-fixed": "#ccee9f",
                    outline: "#73796b",
                    "on-tertiary-fixed": "#102000",
                    "on-primary": "#ffffff",
                    "on-background": "#1c1c17",
                    "on-secondary-container": "#536c32",
                    "outline-variant": "#c2c9b8",
                    "on-tertiary-container": "#9fbf75",
                    "tertiary-fixed-dim": "#b0d185",
                    "secondary-container": "#cfeda5",
                    primary: "#163800",
                    "secondary-fixed-dim": "#b4d08b",
                    "on-error-container": "#93000a",
                    "on-tertiary-fixed-variant": "#344e11",
                    background: "#fdf9f1",
                    "surface-bright": "#fdf9f1",
                    "on-secondary-fixed": "#112000",
                },
                borderRadius: {
                    DEFAULT: "0.25rem",
                    lg: "0.5rem",
                    xl: "0.75rem",
                    full: "9999px",
                },
                fontFamily: {
                    headline: ["Noto Serif"],
                    body: ["Plus Jakarta Sans"],
                    label: ["Plus Jakarta Sans"],
                },
            },
        },
    };
</script>
<style>
    .material-symbols-outlined {
        font-variation-settings:
            "FILL" 0,
            "wght" 400,
            "GRAD" 0,
            "opsz" 24;
    }

    body {
        font-family: "Plus Jakarta Sans", sans-serif;
        background-color: #fdf9f1;
    }

    h1,
    h2,
    .font-serif {
        font-family: "Noto Serif", serif;
    }
</style>
@endsection

@section('content')
@if(Auth::user()->role === 'admin')
<!-- HERO -->
<div class="hero">
    <div class="hero-text">
        <div class="hero-greeting">Selamat datang kembali</div>
        <div class="hero-title">Halo, Admin! 👋</div>
        <div class="hero-sub">Berikut ringkasan aktivitas perpustakaan hari ini. Pantau peminjaman, koleksi
            buku, dan
            data anggota dalam satu tempat.</div>
        <div class="hero-actions">
        </div>
    </div>
    <div class="hero-illustration">
        <div class="book bk1"></div>
        <div class="book bk2"></div>
        <div class="book bk3"></div>
        <div class="book bk4"></div>
        <div class="book bk5"></div>
    </div>
</div>

<!-- STATS -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon green">
            <svg viewBox="0 0 24 24">
                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" />
            </svg>
        </div>
        <div>
            <div class="stat-value">{{ $Buku }}</div>
            <div class="stat-label">Total Buku Yang Tersedia</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon teal">
            <svg viewBox="0 0 24 24">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                <circle cx="9" cy="7" r="4" />
                <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
            </svg>
        </div>
        <div>
            <div class="stat-value">{{ $User }}</div>
            <div class="stat-label">Anggota Aktif</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon amber">
            <svg viewBox="0 0 24 24">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                <polyline points="14 2 14 8 20 8" />
            </svg>
        </div>
        <div>
            <div class="stat-value">{{ $totalPinjaman }}</div>
            <div class="stat-label">Buku Dipinjam</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon coral">
            <svg viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10" />
                <polyline points="12 6 12 12 16 14" />
            </svg>
        </div>
        <div>
            <div class="stat-value">{{ $totalPengembalian }}</div>
            <div class="stat-label">Dikembalikan</div>
        </div>
    </div>
</div>
@else
<!-- HERO ANGGOTA -->
<div class="hero">
    <div class="hero-text">
        <div class="hero-greeting">Selamat datang kembali</div>
        <div class="hero-title">Halo, {{ Auth::user()->name }}! 👋</div>
        <div class="hero-sub">Pantau status peminjaman buku Anda dan kelola transaksi perpustakaan dengan mudah.</div>
        <div class="hero-actions">
        </div>
    </div>
    <div class="hero-illustration">
        <div class="book bk1"></div>
        <div class="book bk2"></div>
        <div class="book bk3"></div>
        <div class="book bk4"></div>
        <div class="book bk5"></div>
    </div>
</div>
@endif

<!-- CONTENT GRID -->
<div class="content-grid">
    @if(Auth::user()->role === 'admin')
    <!-- Transaksi Terbaru -->
    <div class="bg-surface-container-low rounded-[1.5rem] overflow-hidden shadow-sm">
        <div class="px-6 py-4 bg-surface-container border-b border-surface-container-high/50">
            <h3 class="text-lg font-semibold text-primary">Transaksi Terbaru</h3>
            <p class="text-sm text-secondary">Transaksi peminjaman yang sedang berlangsung</p>
        </div>
        <div class="panel">
            <table class="data-table">

                <thead>
                    <tr>
                        <th>Peminjam</th>
                        <th>Judul Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody class="">
                    @forelse ($Transaksi as $index => $transaksi)
                    <tr>
                        <td>
                            <div class="td-title">{{ $transaksi->user->name ?? 'Pengguna' }}</div>
                        </td>
                        <td>
                            @foreach($transaksi->detailTransaksis as $detail)
                            <div class="td-title">{{ $detail->buku->judul }} ({{ $detail->jumlah }})</div>
                            <div class="td-muted">{{ $detail->buku->penulis }}</div>
                            @endforeach
                        </td>
                        <td>{{ optional($transaksi->tanggal_pinjam)->format('d M Y') }}</td>
                        <td> <span
                                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed-variant text-[11px] font-bold">
                                <span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse"></span>
                                Dipinjam
                            </span></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-secondary">
                            <div class="flex flex-col items-center gap-2">
                                <span class="material-symbols-outlined text-4xl text-secondary/50">library_books</span>
                                <span>Tidak ada transaksi peminjaman aktif</span>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @else
    <!-- Buku Sedang Dipinjam -->
    <div class="bg-surface-container-low rounded-[1.5rem] overflow-hidden shadow-sm">
        <div class="px-6 py-4 bg-surface-container border-b border-surface-container-high/50">
            <h3 class="text-lg font-semibold text-primary">Buku Sedang Dipinjam</h3>
            <p class="text-sm text-secondary">Daftar buku yang sedang Anda pinjam</p>
        </div>
        <div class="panel">
            <table class="data-table">
                <thead>
                    <tr class="">
                        <th class="">Judul Buku</th>
                        <th class="">Jumlah</th>
                        <th class="">Tanggal Pinjam</th>
                        <th class="">Status</th>
                    </tr>
                </thead>
                <tbody class="">
                    @forelse ($bukuDipinjam as $index => $transaksi)
                    @foreach($transaksi->detailTransaksis as $detail)
                    <tr>
                        <td class="">
                            <div class="td-title">
                                <span class="">{{ $detail->buku->judul }}</span>
                            </div>
                        </td>
                        <td>
                            <div class="td-title">{{ $detail->jumlah }}</div>
                        </td>
                        <td>
                            <div class="td-title">{{ optional($transaksi->tanggal_pinjam)->format('d M Y') }}</div>
                        </td>
                        <td class="">
                            <span
                                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed-variant text-[11px] font-bold">
                                <span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse"></span>
                                Dipinjam
                            </span>
                        </td>
                    </tr>
                    @endforeach
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-secondary">
                            <div class="flex flex-col items-center gap-2">
                                <span class="material-symbols-outlined text-4xl text-secondary/50">check_circle</span>
                                <span>Tidak ada buku yang sedang dipinjam</span>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Buku Sudah Dikembalikan -->
    <div class="bg-surface-container-low rounded-[1.5rem] overflow-hidden shadow-sm">
        <div class="px-6 py-4 bg-surface-container border-b border-surface-container-high/50">
            <h3 class="text-lg font-semibold text-primary">Riwayat Pengembalian</h3>
            <p class="text-sm text-secondary">Daftar buku yang sudah Anda kembalikan</p>
        </div>
        <div class="panel">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Judul Buku</th>
                        <th>Jumlah</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bukuDikembalikan as $index => $transaksi)
                    @foreach($transaksi->detailTransaksis as $detail)
                    <tr>
                        <td>
                            <div class="td-title">
                                <span>{{ $detail->buku->judul }}</span>
                            </div>
                        </td>
                        <td>
                            <div class="td-title">
                                {{ $detail->jumlah }}
                            </div>
                        </td>
                        <td>
                            <div class="td-title">
                                {{ optional($transaksi->tanggal_pinjam)->format('d M Y') }}
                            </div>
                        </td>
                        <td>
                            <div class="td-title">
                                {{ optional($transaksi->tanggal_kembali)->format('d M Y') }}
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span
                                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-highest text-primary text-[11px] font-bold">
                                <span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
                                Dikembalikan
                            </span>
                        </td>
                    </tr>
                    @endforeach
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-secondary">
                            <div class="flex flex-col items-center gap-2">
                                <span class="material-symbols-outlined text-4xl text-secondary/50">history</span>
                                <span>Belum ada riwayat pengembalian</span>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection