@extends('layouts.template')

@section('head')
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Noto+Serif:wght@400;700&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700&amp;display=swap"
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
            display: inline-block;
            line-height: 1;
            vertical-align: middle;
        }

        body {
            font-family: "Plus Jakarta Sans", sans-serif;
        }

        h1,
        h2,
        .font-serif {
            font-family: "Noto Serif", serif;
        }

        .glass-panel {
            background: rgba(253, 249, 241, 0.8);
            backdrop-filter: blur(24px);
        }
    </style>
@endsection


@section('content')
    <main class="pt-28 pb-16 px-6 sm:px-12 max-w-5xl mx-auto">
        <div class="flex flex-col items-center">
            <!-- Form Panel: Now Full Width of Container -->
            <section class="w-full">
                <div
                    class="bg-surface-container-lowest p-8 sm:p-12 rounded-xl shadow-[0_32px_32px_0_rgba(22,56,0,0.06)] relative overflow-hidden">
                    <!-- Subtle Decorative Background Shape -->
                    <div class="absolute -top-12 -right-12 w-48 h-48 bg-surface-container-high rounded-full opacity-50">
                    </div>
                    <div class="relative z-10">
                        <div class="mb-10 text-center sm:text-left">
                            <h1 class="text-3xl font-bold text-primary mb-2">
                                Formulir Edit Koleksi Buku
                            </h1>
                            <p class="text-on-surface-variant font-medium text-sm">
                                Ubah detail buku dan simpan perubahannya ke arsip digital SiPerpus.
                            </p>
                        </div>
                        <form class="space-y-8" action="{{ route('buku.update', $buku->id) }}" method="POST">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <!-- Judul Buku -->
                                <div class="group md:col-span-2">
                                    <label
                                        class="block text-[11px] font-bold uppercase tracking-wider text-secondary mb-2">Judul</label>
                                    <input
                                        class="w-full bg-surface-container border-0 border-b-2 border-transparent focus:border-primary focus:ring-0 rounded-t-lg px-4 py-3 transition-all placeholder:text-outline-variant font-medium"
                                        placeholder="Contoh: Filosofi Teras" type="text" id="judul" name="judul"
                                        value="{{ old('judul', $buku->judul) }}" />
                                    @error('judul')
                                        <small style="color:red;">{{ $message }}</small>
                                    @enderror
                                </div>
                                <!-- Penulis -->
                                <div class="group">
                                    <label
                                        class="block text-[11px] font-bold uppercase tracking-wider text-secondary mb-2">Penulis</label>
                                    <input
                                        class="w-full bg-surface-container border-0 border-b-2 border-transparent focus:border-primary focus:ring-0 rounded-t-lg px-4 py-3 transition-all placeholder:text-outline-variant font-medium"
                                        placeholder="Nama pengarang" type="text" id="penulis" name="penulis"
                                        value="{{ old('penulis', $buku->penulis) }}" />
                                    @error('penulis')
                                        <small style="color:red;">{{ $message }}</small>
                                    @enderror
                                </div>
                                <!-- Penerbit -->
                                <div class="group">
                                    <label
                                        class="block text-[11px] font-bold uppercase tracking-wider text-secondary mb-2">Penerbit</label>
                                    <input
                                        class="w-full bg-surface-container border-0 border-b-2 border-transparent focus:border-primary focus:ring-0 rounded-t-lg px-4 py-3 transition-all placeholder:text-outline-variant font-medium"
                                        placeholder="Nama penerbit" type="text" id="penerbit" name="penerbit"
                                        value="{{ old('penerbit', $buku->penerbit) }}" />
                                    @error('penerbit')
                                        <small style="color:red;">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <!-- Tahun Terbit -->
                                <div class="group">
                                    <label
                                        class="block text-[11px] font-bold uppercase tracking-wider text-secondary mb-2">Tahun
                                        Terbit</label>
                                    <div class="relative">
                                        <input
                                            class="w-full bg-surface-container border-0 border-b-2 border-transparent focus:border-primary focus:ring-0 rounded-t-lg px-4 py-3 transition-all placeholder:text-outline-variant font-medium"
                                            max="2099-12-31" min="1000-01-01" type="date" id="tahun_terbit"
                                            name="tahun_terbit"
                                            value="{{ old('tahun_terbit', optional($buku->tahun_terbit)->format('Y-m-d')) }}" />
                                    </div>
                                    @error('tahun_terbit')
                                        <small style="color:red;">{{ $message }}</small>
                                    @enderror
                                </div>
                                <!-- Stok -->
                                <div class="group">
                                    <label
                                        class="block text-[11px] font-bold uppercase tracking-wider text-secondary mb-2">Stok</label>
                                    <div class="relative">
                                        <input
                                            class="w-full bg-surface-container border-0 border-b-2 border-transparent focus:border-primary focus:ring-0 rounded-t-lg px-4 py-3 transition-all placeholder:text-outline-variant font-medium"
                                            min="0" placeholder="Jumlah buku" type="number" id="stok"
                                            name="stok" value="{{ old('stok', $buku->stok) }}" />
                                    </div>
                                    @error('stok')
                                        <small style="color:red;">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="pt-8 flex flex-col sm:flex-row items-center justify-end gap-4">
                                <a href="{{ route('buku.index') }}"
                                    class="w-full sm:w-auto px-8 py-3 rounded-lg border-2 border-outline-variant text-outline font-bold text-sm hover:bg-surface-container transition-all active:scale-95">
                                    Batal
                                </a>
                                <button
                                    class="w-full sm:w-auto px-10 py-3 rounded-lg bg-gradient-to-br from-primary to-primary-container text-white font-bold text-sm shadow-xl shadow-primary/20 hover:-translate-y-0.5 transition-all active:scale-95"
                                    type="submit">
                                    Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </section>
        </div>
    </main>
@endsection
