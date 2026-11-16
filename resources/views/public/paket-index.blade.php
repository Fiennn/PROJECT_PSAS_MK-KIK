@extends('layouts.app')

@section('title', 'Paket Wisata & Kearifan Lokal')

@section('content')
    @php
        $activeTema = $filters['tema'] ?? '';
        $temaList = [
            '' => ['label' => 'Semua Aktivitas', 'icon' => 'apps'],
            'alam' => ['label' => 'Air Terjun & Hutan', 'icon' => 'forest'],
            'sawah' => ['label' => 'Sawah & Trekking', 'icon' => 'landscape'],
            'kuliner' => ['label' => 'Kuliner & Memasak', 'icon' => 'restaurant'],
            'budaya' => ['label' => 'Budaya & Kerajinan', 'icon' => 'palette'],
        ];
    @endphp

    <!-- Atmospheric Hero Banner (Photo Background + Botanical Overlay) -->
    <section class="relative overflow-hidden bg-[#0e2a14] text-white">
        <img
            src="https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=1800&q=80"
            alt="Pemandangan alam desa wisata Indonesia"
            class="animate-hero-kenburns absolute inset-0 h-full w-full object-cover opacity-40"
        >
        <div class="absolute inset-0 bg-gradient-to-r from-[#0d2712]/90 via-[#13391b]/75 to-[#0e2a14]/65"></div>
        <div class="absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-[#faf9f5] to-transparent"></div>

        <div class="relative z-10 mx-auto max-w-7xl px-4 pt-7 pb-14 sm:px-6 lg:px-8 sm:pt-12 lg:pb-24 animate-fade-up">
            <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4 sm:gap-6">
                <div class="max-w-2xl">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white/15 backdrop-blur-xs px-3 py-1 text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-orange-300">
                        <span class="material-symbols-outlined text-sm">local_activity</span>
                        <span>Aktivitas Khas Desa Mitra</span>
                    </span>
                    <h1 class="mt-2.5 sm:mt-3 text-2xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight">
                        Paket Wisata &amp; Kearifan Lokal
                    </h1>
                    <p class="mt-2 sm:mt-3 text-xs sm:text-base text-emerald-100/90 leading-relaxed">
                        Jelajahi pengalaman autentik bersama warga desa — dari trekking curug, belajar tenun tradisional, hingga memasak hidangan rumahan hangat.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 sm:gap-3 shrink-0">
                    <div class="rounded-2xl bg-white/12 backdrop-blur-sm px-4 py-2 sm:px-5 sm:py-3 text-xs">
                        <span class="block text-emerald-200 font-semibold text-[10px] sm:text-xs">Aktivitas Terkurasi</span>
                        <span class="text-base sm:text-xl font-extrabold text-white">{{ $packages->total() }} Paket Siap Pesan</span>
                    </div>
                    <a
                        href="{{ route('homestay.index') }}"
                        class="inline-flex items-center gap-1.5 rounded-full bg-[#ea580c] hover:bg-[#c2410c] px-4 py-2.5 sm:px-5 sm:py-3.5 text-xs font-bold text-white shadow-md transition"
                    >
                        <span class="material-symbols-outlined text-base">travel_explore</span>
                        <span>Cari Homestay</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Canvas with Subtle Low-Opacity Nature Texture Backdrop -->
    <section class="relative overflow-hidden">
        <div class="pointer-events-none absolute inset-0 z-0">
            <img
                src="https://images.unsplash.com/photo-1512100356356-de1b84283e18?auto=format&fit=crop&w=1800&q=80"
                alt=""
                aria-hidden="true"
                class="h-full w-full object-cover opacity-[0.07]"
            >
            <div class="absolute inset-0 bg-gradient-to-b from-[#faf9f5] via-transparent to-[#faf9f5]"></div>
        </div>

        <div class="relative z-10 mx-auto max-w-7xl px-3 pb-12 sm:px-6 lg:px-8 sm:pb-14">
            @php
                $hasExtraPaketFilter = ! empty($filters['durasi']) || (($filters['sort'] ?? 'terbaru') !== 'terbaru');
            @endphp
            <!-- Floating Filter Card (-mt-8/-mt-10 + Toggle Filter di HP) -->
            <form
                method="GET"
                action="{{ route('paket.index') }}"
                x-data="{ mobileFilterOpen: @js($hasExtraPaketFilter) }"
                class="-mt-8 sm:-mt-10 rounded-2xl sm:rounded-3xl bg-white p-3.5 sm:p-6 shadow-lift mb-4 sm:mb-6 grid gap-3 sm:gap-4 sm:grid-cols-[1.6fr_1fr_1fr_auto] sm:items-end"
            >
                @if ($activeTema !== '')
                    <input type="hidden" name="tema" value="{{ $activeTema }}">
                @endif

                <div>
                    <label for="q" class="hidden sm:block text-xs font-bold text-stone-700 mb-1.5">Cari Aktivitas atau Desa</label>
                    <div class="flex items-center gap-2">
                        <div class="relative flex-1">
                            <span class="material-symbols-outlined absolute left-3 top-2.5 sm:top-3 text-stone-400 text-lg">search</span>
                            <input
                                id="q"
                                type="text"
                                name="q"
                                value="{{ $filters['q'] ?? '' }}"
                                placeholder="Cari curug, tenun, desa..."
                                class="field pl-9 sm:pl-10"
                            >
                        </div>
                        <button
                            type="button"
                            @click="mobileFilterOpen = !mobileFilterOpen"
                            :class="mobileFilterOpen ? 'bg-[#13391b] text-white' : 'bg-[#faf9f5] text-stone-700 hover:bg-stone-100'"
                            class="sm:hidden inline-flex items-center gap-1 rounded-xl px-3 py-2.5 text-xs font-bold transition shrink-0 cursor-pointer"
                        >
                            <span class="material-symbols-outlined text-base">tune</span>
                            <span>Filter</span>
                        </button>
                    </div>
                </div>

                <div :class="mobileFilterOpen ? 'grid grid-cols-2 gap-2.5 sm:contents' : 'hidden sm:contents'">
                    <div>
                        <label for="durasi" class="block text-[11px] sm:text-xs font-bold text-stone-700 mb-1">Durasi</label>
                        <select id="durasi" name="durasi" class="field">
                            <option value="">Semua Durasi</option>
                            @foreach ($durations as $durasi)
                                <option value="{{ $durasi }}" @selected(($filters['durasi'] ?? '') === $durasi)>{{ $durasi }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="sort" class="block text-[11px] sm:text-xs font-bold text-stone-700 mb-1">Urutkan</label>
                        <select id="sort" name="sort" class="field">
                            <option value="terbaru" @selected(($filters['sort'] ?? 'terbaru') === 'terbaru')>Terbaru</option>
                            <option value="termurah" @selected(($filters['sort'] ?? '') === 'termurah')>Harga Terendah</option>
                            <option value="termahal" @selected(($filters['sort'] ?? '') === 'termahal')>Harga Tertinggi</option>
                        </select>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <button
                        type="submit"
                        class="flex-1 sm:flex-none inline-flex items-center justify-center gap-1.5 rounded-full bg-[#13391b] hover:bg-[#0e2c14] px-5 py-2.5 sm:py-3 text-xs font-bold text-white shadow-xs transition cursor-pointer"
                    >
                        <span class="material-symbols-outlined text-sm">search</span>
                        <span>Terapkan</span>
                    </button>
                    @if (! empty($filters['q']) || ! empty($filters['durasi']) || $activeTema !== '' || ($filters['sort'] ?? 'terbaru') !== 'terbaru')
                        <a
                            href="{{ route('paket.index') }}"
                            class="inline-flex items-center justify-center rounded-full bg-[#faf9f5] hover:bg-stone-200 px-4 py-2.5 sm:py-3 text-xs font-bold text-stone-700 transition"
                        >
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            <!-- Theme Mood Pills (1 Baris Horizontal Scroll di HP) -->
            <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-1 mb-5 sm:mb-8 -mx-3 px-3 sm:mx-0 sm:px-0 sm:flex-wrap">
                <span class="hidden sm:inline text-xs font-bold uppercase tracking-wider text-stone-500 mr-1">Tema Aktivitas:</span>
                @foreach ($temaList as $key => $item)
                    @php
                        $params = array_filter(array_merge(request()->query(), ['tema' => $key ?: null, 'page' => null]));
                        $isActive = $activeTema === $key;
                    @endphp
                    <a
                        href="{{ route('paket.index', $params) }}"
                        class="shrink-0 inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 sm:px-4 sm:py-2 text-[11px] sm:text-xs font-bold transition shadow-soft {{ $isActive ? 'bg-[#13391b] text-white' : 'bg-white text-stone-700 hover:bg-emerald-50 hover:text-[#13391b]' }}"
                    >
                        <span class="material-symbols-outlined text-sm {{ $isActive ? 'text-orange-300' : 'text-[#ea580c]' }}">{{ $item['icon'] }}</span>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </div>

            <!-- Daftar Paket -->
            @if ($packages->isEmpty())
                <div class="rounded-3xl bg-white p-12 text-center shadow-soft">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-emerald-50 text-[#13391b] mb-4">
                        <span class="material-symbols-outlined text-3xl">hiking</span>
                    </div>
                    <h2 class="text-lg font-extrabold text-stone-900">Paket Wisata Belum Ditemukan</h2>
                    <p class="mt-1 text-xs sm:text-sm text-stone-500 max-w-md mx-auto">
                        Coba kata kunci atau tema aktivitas lain untuk menjelajahi pengalaman desa wisata lainnya.
                    </p>
                    <a href="{{ route('paket.index') }}" class="mt-5 inline-flex items-center gap-1.5 rounded-full bg-[#13391b] px-5 py-2.5 text-xs font-bold text-white">
                        Lihat Semua Aktivitas
                    </a>
                </div>
            @else
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($packages as $package)
                        <article class="rounded-3xl bg-white overflow-hidden shadow-soft hover:shadow-lift transition-all duration-300 flex flex-col justify-between group hover:-translate-y-1">
                            <div>
                                <a href="{{ route('paket.show', $package) }}" class="block relative aspect-[16/10] overflow-hidden bg-stone-100">
                                    <img
                                        src="{{ $package->coverPhoto() }}"
                                        alt="{{ $package->nama_paket }}"
                                        class="h-full w-full object-cover group-hover:scale-105 transition-transform duration-500"
                                        loading="lazy"
                                    >
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>
                                    <span class="absolute top-3 left-3 inline-flex items-center gap-1 rounded-full bg-white/95 px-3 py-1 text-xs font-bold text-stone-900 shadow-sm">
                                        <span class="material-symbols-outlined text-[14px] text-[#ea580c]">schedule</span>
                                        <span>{{ $package->durasi }}</span>
                                    </span>
                                    <span class="absolute top-3 right-3 inline-flex items-center gap-1 rounded-full bg-[#13391b]/95 px-3 py-1 text-[11px] font-bold text-white shadow-sm">
                                        <span class="material-symbols-outlined text-[13px] text-orange-300">bed</span>
                                        <span>{{ $package->homestay->kamar_tersedia_count ?? 0 }} kamar siap</span>
                                    </span>
                                    <div class="absolute bottom-3 left-3 inline-flex items-center gap-1.5 rounded-full bg-black/55 backdrop-blur-xs px-3 py-1 text-[11px] font-semibold text-white">
                                        <span class="material-symbols-outlined text-xs text-emerald-300">verified_user</span>
                                        <span>Pemandu: {{ $package->homestay->pemilik->nama_pemilik ?? 'Warga Desa' }}</span>
                                    </div>
                                </a>

                                <div class="p-6">
                                    <a href="{{ route('homestay.show', $package->homestay) }}" class="inline-flex items-center gap-1 text-[11px] font-bold uppercase tracking-wider text-[#ea580c] hover:underline">
                                        <span class="material-symbols-outlined text-xs">home_work</span>
                                        <span>{{ $package->homestay->nama_homestay }}</span>
                                    </a>

                                    <h2 class="mt-1.5 text-lg font-extrabold text-stone-900 group-hover:text-[#13391b] transition-colors">
                                        <a href="{{ route('paket.show', $package) }}">{{ $package->nama_paket }}</a>
                                    </h2>

                                    <p class="mt-1 flex items-center gap-1 text-xs text-stone-500">
                                        <span class="material-symbols-outlined text-sm text-[#13391b]">location_on</span>
                                        <span class="truncate">{{ $package->homestay->alamat }}</span>
                                    </p>

                                    <p class="mt-3 text-xs text-stone-600 leading-relaxed line-clamp-3">
                                        {{ $package->deskripsi }}
                                    </p>
                                </div>
                            </div>

                            <div class="px-6 py-4 bg-[#faf9f5] flex items-center justify-between gap-3">
                                <div>
                                    <span class="text-lg font-extrabold text-[#13391b]">{{ rupiah($package->harga) }}</span>
                                    <span class="text-[11px] text-stone-500">/ peserta</span>
                                </div>

                                <div class="flex items-center gap-2">
                                    <a
                                        href="{{ route('paket.show', $package) }}"
                                        class="inline-flex items-center gap-1.5 rounded-full bg-white hover:bg-stone-100 px-3.5 py-2 text-xs font-bold text-stone-800 shadow-2xs transition"
                                    >
                                        <span class="material-symbols-outlined text-sm text-[#13391b]">visibility</span>
                                        <span>Detail</span>
                                    </a>
                                    <a
                                        href="{{ route('paket.show', $package) }}#pilih-kamar"
                                        class="inline-flex items-center gap-1.5 rounded-full bg-[#13391b] hover:bg-[#0e2c14] px-4 py-2 text-xs font-bold text-white shadow-xs transition"
                                    >
                                        <span class="material-symbols-outlined text-sm text-orange-300">shopping_bag</span>
                                        <span>Pesan</span>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-10">
                    <x-pagination :paginator="$packages" />
                </div>
            @endif
        </div>
    </section>
@endsection
