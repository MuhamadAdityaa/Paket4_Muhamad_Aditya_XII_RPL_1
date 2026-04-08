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
    <main class="pt-24 pb-12 px-8 max-w-screen-2xl mx-auto min-h-screen">
        <section class="mb-10 relative overflow-hidden rounded-[2rem] bg-primary text-white p-12">
            <div class="absolute inset-0 bg-gradient-to-br from-primary via-primary-container to-secondary opacity-90"></div>
            <div class="absolute -right-20 -top-20 w-96 h-96 bg-secondary rounded-full blur-[100px] opacity-20"></div>
            <div class="relative z-10 flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div>
                    <h1 class="text-4xl md:text-5xl font-serif font-bold mb-4 tracking-tight">
                        Data Transaksi
                    </h1>
                    <p class="text-secondary-fixed/80 text-lg max-w-xl font-light">
                        Kelola catatan peminjaman buku perpustakaan dengan mudah dan pantau status kembaliannya.
                    </p>
                </div>
                <div>
                    <a href="{{ route('transaksi.create') }}"
                        class="flex items-center gap-2 bg-secondary-fixed text-on-secondary-fixed-variant px-6 py-3 rounded-xl font-semibold shadow-lg hover:translate-y-[-2px] active:scale-95 transition-all">
                        <span class="material-symbols-outlined"
                            style="font-variation-settings: &quot;FILL&quot; 1">add</span>
                        Tambah Transaksi
                    </a>
                </div>
            </div>
        </section>

        <section class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-3">
                <form method="GET" action="{{ route('transaksi.index') }}" class="flex items-center gap-3">
                    <div class="relative">
                        <span
                            class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-secondary">sort</span>
                        <select name="sort"
                            class="pl-10 pr-8 py-2.5 bg-surface-container-low border-none rounded-xl text-sm font-medium focus:ring-2 focus:ring-primary/10 appearance-none cursor-pointer"
                            onchange="this.form.submit()">
                            <option value="" {{ request('sort') === null ? 'selected' : '' }}>Terbaru</option>
                            <option value="Terlama" {{ request('sort') === 'Terlama' ? 'selected' : '' }}>Terlama</option>
                        </select>
                    </div>
                    <div class="relative">
                        <span
                            class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-secondary">search</span>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari buku atau pengguna..."
                            class="pl-10 pr-4 py-2.5 bg-surface-container-low border-none rounded-xl text-sm font-medium focus:ring-2 focus:ring-primary/10 placeholder:text-outline-variant">
                    </div>
                    <button type="submit"
                        class="px-4 py-2.5 bg-primary text-white rounded-xl font-semibold text-sm hover:translate-y-[-1px] transition-all">
                        Cari
                    </button>
                </form>
            </div>
            <div class="flex items-center gap-2 text-sm text-secondary font-medium">
                <span class="material-symbols-outlined text-[18px]">info</span>
                <span>Menampilkan {{ $Transaksi->firstItem() }}-{{ $Transaksi->lastItem() }} dari {{ $Transaksi->total() }}
                    Transaksi</span>
            </div>
        </section>

        <div class="bg-surface-container-low rounded-[1.5rem] overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container text-primary uppercase text-[11px] tracking-widest font-bold">
                            <th class="px-6 py-5">No</th>
                            @if(Auth::user()->role === 'admin')
                            <th class="px-6 py-5">Peminjam</th>
                            @endif
                            <th class="px-6 py-5">Buku</th>
                            <th class="px-6 py-5">Tanggal Pinjam</th>
                            <th class="px-6 py-5">Tanggal Kembali</th>
                            <th class="px-6 py-5">Status</th>
                            <th class="px-6 py-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-container-high/50">
                        @foreach ($Transaksi as $transaksi)
                            <tr class="hover:bg-surface-container-high/30 transition-colors group">
                                <td class="px-6 py-4 font-mono text-xs text-secondary">
                                    {{ ($Transaksi->firstItem() ?? 0) + $loop->index }}
                                </td>
                                @if(Auth::user()->role === 'admin')
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <span
                                            class="font-semibold text-primary">{{ $transaksi->user->name ?? 'Pengguna' }}</span>
                                    </div>
                                </td>
                                @endif
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="text-secondary">
                                            @foreach($transaksi->detailTransaksis as $detail)
                                            <div class="text-sm">{{ $detail->buku->judul }} ({{ $detail->jumlah }})</div>
                                            @endforeach
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-on-surface-variant">
                                    {{ optional($transaksi->tanggal_pinjam)->format('d M Y') }}</td>
                                <td class="px-6 py-4 text-on-surface-variant">
                                    @if ($transaksi->tanggal_kembali == null)
                                        -
                                    @else
                                        {{ optional($transaksi->tanggal_kembali)->format('d M Y') }}
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @if ($transaksi->status === 'dipinjam')
                                        <span
                                            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed-variant text-[11px] font-bold">
                                            <span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse"></span>
                                            Dipinjam
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-highest text-primary text-[11px] font-bold">
                                            <span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
                                            Dikembalikan
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        @if($transaksi->status === 'dipinjam')
                                        <a href="{{ route('transaksi.detail', $transaksi->id) }}"
                                            class="p-2 bg-tertiary-container text-on-tertiary-container rounded-lg hover:bg-on-primary-container/20 transition-all shadow-sm"
                                            title="Kembalikan">
                                            <span class="material-symbols-outlined text-[20px] block">undo</span>
                                        </a>
                                        @endif
                                        @if(Auth::user()->role === 'admin')
                                        <a href="{{ route('transaksi.edit.show', $transaksi->id) }}"
                                            class="p-2 bg-secondary-container text-on-secondary-container rounded-lg hover:bg-on-primary-container/20 transition-all shadow-sm"
                                            title="Edit">
                                            <span class="material-symbols-outlined text-[20px] block">edit</span>
                                        </a>
                                        <form action="{{ route('transaksi.delete', $transaksi->id) }}" method="POST"
                                            class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                class="p-2 bg-error-container text-error rounded-lg hover:bg-error/10 transition-all shadow-sm"
                                                title="Hapus">
                                                <span class="material-symbols-outlined text-[20px] block">delete</span>
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-6 bg-surface-container/30 border-t border-surface-container-high/50">
                {{ $Transaksi->links() }}
            </div>
        </div>
    </main>
@endsection
