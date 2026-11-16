@extends('layouts.app')

@section('title', 'Katalog Homestay')
@section('meta_description', 'Cari dan pesan homestay terverifikasi di desa wisata binaan Pokdarwis berdasarkan nama, kota destinasi, harga, kapasitas, dan fasilitas.')

@section('content')
    <!-- Atmospheric Top Header Banner -->
    <section class="relative overflow-hidden bg-[#0e2a14] text-white">
        <img
            src="https://images.unsplash.com/photo-1587061949409-02df41d5e562?auto=format&fit=crop&w=1800&q=80"
            alt="Suasana asri homestay desa wisata"
            class="animate-hero-kenburns absolute inset-0 h-full w-full object-cover opacity-40"
        >
        <div class="absolute inset-0 bg-gradient-to-r from-[#0d2712]/90 via-[#13391b]/75 to-[#0e2a14]/65"></div>
        <div class="absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-[#faf9f5] to-transparent"></div>

        <div class="relative z-10 mx-auto max-w-7xl px-4 pt-7 pb-14 sm:px-6 lg:px-8 sm:pt-12 lg:pb-24 animate-fade-up">
            <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4 sm:gap-6">
                <div class="max-w-3xl">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 backdrop-blur-xs text-orange-300 text-[10px] sm:text-xs font-bold uppercase tracking-wider mb-2.5 sm:mb-3">
                        <span class="material-symbols-outlined text-sm">explore</span>
                        <span>Jelajahi Desa Wisata Mitra Pokdarwis</span>
                    </span>
                    <h1 class="text-2xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-tight leading-tight">
                        Temukan Homestay Asri Pilihan Warga Lokal
                    </h1>
                    <p class="mt-2 sm:mt-3 text-xs sm:text-base text-emerald-100/90 leading-relaxed max-w-2xl">
                        Setiap homestay telah melewati kurasi resmi pengelola desa wisata dengan kalender real-time yang langsung mendukung warga lokal.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2 sm:gap-3 shrink-0">
                    <a
                        href="{{ route('radar.index') }}"
                        class="inline-flex items-center gap-1.5 rounded-full bg-[#ea580c] hover:bg-[#c2410c] px-4 py-2 sm:px-5 sm:py-3 text-xs font-bold text-white shadow-md transition"
                    >
                        <span class="material-symbols-outlined text-sm sm:text-base">radar</span>
                        <span>Cari via Radar AR</span>
                    </a>
                    <a
                        href="{{ route('paket.index') }}"
                        class="inline-flex items-center gap-1.5 rounded-full bg-white/15 hover:bg-white/25 backdrop-blur-xs px-4 py-2 sm:px-5 sm:py-3 text-xs font-bold text-white transition"
                    >
                        <span class="material-symbols-outlined text-sm sm:text-base text-orange-300">local_activity</span>
                        <span>Paket Wisata</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content with Low-Opacity Nature Canvas Backdrop -->
    <section class="relative overflow-hidden">
        <div class="pointer-events-none absolute inset-0 z-0">
            <img
                src="https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=1800&q=80"
                alt=""
                aria-hidden="true"
                class="h-full w-full object-cover opacity-[0.06]"
            >
            <div class="absolute inset-0 bg-gradient-to-b from-[#faf9f5] via-transparent to-[#faf9f5]"></div>
        </div>

        <div class="relative z-10 mx-auto max-w-7xl px-3 pb-12 sm:px-6 lg:px-8 sm:pb-14">
            @php
                $hasExtraFilter = ! empty($filters['kota']) || ! empty($filters['harga_max']) || ! empty($filters['kapasitas']) || ! empty($selectedFacilities);
            @endphp
            <!-- Floating Filter Form (Ringkas di Mobile dengan Toggle Filter Lanjutan) -->
            <form
                method="GET"
                action="{{ route('homestay.index') }}"
                x-data="{ mobileFilterOpen: @js($hasExtraFilter) }"
                class="-mt-8 sm:-mt-10 rounded-2xl sm:rounded-3xl bg-white p-3.5 sm:p-6 shadow-lift"
            >
                <div class="grid gap-3 lg:grid-cols-[1.2fr_0.9fr_0.9fr_0.8fr_auto] lg:items-end">
                    <div>
                        <label for="q" class="hidden sm:block text-xs font-bold text-stone-600 uppercase tracking-wider mb-1.5">Nama / Kata Kunci</label>
                        <div class="flex items-center gap-2">
                            <div class="relative flex-1 flex items-center">
                                <span class="material-symbols-outlined absolute left-3 text-stone-400 text-lg">search</span>
                                <input
                                    id="q"
                                    type="text"
                                    name="q"
                                    value="{{ $filters['q'] ?? '' }}"
                                    placeholder="Cari nama homestay atau daerah..."
                                    class="field pl-9 sm:pl-10"
                                />
                            </div>
                            <button
                                type="button"
                                @click="mobileFilterOpen = !mobileFilterOpen"
                                :class="mobileFilterOpen ? 'bg-[#13391b] text-white' : 'bg-[#faf9f5] text-stone-700 hover:bg-stone-100'"
                                class="lg:hidden inline-flex items-center gap-1 rounded-xl px-3 py-2.5 text-xs font-bold transition shrink-0 cursor-pointer"
                            >
                                <span class="material-symbols-outlined text-base">tune</span>
                                <span>Filter</span>
                            </button>
                        </div>
                    </div>

                    <div :class="mobileFilterOpen ? 'block' : 'hidden lg:block'">
                        <label for="kota" class="block text-[11px] sm:text-xs font-bold text-stone-600 uppercase tracking-wider mb-1">Destinasi / Daerah</label>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined absolute left-3 text-[#13391b] text-lg">location_on</span>
                            <select id="kota" name="kota" class="field pl-9 sm:pl-10 font-semibold cursor-pointer">
                                <option value="">Semua Daerah</option>
                                <option value="Banyumas" @selected(($filters['kota'] ?? '') === 'Banyumas')>Banyumas / Baturraden</option>
                                <option value="Bali" @selected(($filters['kota'] ?? '') === 'Bali')>Bali (Penglipuran &amp; Jatiluwih)</option>
                                <option value="Yogyakarta" @selected(($filters['kota'] ?? '') === 'Yogyakarta')>Yogyakarta (Menoreh)</option>
                                <option value="Bandung" @selected(($filters['kota'] ?? '') === 'Bandung')>Bandung (Pangalengan)</option>
                                <option value="Lombok" @selected(($filters['kota'] ?? '') === 'Lombok')>Lombok (Sade &amp; Sembalun)</option>
                            </select>
                        </div>
                    </div>

                    <div :class="mobileFilterOpen ? 'grid grid-cols-2 gap-2.5 lg:contents' : 'hidden lg:contents'">
                        <div>
                            <label for="harga_max" class="block text-[11px] sm:text-xs font-bold text-stone-600 uppercase tracking-wider mb-1">Harga Maksimal</label>
                            <div class="relative flex items-center">
                                <span class="material-symbols-outlined absolute left-3 text-stone-400 text-lg">payments</span>
                                <input
                                    id="harga_max"
                                    type="number"
                                    min="0"
                                    step="50000"
                                    name="harga_max"
                                    value="{{ $filters['harga_max'] ?? '' }}"
                                    placeholder="300000"
                                    class="field pl-9 sm:pl-10"
                                />
                            </div>
                        </div>

                        <div>
                            <label for="kapasitas" class="block text-[11px] sm:text-xs font-bold text-stone-600 uppercase tracking-wider mb-1">Kapasitas</label>
                            <div class="relative flex items-center">
                                <span class="material-symbols-outlined absolute left-3 text-stone-400 text-lg">group</span>
                                <select id="kapasitas" name="kapasitas" class="field pl-9 sm:pl-10 font-semibold cursor-pointer">
                                    <option value="">Semua</option>
                                    @foreach ([1, 2, 3, 4] as $capacity)
                                        <option value="{{ $capacity }}" @selected((int) ($filters['kapasitas'] ?? 0) === $capacity)>{{ $capacity }} Tamu+</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="flex gap-2 lg:pb-0.5">
                        <button
                            type="submit"
                            class="flex-1 lg:flex-none inline-flex items-center justify-center gap-1.5 px-5 py-2.5 sm:py-3 rounded-full bg-[#13391b] hover:bg-[#0e2c14] text-white text-xs font-bold shadow-xs transition-all cursor-pointer"
                        >
                            <span class="material-symbols-outlined text-sm">search</span>
                            <span>Cari / Terapkan</span>
                        </button>
                        @if ($hasExtraFilter || ! empty($filters['q']) || ! empty($filters['suasana']))
                            <a
                                href="{{ route('homestay.index') }}"
                                class="inline-flex items-center justify-center px-4 py-2.5 sm:py-3 rounded-full bg-[#faf9f5] hover:bg-stone-200 text-stone-700 text-xs font-bold transition-colors cursor-pointer"
                            >
                                Reset
                            </a>
                        @endif
                    </div>
                </div>

                @if ($facilities->isNotEmpty())
                    <!-- Fasilitas Checkboxes (Tampil hanya jika data fasilitas ada) -->
                    <fieldset :class="mobileFilterOpen ? 'block' : 'hidden lg:block'" class="mt-4 border-t border-stone-100 pt-3.5">
                        <legend class="text-[11px] sm:text-xs font-bold text-stone-600 uppercase tracking-wider mb-2">Fasilitas Diinginkan</legend>
                        <div class="flex flex-wrap gap-1.5 sm:gap-2">
                            @foreach ($facilities as $facility)
                                <label class="inline-flex cursor-pointer items-center gap-1.5 sm:gap-2 rounded-full bg-[#faf9f5] px-3 py-1.5 text-[11px] sm:text-xs font-semibold text-stone-700 hover:bg-emerald-50 hover:text-[#13391b] transition">
                                    <input
                                        type="checkbox"
                                        name="fasilitas[]"
                                        value="{{ $facility->id_fasilitas }}"
                                        @checked(in_array($facility->id_fasilitas, $selectedFacilities, true))
                                        class="h-3.5 w-3.5 sm:h-4 sm:w-4 rounded border-stone-300 text-[#13391b] focus:ring-emerald-300 cursor-pointer"
                                    />
                                    <span>{{ $facility->nama_fasilitas }}</span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>
                @endif

                @if(!empty($filters['suasana']))
                    <input type="hidden" name="suasana" value="{{ $filters['suasana'] }}">
                @endif
            </form>

            <!-- Curated Village Experience Chips (1 Baris Horizontal Scroll di HP) -->
            <div class="mt-4 sm:mt-6 flex items-center gap-2 overflow-x-auto no-scrollbar pb-1 -mx-3 px-3 sm:mx-0 sm:px-0 sm:flex-wrap">
                <span class="hidden sm:inline text-xs font-bold text-stone-500 uppercase tracking-wider mr-1">Suasana:</span>
                @php
                    $activeSuasana = $filters['suasana'] ?? '';
                    $suasanaList = [
                        '' => ['label' => 'Semua Suasana', 'icon' => 'apps'],
                        'sawah' => ['label' => 'Sawah Terasering', 'icon' => 'grass'],
                        'gunung' => ['label' => 'Lereng Gunung Sejuk', 'icon' => 'landscape'],
                        'budaya' => ['label' => 'Rumah Adat & Budaya', 'icon' => 'holiday_village'],
                        'keluarga' => ['label' => 'Edukasi & Keluarga', 'icon' => 'family_restroom'],
                        'sungai' => ['label' => 'Petualangan Alam', 'icon' => 'forest'],
                    ];
                @endphp
                @foreach ($suasanaList as $key => $item)
                    @php
                        $params = array_filter(array_merge(request()->query(), ['suasana' => $key ?: null, 'page' => null]));
                        $isActive = ($activeSuasana === $key);
                    @endphp
                    <a
                        href="{{ route('homestay.index', $params) }}"
                        class="shrink-0 inline-flex items-center gap-1.5 px-3 py-1.5 sm:px-4 sm:py-2 rounded-full text-[11px] sm:text-xs font-bold transition-all shadow-soft {{ $isActive ? 'bg-[#13391b] text-white' : 'bg-white text-stone-700 hover:bg-emerald-50 hover:text-[#13391b]' }}"
                    >
                        <span class="material-symbols-outlined text-sm {{ $isActive ? 'text-orange-300' : 'text-[#ea580c]' }}">{{ $item['icon'] }}</span>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </div>

            <!-- Search Result Header -->
            <div class="mt-5 sm:mt-8 flex items-end justify-between gap-2">
                <div>
                    <p class="text-[11px] sm:text-xs font-bold uppercase tracking-wider text-[#ea580c]">Hasil Pencarian</p>
                    <h2 class="mt-0.5 text-xl sm:text-2xl font-extrabold text-stone-900">
                        {{ $homestays->total() }} Homestay Ditemukan
                    </h2>
                </div>
                @if ($homestays->total() > 0)
                    <p class="text-[11px] sm:text-xs text-stone-500 font-medium">Hal {{ $homestays->currentPage() }}/{{ $homestays->lastPage() }}</p>
                @endif
            </div>

            <!-- Cards Grid -->
            @if ($homestays->isEmpty())
                <div class="mt-8 rounded-3xl bg-white p-12 text-center shadow-soft">
                    <div class="w-14 h-14 mx-auto rounded-full bg-emerald-50 flex items-center justify-center text-[#13391b] mb-3">
                        <span class="material-symbols-outlined text-3xl">home_work</span>
                    </div>
                    <h3 class="text-lg font-bold text-stone-900">Belum ada homestay yang cocok</h3>
                    <p class="mt-1 text-sm text-stone-500 max-w-md mx-auto">
                        Coba longgarkan filter harga, kapasitas, atau fasilitas. Anda juga bisa mencari dengan kata kunci lain.
                    </p>
                    <div class="mt-5">
                        <a href="{{ route('homestay.index') }}" class="inline-flex items-center gap-1 px-5 py-2.5 rounded-full bg-[#13391b] text-white text-xs font-bold shadow-xs hover:bg-[#0e2c14]">
                            Hapus Semua Filter
                        </a>
                    </div>
                </div>
            @else
                <div class="mt-6 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($homestays as $homestay)
                        <x-homestay-card :homestay="$homestay" />
                    @endforeach
                </div>

                <div class="mt-8">
                    <x-pagination :paginator="$homestays" />
                </div>
            @endif
        </div>
    </section>
@endsection
