<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
    <title>Radar AR Banyumas — HomeStay Go</title>
    <meta name="description" content="Temukan homestay desa wisata, villa, dan Pos Pokdarwis Banyumas secara langsung menggunakan Kamera AR, Kompas, Rute Peta, dan Google Maps." />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet" />

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            background-color: #faf9f5;
            overscroll-behavior: none;
        }
        [x-cloak] {
            display: none !important;
        }
        .leaflet-container {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            z-index: 10;
        }
    </style>
</head>
<body class="bg-[#faf9f5] text-stone-900 antialiased overflow-hidden select-none">

<div class="h-[100dvh] w-full flex flex-col overflow-hidden">
    <!-- Konsisten dengan Navbar Utama di Tablet/Desktop, full-screen camera mode di Mobile -->
    <x-navbar class="hidden sm:block" />

    <div
        x-data="radarApp()"
        x-init="init()"
        class="relative flex-1 flex flex-col overflow-hidden min-h-0"
    >
        <!-- ============================================================
             SUB-HEADER KONTROL RADAR (Ringkas di Mobile, Lega untuk Kamera)
        ============================================================= -->
        <div class="relative z-40 shrink-0 bg-white/95 backdrop-blur-md shadow-soft px-3 sm:px-6 lg:px-8 py-2 sm:py-2.5">
            <div class="max-w-7xl mx-auto flex flex-col gap-1.5 sm:gap-2">
                <!-- Baris 1: Back (Mobile), Mode Switch, Pencarian & Lokasi GPS/Preset -->
                <div class="flex items-center justify-between gap-2">
                    <!-- Kiri: Back (Mobile) + Segmented Mode Toggle -->
                    <div class="flex items-center gap-2 sm:gap-3 min-w-0">
                        <a
                            href="{{ route('home') }}"
                            class="sm:hidden inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-stone-100 hover:bg-stone-200 text-stone-700 transition"
                            aria-label="Kembali ke Beranda"
                        >
                            <span class="material-symbols-outlined text-lg">arrow_back</span>
                        </a>

                        <div class="inline-flex items-center rounded-full bg-stone-100 p-0.5 sm:p-1">
                            <button
                                type="button"
                                @click="switchMode('ar')"
                                :class="mode === 'ar' ? 'bg-[#13391b] text-white shadow-sm' : 'text-stone-600 hover:text-stone-900'"
                                class="inline-flex items-center gap-1 sm:gap-1.5 rounded-full px-3 py-1.5 sm:px-4 text-[11px] sm:text-xs font-bold transition-all whitespace-nowrap"
                            >
                                <span class="material-symbols-outlined text-sm">videocam</span>
                                <span>Kamera AR</span>
                            </button>
                            <button
                                type="button"
                                @click="switchMode('map')"
                                :class="mode === 'map' ? 'bg-[#13391b] text-white shadow-sm' : 'text-stone-600 hover:text-stone-900'"
                                class="inline-flex items-center gap-1 sm:gap-1.5 rounded-full px-3 py-1.5 sm:px-4 text-[11px] sm:text-xs font-bold transition-all whitespace-nowrap"
                            >
                                <span class="material-symbols-outlined text-sm">map</span>
                                <span>Peta &amp; Rute</span>
                            </button>
                        </div>

                        <span
                            class="hidden md:inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-[#13391b]"
                        >
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span>
                            <span x-text="`${stats.total} titik (${stats.bookable} booking)`"></span>
                        </span>
                    </div>

                    <!-- Tengah/Kanan: Cari, Lokasi Acuan & GPS -->
                    <div class="flex items-center justify-end gap-1.5 sm:gap-2 shrink-0">
                        <div class="relative hidden sm:block w-52 lg:w-64">
                            <span class="material-symbols-outlined text-base text-stone-400 absolute left-3.5 top-1/2 -translate-y-1/2">search</span>
                            <input
                                type="text"
                                x-model="filters.q"
                                @input.debounce.300ms="fetchShelters()"
                                placeholder="Cari homestay atau pos wisata..."
                                class="w-full rounded-full bg-stone-100 pl-9 pr-4 py-2 text-xs font-medium text-stone-800 placeholder:text-stone-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-200 transition"
                            />
                        </div>

                        <select
                            x-model="selectedPresetSlug"
                            @change="applyPreset(selectedPresetSlug)"
                            class="hidden sm:block max-w-[200px] truncate rounded-full bg-stone-100 px-3.5 py-2 text-xs font-semibold text-stone-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-200 cursor-pointer"
                            title="Pilih Titik Acuan Wilayah"
                        >
                            <option value="custom" x-show="selectedPresetSlug === 'custom'" x-text="locationLabel"></option>
                            @foreach ($presets as $preset)
                                <option value="{{ $preset['key'] }}">{{ $preset['label'] }}</option>
                            @endforeach
                        </select>

                        <button
                            type="button"
                            @click="requestGps()"
                            :disabled="gpsLoading"
                            class="inline-flex items-center gap-1.5 rounded-full bg-orange-50 hover:bg-orange-100 px-2.5 py-1.5 sm:px-3.5 sm:py-2 text-xs font-bold text-[#ea580c] transition disabled:opacity-60"
                            title="Gunakan Lokasi GPS Perangkat"
                        >
                            <span
                                class="material-symbols-outlined text-sm"
                                :class="gpsLoading ? 'animate-spin' : ''"
                                x-text="gpsLoading ? 'progress_activity' : 'my_location'"
                            >my_location</span>
                            <span class="hidden md:inline" x-text="gpsLoading ? 'Mencari...' : 'GPS Saya'"></span>
                        </button>

                        <button
                            type="button"
                            @click="showFilterBar = !showFilterBar"
                            :class="showFilterBar ? 'bg-[#13391b] text-white' : 'bg-stone-100 text-stone-700 hover:bg-stone-200'"
                            class="inline-flex items-center gap-1 rounded-full px-2.5 py-1.5 sm:px-3 sm:py-2 text-xs font-bold transition"
                            title="Cari, Wilayah & Filter Lanjutan"
                        >
                            <span class="material-symbols-outlined text-sm">tune</span>
                        </button>
                    </div>
                </div>

                <!-- Baris 2: Filter Kategori Lembut Tanpa Stroke -->
                <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar py-0.5">
                    <button
                        type="button"
                        @click="filters.kategori = ''; fetchShelters()"
                        :class="filters.kategori === '' ? 'bg-[#13391b] text-white shadow-xs' : 'bg-stone-100 text-stone-700 hover:bg-stone-200/80'"
                        class="shrink-0 rounded-full px-3 py-1 sm:px-3.5 sm:py-1.5 text-[11px] font-bold transition"
                    >
                        Semua (<span x-text="stats.total"></span>)
                    </button>

                    <button
                        type="button"
                        @click="filters.booking_only = !filters.booking_only; fetchShelters()"
                        :class="filters.booking_only ? 'bg-[#ea580c] text-white shadow-xs' : 'bg-orange-50 text-[#ea580c] hover:bg-orange-100'"
                        class="shrink-0 inline-flex items-center gap-1 rounded-full px-3 py-1 sm:px-3.5 sm:py-1.5 text-[11px] font-bold transition"
                    >
                        <span class="material-symbols-outlined text-xs">book_online</span>
                        <span>Bisa Booking</span>
                    </button>

                    @foreach ($categories as $category)
                        <button
                            type="button"
                            @click="filters.kategori = @js($category); fetchShelters()"
                            :class="filters.kategori === @js($category) ? 'bg-[#13391b] text-white shadow-xs' : 'bg-stone-100 text-stone-700 hover:bg-stone-200/80'"
                            class="shrink-0 rounded-full px-3 py-1 sm:px-3.5 sm:py-1.5 text-[11px] font-bold transition"
                        >
                            {{ $category }}
                        </button>
                    @endforeach
                </div>

                <!-- Drawer Tambahan Mobile Search, Wilayah & Radius -->
                <div
                    x-show="showFilterBar"
                    x-transition
                    x-cloak
                    class="flex flex-wrap items-center gap-2 pt-1"
                >
                    <div class="relative flex-1 min-w-[180px] sm:hidden">
                        <span class="material-symbols-outlined text-base text-stone-400 absolute left-3 top-1/2 -translate-y-1/2">search</span>
                        <input
                            type="text"
                            x-model="filters.q"
                            @input.debounce.300ms="fetchShelters()"
                            placeholder="Cari homestay atau desa..."
                            class="w-full rounded-full bg-stone-100 pl-9 pr-4 py-1.5 text-xs font-medium text-stone-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-200"
                        />
                    </div>
                    <select
                        x-model="selectedPresetSlug"
                        @change="applyPreset(selectedPresetSlug)"
                        class="sm:hidden w-full rounded-full bg-stone-100 px-3.5 py-1.5 text-xs font-semibold text-stone-700 focus:bg-white focus:outline-none cursor-pointer"
                        title="Pilih Titik Acuan Wilayah"
                    >
                        <option value="custom" x-show="selectedPresetSlug === 'custom'" x-text="locationLabel"></option>
                        @foreach ($presets as $preset)
                            <option value="{{ $preset['key'] }}">{{ $preset['label'] }}</option>
                        @endforeach
                    </select>
                    <select
                        x-model="filters.radius"
                        @change="fetchShelters()"
                        class="flex-1 sm:flex-none rounded-full bg-stone-100 px-3.5 py-1.5 sm:py-2 text-xs font-semibold text-stone-700 focus:bg-white focus:outline-none cursor-pointer"
                    >
                        <option value="">Radius: Semua Jarak</option>
                        <option value="2">Dalam radius 2 km</option>
                        <option value="5">Dalam radius 5 km</option>
                        <option value="10">Dalam radius 10 km</option>
                        <option value="25">Dalam radius 25 km</option>
                    </select>
                    <button
                        type="button"
                        @click="resetFilters()"
                        class="rounded-full bg-stone-100 hover:bg-stone-200 px-3.5 py-1.5 sm:py-2 text-xs font-bold text-stone-600 transition"
                    >
                        Reset Filter
                    </button>
                </div>
            </div>
        </div>

        <!-- ============================================================
             AREA KONTEN UTAMA (KAMERA AR vs PETA & RUTE)
        ============================================================= -->
        <main class="relative flex-1 overflow-hidden">

            <!-- MODE 1: LIVE KAMERA AR -->
            <section
                x-show="mode === 'ar'"
                class="relative h-full w-full overflow-hidden bg-gradient-to-b from-[#17361f] via-[#22462b] to-[#0f2214]"
            >
                <!-- Live Video Kamera -->
                <video
                    x-ref="cameraVideo"
                    autoplay
                    playsinline
                    muted
                    x-show="cameraStatus === 'active'"
                    class="absolute inset-0 h-full w-full object-cover"
                ></video>

                <!-- Fallback jika kamera tidak tersedia -->
                <div
                    x-show="cameraStatus !== 'active'"
                    class="absolute inset-0 flex flex-col items-center justify-center px-6 text-center pointer-events-none"
                >
                    <div class="max-w-md rounded-3xl bg-white/95 backdrop-blur-md p-6 text-stone-900 shadow-2xl pointer-events-auto">
                        <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-orange-100 text-[#ea580c]">
                            <span class="material-symbols-outlined text-2xl">photo_camera</span>
                        </div>
                        <h2 class="text-sm font-extrabold text-stone-900" x-text="cameraStatus === 'starting' ? 'Membuka Kamera Perangkat...' : 'Simulasi Latar Kamera AR'"></h2>
                        <p class="mt-1.5 text-xs text-stone-600 leading-relaxed" x-text="cameraError || 'Izinkan akses kamera agar kartu lokasi menyatu dengan pemandangan nyata, atau beralih ke Peta & Rute.'"></p>
                        <div class="mt-4 flex items-center justify-center gap-2 flex-wrap">
                            <button
                                type="button"
                                @click="startCamera()"
                                class="inline-flex items-center gap-1.5 rounded-full bg-[#13391b] hover:bg-[#0e2c14] px-4 py-2 text-xs font-bold text-white shadow-sm transition"
                            >
                                <span class="material-symbols-outlined text-sm">videocam</span>
                                <span>Aktifkan Kamera</span>
                            </button>
                            <button
                                type="button"
                                @click="switchMode('map')"
                                class="inline-flex items-center gap-1.5 rounded-full bg-stone-100 hover:bg-stone-200 px-4 py-2 text-xs font-bold text-stone-800 transition"
                            >
                                <span class="material-symbols-outlined text-sm text-[#ea580c]">directions</span>
                                <span>Buka Peta &amp; Rute</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Gradient halus agar kartu & teks tetap terbaca di atas video terang -->
                <div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-black/30 via-transparent to-black/50"></div>

                <!-- Interactive Pan Layer -->
                <div
                    @pointerdown="startPan($event)"
                    @pointermove="movePan($event)"
                    @pointerup="endPan()"
                    @pointercancel="endPan()"
                    class="relative z-10 h-full w-full touch-pan-y cursor-grab active:cursor-grabbing"
                >
                    <!-- Kompas Atas (Bersih, ringkas di HP) -->
                    <div class="relative z-20 mx-auto max-w-md px-2.5 pt-2 sm:pt-3 pointer-events-none">
                        <div class="rounded-full bg-white/95 backdrop-blur-md px-2.5 py-1.5 sm:px-3.5 sm:py-2 shadow-xl flex items-center justify-between gap-2 pointer-events-auto">
                            <div class="flex items-center gap-2 min-w-0">
                                <span class="inline-flex h-7 w-7 sm:h-8 sm:w-8 shrink-0 items-center justify-center rounded-full bg-[#13391b] text-white text-[11px] sm:text-xs font-extrabold" x-text="cardinalFromDeg(displayHeading)"></span>
                                <div class="min-w-0">
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-xs font-extrabold text-stone-900" x-text="Math.round(displayHeading) + '°'"></span>
                                        <span class="text-[10px] sm:text-[11px] font-medium text-stone-500 truncate" x-text="compassSource === 'sensor' ? 'Kompas Aktif' : 'Geser layar'"></span>
                                    </div>
                                    <template x-if="activeTarget">
                                        <div class="text-[10px] font-bold text-[#ea580c] truncate" x-text="`${activeTarget.nama} • ${turnCueText(targetDelta)}`"></div>
                                    </template>
                                </div>
                            </div>

                            <div class="flex items-center gap-1 shrink-0">
                                <button
                                    type="button"
                                    x-show="needsIosPermission"
                                    @click="requestCompassPermission()"
                                    class="inline-flex items-center gap-1 rounded-full bg-[#ea580c] px-2.5 py-1 sm:px-3 sm:py-1.5 text-[10px] sm:text-[11px] font-bold text-white shadow-xs"
                                >
                                    <span>Kompas</span>
                                </button>
                                <button
                                    type="button"
                                    @click="rotateHeading(-25)"
                                    class="inline-flex h-7 w-7 sm:h-8 sm:w-8 items-center justify-center rounded-full bg-stone-100 hover:bg-stone-200 text-stone-700 transition"
                                    title="Putar Kiri"
                                >
                                    <span class="material-symbols-outlined text-base">chevron_left</span>
                                </button>
                                <button
                                    type="button"
                                    @click="rotateHeading(25)"
                                    class="inline-flex h-7 w-7 sm:h-8 sm:w-8 items-center justify-center rounded-full bg-stone-100 hover:bg-stone-200 text-stone-700 transition"
                                    title="Putar Kanan"
                                >
                                    <span class="material-symbols-outlined text-base">chevron_right</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Stage Kartu Floating AR -->
                    <div class="pointer-events-none absolute inset-x-0 top-14 bottom-24 sm:top-20 sm:bottom-36 overflow-hidden">
                        <div
                            x-show="loading"
                            class="absolute left-1/2 top-4 -translate-x-1/2 rounded-full bg-white/95 px-4 py-1.5 text-xs font-bold text-[#13391b] shadow-lg flex items-center gap-2"
                        >
                            <span class="material-symbols-outlined text-sm animate-spin text-[#ea580c]">progress_activity</span>
                            <span>Memindai lokasi...</span>
                        </div>

                        <!-- Kartu AR Bersih (Solid bg-white/95, Zero Stroke, Anti-Overlap 2D) -->
                        <template x-for="item in visibleArShelters" :key="item.id">
                            <button
                                type="button"
                                @pointerdown.stop
                                @click="selectTarget(item)"
                                :style="item.arStyle"
                                class="pointer-events-auto absolute -translate-x-1/2 -translate-y-1/2 text-left transition-transform duration-150 focus:outline-none"
                            >
                                <div
                                    class="w-40 sm:w-52 rounded-2xl p-2 sm:p-2.5 shadow-2xl backdrop-blur-md transition-all"
                                    :class="activeTarget && activeTarget.id === item.id
                                        ? 'bg-white ring-2 ring-[#ea580c]'
                                        : 'bg-white/95 hover:bg-white'"
                                >
                                    <div class="flex items-center justify-between gap-2">
                                        <div class="flex items-center gap-2 min-w-0">
                                            <span
                                                class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-xl"
                                                :class="item.tipe_shelter === 'pos_wisata' ? 'bg-amber-100 text-amber-800' : 'bg-[#13391b] text-white'"
                                            >
                                                <span class="material-symbols-outlined text-sm" x-text="item.tipe_shelter === 'pos_wisata' ? 'flag' : 'cottage'"></span>
                                            </span>
                                            <div class="min-w-0">
                                                <div class="truncate text-xs font-extrabold text-stone-900" x-text="item.nama"></div>
                                                <div class="truncate text-[10px] font-semibold text-stone-500" x-text="item.kategori"></div>
                                            </div>
                                        </div>
                                        <span
                                            class="shrink-0 rounded-full px-2 py-0.5 text-[10px] font-extrabold"
                                            :class="activeTarget && activeTarget.id === item.id ? 'bg-orange-100 text-[#ea580c]' : 'bg-emerald-50 text-[#13391b]'"
                                            x-text="item.jarak_teks"
                                        ></span>
                                    </div>

                                    <template x-if="item.bisa_booking">
                                        <div class="mt-1.5 flex items-center justify-between rounded-xl bg-orange-50 px-2 py-1 text-[10px] font-bold text-[#ea580c]">
                                            <span>Bisa Booking</span>
                                            <span x-text="item.harga_mulai_teks || ''"></span>
                                        </div>
                                    </template>
                                </div>

                                <!-- Batang Penanda Bawah Halus -->
                                <div class="mx-auto h-3 w-0.5" :class="activeTarget && activeTarget.id === item.id ? 'bg-[#ea580c]' : 'bg-white/80'"></div>
                                <div class="mx-auto h-2 w-2 rounded-full shadow" :class="activeTarget && activeTarget.id === item.id ? 'bg-[#ea580c]' : 'bg-white'"></div>
                            </button>
                        </template>

                        <!-- Jika arah kamera belum menghadap ke titik manapun -->
                        <div
                            x-show="!loading && visibleArShelters.length === 0 && shelters.length > 0"
                            class="pointer-events-auto absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-[min(calc(100vw-2.5rem),280px)] rounded-2xl sm:rounded-3xl bg-white/95 backdrop-blur-md p-4 sm:p-5 text-center shadow-2xl"
                        >
                            <span class="material-symbols-outlined text-2xl sm:text-3xl text-[#ea580c]">explore</span>
                            <p class="mt-1 text-xs font-extrabold text-stone-900">Belum ada lokasi di depan arah ini</p>
                            <p class="mt-1 text-[11px] text-stone-500" x-text="shelters[0] ? `Terdekat mengarah ke ${shelters[0].arah_mata_angin} (${Math.round(shelters[0].bearing)}°).` : ''"></p>
                            <button
                                type="button"
                                x-show="shelters[0]"
                                @click="faceShelter(activeTarget || shelters[0])"
                                class="mt-3 inline-flex items-center gap-1.5 rounded-full bg-[#13391b] hover:bg-[#0e2c14] px-4 py-2 text-xs font-bold text-white shadow-sm transition"
                            >
                                <span class="material-symbols-outlined text-sm text-orange-300">near_me</span>
                                <span x-text="activeTarget ? 'Hadap ke Target' : 'Arahkan ke Terdekat'"></span>
                            </button>
                        </div>

                        <div
                            x-show="!loading && shelters.length === 0"
                            class="pointer-events-auto absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-[min(calc(100vw-2.5rem),280px)] rounded-2xl sm:rounded-3xl bg-white/95 p-4 sm:p-5 text-center shadow-2xl"
                        >
                            <span class="material-symbols-outlined text-3xl text-stone-400">location_off</span>
                            <p class="mt-1 text-xs font-extrabold text-stone-900">Tidak ada lokasi sesuai filter</p>
                            <button
                                type="button"
                                @click="resetFilters()"
                                class="mt-3 rounded-full bg-[#13391b] px-4 py-2 text-xs font-bold text-white"
                            >
                                Tampilkan Semua
                            </button>
                        </div>
                    </div>
                </div>

                <!-- BOTTOM TARGET GUIDANCE SHEET (Ringkas di HP) -->
                <div class="pointer-events-none absolute inset-x-0 bottom-0 z-30 p-2.5 sm:p-4">
                    <div class="pointer-events-auto mx-auto max-w-2xl rounded-2xl sm:rounded-3xl bg-white/95 backdrop-blur-md p-3 sm:p-4 shadow-2xl">
                        <template x-if="activeTarget">
                            <div>
                                <div class="flex items-start justify-between gap-2.5 sm:gap-3">
                                    <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                                        <div class="flex h-10 w-10 sm:h-12 sm:w-12 shrink-0 items-center justify-center rounded-xl sm:rounded-2xl bg-[#13391b] text-white shadow-sm">
                                            <span
                                                class="material-symbols-outlined text-xl sm:text-2xl text-orange-300 transition-transform duration-75"
                                                :style="`transform: rotate(${targetDelta}deg)`"
                                            >navigation</span>
                                        </div>
                                        <div class="min-w-0">
                                            <div class="flex items-center gap-1.5 flex-wrap">
                                                <span
                                                    class="rounded-full px-2.5 py-0.5 text-[10px] font-bold"
                                                    :class="activeTarget.tipe_shelter === 'pos_wisata' ? 'bg-amber-100 text-amber-900' : 'bg-emerald-50 text-[#13391b]'"
                                                    x-text="activeTarget.kategori"
                                                ></span>
                                                <span
                                                    x-show="activeTarget.bisa_booking"
                                                    class="rounded-full bg-orange-100 px-2.5 py-0.5 text-[10px] font-bold text-[#ea580c]"
                                                    x-text="activeTarget.harga_mulai_teks || 'Bisa Booking'"
                                                ></span>
                                            </div>
                                            <h2 class="mt-0.5 text-sm sm:text-base font-extrabold text-stone-900 truncate" x-text="activeTarget.nama"></h2>
                                            <p class="text-[11px] font-medium text-stone-500 truncate" x-text="`${activeTarget.jarak_teks} • ${activeTarget.estimasi_teks} • ${activeTarget.desa}`"></p>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-1.5 shrink-0">
                                        <button
                                            type="button"
                                            @click="detailModalOpen = true"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-stone-100 hover:bg-stone-200 text-stone-700 transition"
                                            title="Info Lengkap"
                                        >
                                            <span class="material-symbols-outlined text-base">info</span>
                                        </button>
                                        <button
                                            type="button"
                                            @click="activeTarget = null"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-stone-100 hover:bg-stone-200 text-stone-500 transition"
                                            title="Tutup"
                                        >
                                            <span class="material-symbols-outlined text-base">close</span>
                                        </button>
                                    </div>
                                </div>

                                <div class="mt-3 flex items-center gap-2 overflow-x-auto no-scrollbar">
                                    <template x-if="activeTarget.bisa_booking && activeTarget.homestay_url">
                                        <a
                                            :href="activeTarget.homestay_url"
                                            class="shrink-0 inline-flex items-center gap-1.5 rounded-full bg-[#13391b] hover:bg-[#0e2c14] px-4 py-2 text-xs font-bold text-white shadow-sm transition"
                                        >
                                            <span class="material-symbols-outlined text-sm text-orange-300">hotel</span>
                                            <span>Pesan Kamar</span>
                                        </a>
                                    </template>

                                    <button
                                        type="button"
                                        @click="openRouteOnMap(activeTarget)"
                                        class="shrink-0 inline-flex items-center gap-1.5 rounded-full bg-[#ea580c] hover:bg-[#c2410c] px-4 py-2 text-xs font-bold text-white shadow-sm transition"
                                    >
                                        <span class="material-symbols-outlined text-sm">alt_route</span>
                                        <span>Rute Peta</span>
                                    </button>

                                    <a
                                        :href="activeTarget.maps_url"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="shrink-0 inline-flex items-center gap-1.5 rounded-full bg-stone-100 hover:bg-stone-200 px-4 py-2 text-xs font-bold text-stone-800 transition"
                                    >
                                        <span class="material-symbols-outlined text-sm text-[#ea580c]">directions</span>
                                        <span>Google Maps</span>
                                    </a>

                                    <template x-if="activeTarget.wa_url">
                                        <a
                                            :href="activeTarget.wa_url"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="shrink-0 inline-flex items-center gap-1.5 rounded-full bg-emerald-50 hover:bg-emerald-100 px-4 py-2 text-xs font-bold text-emerald-800 transition"
                                        >
                                            <span class="material-symbols-outlined text-sm">chat</span>
                                            <span>WhatsApp</span>
                                        </a>
                                    </template>
                                </div>
                            </div>
                        </template>

                        <template x-if="!activeTarget">
                            <div class="flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-stone-900">Sentuh pin di layar untuk melihat rute &amp; booking</p>
                                    <p class="text-[11px] text-stone-500 truncate" x-text="shelters[0] ? `Terdekat: ${shelters[0].nama} (${shelters[0].jarak_teks})` : 'Memuat lokasi Banyumas...'"></p>
                                </div>
                                <button
                                    type="button"
                                    x-show="shelters[0]"
                                    @click="selectTarget(shelters[0]); faceShelter(shelters[0])"
                                    class="shrink-0 inline-flex items-center gap-1.5 rounded-full bg-[#13391b] hover:bg-[#0e2c14] px-4 py-2 text-xs font-bold text-white shadow-sm transition"
                                >
                                    <span class="material-symbols-outlined text-sm text-orange-300">near_me</span>
                                    <span>Kunci Terdekat</span>
                                </button>
                            </div>
                        </template>
                    </div>
                </div>
            </section>

            <!-- MODE 2: PETA INTERAKTIF, RUTE JALAN & DIREKTORI -->
            <section
                x-show="mode === 'map'"
                x-cloak
                class="h-full w-full flex flex-col lg:grid lg:grid-cols-12 overflow-hidden bg-[#faf9f5]"
            >
                <!-- Kiri / Atas: Peta Leaflet -->
                <div class="relative h-[42%] shrink-0 lg:h-full lg:col-span-7 bg-stone-100">
                    <div id="radar-leaflet-map" class="h-full w-full"></div>

                    <!-- Floating Route Info Card saat Rute Aktif -->
                    <template x-if="routeSummary">
                        <div class="absolute top-3 left-14 right-3 sm:right-auto z-20 max-w-sm rounded-2xl bg-white/95 backdrop-blur-md px-4 py-3 shadow-xl">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-[#ea580c]">Rute Menuju Target</span>
                                    <p class="text-xs font-extrabold text-stone-900 truncate" x-text="routeSummary.name"></p>
                                    <p class="mt-0.5 text-[11px] font-semibold text-stone-600" x-text="routeSummary.info"></p>
                                </div>
                                <a
                                    :href="routeSummary.mapsUrl"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="shrink-0 inline-flex items-center gap-1 rounded-full bg-[#13391b] hover:bg-[#0e2c14] px-3 py-1.5 text-[11px] font-bold text-white transition"
                                >
                                    <span>Google Maps</span>
                                    <span class="material-symbols-outlined text-xs">open_in_new</span>
                                </a>
                            </div>
                        </div>
                    </template>

                    <!-- Legenda Peta Bersih -->
                    <div class="absolute bottom-3 left-3 z-20 rounded-full bg-white/95 backdrop-blur-md px-3.5 py-2 text-[11px] shadow-lg flex items-center gap-3">
                        <span class="inline-flex items-center gap-1.5 font-semibold text-stone-700">
                            <span class="h-2.5 w-2.5 rounded-full bg-[#13391b]"></span> Penginapan
                        </span>
                        <span class="inline-flex items-center gap-1.5 font-semibold text-stone-700">
                            <span class="h-2.5 w-2.5 rounded-full bg-amber-500"></span> Pos Wisata
                        </span>
                        <span class="inline-flex items-center gap-1.5 font-semibold text-stone-700">
                            <span class="h-2.5 w-2.5 rounded-full bg-[#ea580c]"></span> Target
                        </span>
                    </div>
                </div>

                <!-- Kanan / Bawah: Daftar Direktori Clean Cards (Tanpa Stroke) -->
                <div class="flex-1 min-h-0 lg:h-full lg:col-span-5 overflow-y-auto p-3 sm:p-5 space-y-3 sm:space-y-3.5 bg-[#faf9f5]">
                    <div class="flex items-center justify-between px-1">
                        <h2 class="text-base font-extrabold text-stone-900">
                            Direktori Lokasi (<span x-text="shelters.length"></span>)
                        </h2>
                        <span class="text-[11px] font-medium text-stone-500">Urut jarak terdekat</span>
                    </div>

                    <template x-for="item in shelters" :key="`list-${item.id}`">
                        <article
                            class="rounded-3xl p-4 sm:p-5 transition-all duration-200 cursor-pointer"
                            :class="activeTarget && activeTarget.id === item.id
                                ? 'bg-white shadow-lift ring-2 ring-[#13391b]/25'
                                : 'bg-white shadow-soft hover:shadow-md'"
                            @click="selectTarget(item)"
                        >
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="flex items-center gap-1.5 flex-wrap">
                                        <span
                                            class="rounded-full px-2.5 py-0.5 text-[10px] font-bold"
                                            :class="item.tipe_shelter === 'pos_wisata' ? 'bg-amber-100 text-amber-900' : 'bg-emerald-50 text-[#13391b]'"
                                            x-text="item.kategori"
                                        ></span>
                                        <span
                                            x-show="item.bisa_booking"
                                            class="rounded-full bg-orange-100 px-2.5 py-0.5 text-[10px] font-bold text-[#ea580c]"
                                        >
                                            Bisa Booking
                                        </span>
                                        <span x-show="item.is_mitra" class="text-[11px] font-bold text-emerald-700">Mitra Pokdarwis</span>
                                    </div>
                                    <h3 class="mt-1.5 text-base font-extrabold text-stone-900 leading-snug" x-text="item.nama"></h3>
                                    <p class="mt-0.5 text-xs font-medium text-stone-500 flex items-center gap-1">
                                        <span class="material-symbols-outlined text-sm text-[#1b4d24]">location_on</span>
                                        <span x-text="`${item.desa}, Kec. ${item.kecamatan}`"></span>
                                    </p>
                                </div>

                                <div class="text-right shrink-0">
                                    <span class="inline-block rounded-2xl bg-emerald-50 px-3 py-1 text-xs font-extrabold text-[#13391b]" x-text="item.jarak_teks"></span>
                                    <p class="mt-1 text-[10px] font-medium text-stone-400" x-text="`${item.arah_mata_angin} (${Math.round(item.bearing)}°)`"></p>
                                </div>
                            </div>

                            <p class="mt-2.5 text-xs text-stone-600 leading-relaxed line-clamp-2" x-text="item.deskripsi || item.alamat"></p>

                            <div class="mt-3 flex items-center justify-between gap-2 text-[11px] text-stone-500">
                                <span x-text="`${item.estimasi_teks}${item.jam_operasional ? ' • ' + item.jam_operasional : ''}`"></span>
                                <template x-if="item.bisa_booking && item.harga_mulai_teks">
                                    <strong class="text-xs font-extrabold text-[#13391b]" x-text="item.harga_mulai_teks"></strong>
                                </template>
                            </div>

                            <!-- Baris Tombol Aksi: Rute Peta, Google Maps, Kamera AR, Booking -->
                            <div class="mt-4 flex items-center gap-2 flex-wrap" @click.stop>
                                <button
                                    type="button"
                                    @click="drawRoadRoute(item)"
                                    class="inline-flex items-center gap-1.5 rounded-full bg-[#13391b] hover:bg-[#0e2c14] px-3.5 py-2 text-[11px] font-bold text-white shadow-xs transition"
                                >
                                    <span class="material-symbols-outlined text-sm text-orange-300">alt_route</span>
                                    <span>Rute di Peta</span>
                                </button>

                                <a
                                    :href="item.maps_url"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-1.5 rounded-full bg-orange-50 hover:bg-orange-100 px-3.5 py-2 text-[11px] font-bold text-[#ea580c] transition"
                                >
                                    <span class="material-symbols-outlined text-sm">directions</span>
                                    <span>Google Maps</span>
                                    <span class="material-symbols-outlined text-xs">open_in_new</span>
                                </a>

                                <button
                                    type="button"
                                    @click="selectTarget(item); switchMode('ar'); faceShelter(item)"
                                    class="inline-flex items-center gap-1.5 rounded-full bg-stone-100 hover:bg-stone-200 px-3.5 py-2 text-[11px] font-bold text-stone-800 transition"
                                >
                                    <span class="material-symbols-outlined text-sm text-[#13391b]">radar</span>
                                    <span>Kamera AR</span>
                                </button>

                                <template x-if="item.bisa_booking && item.homestay_url">
                                    <a
                                        :href="item.homestay_url"
                                        class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 hover:bg-emerald-200 px-3.5 py-2 text-[11px] font-bold text-[#13391b] transition"
                                    >
                                        <span class="material-symbols-outlined text-sm">hotel</span>
                                        <span>Pesan</span>
                                    </a>
                                </template>
                            </div>
                        </article>
                    </template>
                </div>
            </section>
        </main>

        <!-- ============================================================
             MODAL INFO TARGET (Bersih tanpa border noise)
        ============================================================= -->
        <div
            x-show="detailModalOpen && activeTarget"
            x-cloak
            class="fixed inset-0 z-50 flex items-end sm:items-center justify-center bg-black/45 backdrop-blur-xs p-0 sm:p-4"
            @click.self="detailModalOpen = false"
        >
            <div class="w-full max-w-lg rounded-t-3xl sm:rounded-3xl bg-white p-6 shadow-2xl max-h-[85vh] overflow-y-auto">
                <template x-if="activeTarget">
                    <div class="space-y-4">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="rounded-full bg-[#13391b] px-3 py-0.5 text-[10px] font-bold text-white" x-text="activeTarget.kategori"></span>
                                    <span x-show="activeTarget.kode_shelter" class="font-mono text-[11px] text-stone-400" x-text="activeTarget.kode_shelter"></span>
                                </div>
                                <h3 class="mt-1.5 text-xl font-extrabold text-stone-900" x-text="activeTarget.nama"></h3>
                                <p class="text-xs font-medium text-stone-500" x-text="`${activeTarget.desa}, Kec. ${activeTarget.kecamatan}`"></p>
                            </div>
                            <button
                                type="button"
                                @click="detailModalOpen = false"
                                class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-stone-100 hover:bg-stone-200 text-stone-600 transition"
                            >
                                <span class="material-symbols-outlined text-base">close</span>
                            </button>
                        </div>

                        <div class="grid grid-cols-3 gap-2 rounded-2xl bg-[#faf9f5] p-3.5 text-center">
                            <div>
                                <span class="block text-[10px] font-semibold text-stone-400">Jarak</span>
                                <strong class="text-sm font-extrabold text-[#13391b]" x-text="activeTarget.jarak_teks"></strong>
                            </div>
                            <div>
                                <span class="block text-[10px] font-semibold text-stone-400">Jalan Kaki</span>
                                <strong class="text-sm font-extrabold text-stone-800" x-text="activeTarget.estimasi_jalan_kaki"></strong>
                            </div>
                            <div>
                                <span class="block text-[10px] font-semibold text-stone-400">Kendaraan</span>
                                <strong class="text-sm font-extrabold text-stone-800" x-text="activeTarget.estimasi_kendaraan"></strong>
                            </div>
                        </div>

                        <div class="space-y-2 text-xs text-stone-600">
                            <p x-show="activeTarget.deskripsi" class="leading-relaxed" x-text="activeTarget.deskripsi"></p>
                            <p><strong class="text-stone-900">Alamat:</strong> <span x-text="activeTarget.alamat"></span></p>
                            <p x-show="activeTarget.jam_operasional"><strong class="text-stone-900">Jam Operasional:</strong> <span x-text="activeTarget.jam_operasional"></span></p>
                            <p x-show="activeTarget.elevasi_mdpl"><strong class="text-stone-900">Ketinggian:</strong> <span x-text="`${activeTarget.elevasi_mdpl} mdpl`"></span></p>
                            <p x-show="activeTarget.instagram"><strong class="text-stone-900">Instagram:</strong> <span x-text="activeTarget.instagram"></span></p>
                        </div>

                        <template x-if="nearbyShelters.length > 0">
                            <div class="pt-3">
                                <p class="text-[11px] font-bold uppercase tracking-wider text-stone-400 mb-2">Titik Terdekat di Sekitarnya</p>
                                <div class="space-y-1.5">
                                    <template x-for="nb in nearbyShelters" :key="`nb-${nb.id}`">
                                        <button
                                            type="button"
                                            @click="selectTarget(nb); faceShelter(nb)"
                                            class="w-full flex items-center justify-between rounded-2xl bg-[#faf9f5] hover:bg-stone-100 px-3.5 py-2.5 text-left text-xs transition"
                                        >
                                            <span class="font-bold text-stone-800 truncate pr-2" x-text="nb.nama"></span>
                                            <span class="shrink-0 font-bold text-[#13391b]" x-text="nb.jarak_teks"></span>
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </template>

                        <div class="flex flex-wrap gap-2 pt-2">
                            <template x-if="activeTarget.bisa_booking && activeTarget.homestay_url">
                                <a
                                    :href="activeTarget.homestay_url"
                                    class="flex-1 inline-flex items-center justify-center gap-1.5 rounded-full bg-[#13391b] hover:bg-[#0e2c14] px-4 py-2.5 text-xs font-bold text-white transition"
                                >
                                    <span class="material-symbols-outlined text-sm text-orange-300">hotel</span>
                                    <span>Lihat Kamar &amp; Booking</span>
                                </a>
                            </template>
                            <button
                                type="button"
                                @click="detailModalOpen = false; openRouteOnMap(activeTarget)"
                                class="flex-1 inline-flex items-center justify-center gap-1.5 rounded-full bg-stone-100 hover:bg-stone-200 px-4 py-2.5 text-xs font-bold text-stone-800 transition"
                            >
                                <span class="material-symbols-outlined text-sm text-[#13391b]">alt_route</span>
                                <span>Rute Peta</span>
                            </button>
                            <a
                                :href="activeTarget.maps_url"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="flex-1 inline-flex items-center justify-center gap-1.5 rounded-full bg-orange-50 hover:bg-orange-100 px-4 py-2.5 text-xs font-bold text-[#ea580c] transition"
                            >
                                <span class="material-symbols-outlined text-sm">directions</span>
                                <span>Google Maps</span>
                            </a>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>
</div>

<script>
function radarApp() {
    const presets = @json($presets);
    const initialShelters = @json($shelters);
    const initialStats = @json($stats);
    const initialTargetId = @json($initialTargetId);

    return {
        mode: 'ar',
        showFilterBar: false,
        loading: false,
        gpsLoading: false,
        detailModalOpen: false,

        userLat: presets[0]?.lat ?? -7.32645,
        userLng: presets[0]?.lng ?? 109.22985,
        selectedPresetSlug: presets[0]?.key ?? 'baturraden',
        locationLabel: presets[0]?.label ?? 'Baturraden, Banyumas',

        shelters: initialShelters || [],
        stats: initialStats || { total: 0, bookable: 0, landmarks: 0 },
        filters: {
            q: '',
            kategori: '',
            radius: '',
            booking_only: false,
        },

        activeTarget: null,
        nearbyShelters: [],
        routeSummary: null,

        cameraStatus: 'idle',
        cameraError: '',
        mediaStream: null,

        targetHeading: 0,
        displayHeading: 0,
        compassSource: 'manual',
        needsIosPermission: false,
        fovHalf: 38,
        panActive: false,
        panStartX: 0,
        panStartHeading: 0,

        map: null,
        markersLayer: null,
        routeLayer: null,

        init() {
            this.startCamera();
            this.initCompassListeners();
            this.startHeadingLoop();

            if (initialTargetId) {
                const found = this.shelters.find((s) => Number(s.id) === Number(initialTargetId));
                if (found) {
                    this.selectTarget(found);
                    this.faceShelter(found);
                } else {
                    this.fetchTargetById(initialTargetId);
                }
            }
        },

        async startCamera() {
            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                this.cameraStatus = 'fallback';
                this.cameraError = 'Browser tidak mendukung kamera langsung. Mode simulasi AR tetap aktif.';
                return;
            }

            this.cameraStatus = 'starting';
            this.cameraError = '';

            try {
                if (this.mediaStream) {
                    this.mediaStream.getTracks().forEach((t) => t.stop());
                }
                const stream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        facingMode: { ideal: 'environment' },
                        width: { ideal: 1280 },
                        height: { ideal: 720 },
                    },
                    audio: false,
                });
                this.mediaStream = stream;
                if (this.$refs.cameraVideo) {
                    this.$refs.cameraVideo.srcObject = stream;
                }
                this.cameraStatus = 'active';
            } catch (err) {
                this.cameraStatus = 'fallback';
                this.cameraError = 'Izin kamera belum aktif atau perangkat tidak memiliki kamera. Anda tetap bisa memutar kompas atau beralih ke Peta & Rute.';
            }
        },

        initCompassListeners() {
            if (typeof DeviceOrientationEvent !== 'undefined' && typeof DeviceOrientationEvent.requestPermission === 'function') {
                this.needsIosPermission = true;
            }

            const handleOrientation = (e) => {
                let heading = null;
                if (typeof e.webkitCompassHeading === 'number' && !isNaN(e.webkitCompassHeading)) {
                    heading = e.webkitCompassHeading;
                } else if (e.absolute === true && typeof e.alpha === 'number') {
                    heading = (360 - e.alpha) % 360;
                } else if (typeof e.alpha === 'number' && this.compassSource !== 'manual') {
                    heading = (360 - e.alpha) % 360;
                }

                if (heading !== null && !this.panActive) {
                    this.compassSource = 'sensor';
                    this.targetHeading = ((heading % 360) + 360) % 360;
                }
            };

            window.addEventListener('deviceorientationabsolute', handleOrientation, true);
            window.addEventListener('deviceorientation', handleOrientation, true);
        },

        async requestCompassPermission() {
            try {
                if (typeof DeviceOrientationEvent?.requestPermission === 'function') {
                    const state = await DeviceOrientationEvent.requestPermission();
                    if (state === 'granted') {
                        this.needsIosPermission = false;
                        this.compassSource = 'sensor';
                    }
                }
            } catch (e) {
                // Abaikan jika izin kompas ditolak
            }
        },

        startHeadingLoop() {
            const step = () => {
                let diff = ((this.targetHeading - this.displayHeading + 540) % 360) - 180;
                if (Math.abs(diff) < 0.08) {
                    this.displayHeading = this.targetHeading;
                } else {
                    this.displayHeading = ((this.displayHeading + diff * 0.18) % 360 + 360) % 360;
                }
                requestAnimationFrame(step);
            };
            requestAnimationFrame(step);
        },

        startPan(e) {
            this.panActive = true;
            this.panStartX = e.clientX;
            this.panStartHeading = this.targetHeading;
        },

        movePan(e) {
            if (!this.panActive) return;
            const dx = e.clientX - this.panStartX;
            this.compassSource = 'manual';
            this.targetHeading = (((this.panStartHeading - dx * 0.35) % 360) + 360) % 360;
        },

        endPan() {
            this.panActive = false;
        },

        rotateHeading(deg) {
            this.compassSource = 'manual';
            this.targetHeading = (((this.targetHeading + deg) % 360) + 360) % 360;
        },

        faceShelter(shelter) {
            if (!shelter) return;
            this.compassSource = 'manual';
            this.targetHeading = ((Number(shelter.bearing) % 360) + 360) % 360;
        },

        get targetDelta() {
            if (!this.activeTarget) return 0;
            return ((Number(this.activeTarget.bearing) - this.displayHeading + 540) % 360) - 180;
        },

        get visibleArShelters() {
            const inView = [];
            for (const s of this.shelters) {
                const delta = ((Number(s.bearing) - this.displayHeading + 540) % 360) - 180;
                const isLocked = this.activeTarget && this.activeTarget.id === s.id;
                if (Math.abs(delta) <= this.fovHalf || isLocked) {
                    inView.push({ ...s, delta, isLocked });
                }
            }

            // Batasi maksimal 5 kartu agar layar kamera tetap lega dan tidak sesak
            inView.sort((a, b) => (b.isLocked ? 1 : 0) - (a.isLocked ? 1 : 0) || a.jarak_km - b.jarak_km);
            const selected = inView.slice(0, 5);
            selected.sort((a, b) => a.jarak_km - b.jarak_km);

            const maxDist = Math.max(...selected.map((i) => i.jarak_km), 1);
            const placed = [];

            return selected.map((item, idx) => {
                const clampedDelta = Math.max(-this.fovHalf, Math.min(this.fovHalf, item.delta));
                const leftPct = 50 + (clampedDelta / this.fovHalf) * 35;

                // Kedalaman monotonik: dekat di foreground (56%), jauh di horizon atas (24%)
                const depthRatio = Math.min(1, Math.log1p(item.jarak_km) / Math.log1p(Math.max(maxDist, 5)));
                let topPct = 56 - depthRatio * 30;

                // Deteksi tabrakan 2D agar kartu tidak pernah bertumpuk
                for (let attempt = 0; attempt < 6; attempt++) {
                    const collides = placed.some(
                        (p) => Math.abs(p.left - leftPct) < 25 && Math.abs(p.top - topPct) < 18
                    );
                    if (!collides) break;
                    topPct = attempt % 2 === 0 ? topPct - 17 : topPct + 17;
                }
                topPct = Math.max(18, Math.min(72, topPct));
                placed.push({ left: leftPct, top: topPct });

                const scale = item.isLocked ? 1.03 : (1.0 - depthRatio * 0.14);
                const zIndex = item.isLocked ? 50 : Math.max(10, 40 - idx);

                return {
                    ...item,
                    arStyle: `left: ${leftPct.toFixed(1)}%; top: ${topPct.toFixed(1)}%; transform: translate(-50%, -50%) scale(${scale.toFixed(2)}); z-index: ${zIndex};`,
                };
            });
        },

        async fetchShelters() {
            this.loading = true;
            try {
                const params = new URLSearchParams({
                    lat: String(this.userLat),
                    lng: String(this.userLng),
                });
                if (this.filters.q.trim() !== '') params.set('q', this.filters.q.trim());
                if (this.filters.kategori !== '') params.set('kategori', this.filters.kategori);
                if (this.filters.radius !== '') params.set('radius', this.filters.radius);
                if (this.filters.booking_only) params.set('booking_only', '1');

                const res = await fetch(`{{ route('radar.api') }}?${params.toString()}`, {
                    headers: { Accept: 'application/json' },
                });
                const json = await res.json();

                if (json.status === 'success') {
                    this.shelters = json.data || [];
                    this.stats = json.stats || this.stats;

                    if (this.activeTarget) {
                        const updated = this.shelters.find((s) => s.id === this.activeTarget.id);
                        if (updated) this.activeTarget = updated;
                    }

                    if (this.mode === 'map') {
                        this.$nextTick(() => this.renderMapMarkers());
                    }
                }
            } catch (e) {
                // Pertahankan daftar terakhir jika koneksi tersendat
            } finally {
                this.loading = false;
            }
        },

        async fetchTargetById(id) {
            try {
                const params = new URLSearchParams({
                    lat: String(this.userLat),
                    lng: String(this.userLng),
                });
                const res = await fetch(`/api/radar-shelters/${id}?${params.toString()}`, {
                    headers: { Accept: 'application/json' },
                });
                if (!res.ok) return;
                const json = await res.json();
                if (json.status === 'success' && json.data) {
                    this.activeTarget = json.data;
                    this.nearbyShelters = json.nearby || [];
                    this.faceShelter(json.data);
                }
            } catch (e) {
                // Abaikan jika gagal mengambil detail target
            }
        },

        selectTarget(shelter) {
            this.activeTarget = shelter;
            this.fetchTargetById(shelter.id);
            if (this.mode === 'map') {
                this.renderMapMarkers();
            }
        },

        applyPreset(slug) {
            const preset = presets.find((p) => p.key === slug);
            if (!preset) return;
            this.userLat = preset.lat;
            this.userLng = preset.lng;
            this.locationLabel = preset.label;
            this.routeSummary = null;
            this.fetchShelters();
        },

        requestGps() {
            if (!navigator.geolocation) {
                alert('Perangkat atau browser ini tidak mendukung GPS.');
                return;
            }
            this.gpsLoading = true;
            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    this.gpsLoading = false;
                    this.userLat = Number(pos.coords.latitude.toFixed(6));
                    this.userLng = Number(pos.coords.longitude.toFixed(6));
                    this.selectedPresetSlug = 'custom';
                    this.locationLabel = `GPS (${this.userLat.toFixed(3)}, ${this.userLng.toFixed(3)})`;
                    this.routeSummary = null;
                    this.fetchShelters();
                },
                () => {
                    this.gpsLoading = false;
                    alert('Gagal mengakses GPS. Pastikan izin lokasi diaktifkan atau pilih titik acuan wilayah.');
                },
                { enableHighAccuracy: true, timeout: 10000 }
            );
        },

        resetFilters() {
            this.filters = { q: '', kategori: '', radius: '', booking_only: false };
            this.fetchShelters();
        },

        switchMode(nextMode) {
            this.mode = nextMode;
            if (nextMode === 'map') {
                this.$nextTick(() => {
                    this.initMap();
                    this.renderMapMarkers();
                    if (this.map) {
                        setTimeout(() => this.map.invalidateSize(), 80);
                    }
                });
            }
        },

        openRouteOnMap(shelter) {
            if (!shelter) return;
            this.switchMode('map');
            this.$nextTick(() => {
                setTimeout(() => this.drawRoadRoute(shelter), 120);
            });
        },

        initMap() {
            if (this.map || typeof L === 'undefined') return;
            this.map = L.map('radar-leaflet-map', { zoomControl: true }).setView([this.userLat, this.userLng], 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors',
                maxZoom: 19,
            }).addTo(this.map);
            this.markersLayer = L.layerGroup().addTo(this.map);
            this.routeLayer = L.layerGroup().addTo(this.map);
        },

        renderMapMarkers() {
            if (!this.map || !this.markersLayer) return;
            this.markersLayer.clearLayers();

            const userDot = L.circleMarker([this.userLat, this.userLng], {
                radius: 8,
                color: '#ffffff',
                weight: 3,
                fillColor: '#2563eb',
                fillOpacity: 1,
            }).bindPopup('Posisi Acuan Anda');
            userDot.addTo(this.markersLayer);

            for (const item of this.shelters) {
                const isTarget = this.activeTarget && this.activeTarget.id === item.id;
                const fillColor = isTarget
                    ? '#ea580c'
                    : (item.tipe_shelter === 'pos_wisata' ? '#d97706' : '#13391b');

                const marker = L.circleMarker([item.lat, item.lng], {
                    radius: isTarget ? 10 : 7,
                    color: '#ffffff',
                    weight: 2.5,
                    fillColor,
                    fillOpacity: 0.95,
                });

                const popupEl = document.createElement('div');
                popupEl.className = 'text-xs space-y-1.5 min-w-[160px]';

                const title = document.createElement('strong');
                title.className = 'block text-stone-900';
                title.textContent = item.nama;

                const meta = document.createElement('div');
                meta.className = 'text-stone-600';
                meta.textContent = `${item.kategori} • ${item.jarak_teks}`;

                const actions = document.createElement('div');
                actions.className = 'flex items-center gap-2 pt-1';

                const routeBtn = document.createElement('button');
                routeBtn.type = 'button';
                routeBtn.className = 'rounded-full bg-[#13391b] px-2.5 py-1 text-[10px] font-bold text-white';
                routeBtn.textContent = 'Gambar Rute';
                routeBtn.addEventListener('click', () => this.drawRoadRoute(item));

                const gmapsLink = document.createElement('a');
                gmapsLink.href = item.maps_url;
                gmapsLink.target = '_blank';
                gmapsLink.rel = 'noopener noreferrer';
                gmapsLink.className = 'rounded-full bg-orange-100 px-2.5 py-1 text-[10px] font-bold text-[#ea580c]';
                gmapsLink.textContent = 'Google Maps';

                actions.appendChild(routeBtn);
                actions.appendChild(gmapsLink);

                popupEl.appendChild(title);
                popupEl.appendChild(meta);
                popupEl.appendChild(actions);

                marker.bindPopup(popupEl);
                marker.on('click', () => this.selectTarget(item));
                marker.addTo(this.markersLayer);
            }
        },

        async drawRoadRoute(shelter) {
            if (!shelter) return;
            this.selectTarget(shelter);
            if (!this.map) {
                this.initMap();
            }
            if (!this.map || !this.routeLayer) return;

            this.routeLayer.clearLayers();
            this.renderMapMarkers();

            let coords = [
                [this.userLat, this.userLng],
                [shelter.lat, shelter.lng],
            ];
            let routeInfoText = `${shelter.jarak_teks} (estimasi ${shelter.estimasi_kendaraan})`;

            // Ambil jalur jalan raya aktual dari OSRM public routing API (fallback ke garis langsung jika gagal)
            try {
                const url = `https://router.project-osrm.org/route/v1/driving/${this.userLng},${this.userLat};${shelter.lng},${shelter.lat}?overview=full&geometries=geojson`;
                const res = await fetch(url);
                if (res.ok) {
                    const data = await res.json();
                    const route = data?.routes?.[0];
                    if (route?.geometry?.coordinates?.length) {
                        coords = route.geometry.coordinates.map(([lng, lat]) => [lat, lng]);
                        const km = (route.distance / 1000).toFixed(1).replace('.', ',');
                        const mins = Math.max(1, Math.round(route.duration / 60));
                        routeInfoText = `${km} km lewat jalan • ±${mins} mnt berkendara`;
                    }
                }
            } catch (e) {
                // Gunakan jalur langsung saat OSRM tidak terjangkau
            }

            const polyline = L.polyline(coords, {
                color: '#ea580c',
                weight: 5,
                opacity: 0.9,
            }).addTo(this.routeLayer);

            this.routeSummary = {
                name: shelter.nama,
                info: routeInfoText,
                mapsUrl: shelter.maps_url,
            };

            this.map.fitBounds(polyline.getBounds(), { padding: [45, 45] });
        },

        cardinalFromDeg(deg) {
            const dirs = ['U', 'TL', 'T', 'TG', 'S', 'BD', 'B', 'BL'];
            return dirs[Math.round((((deg % 360) + 360) % 360) / 45) % 8];
        },

        turnCueText(delta) {
            const abs = Math.abs(delta);
            if (abs <= 15) return 'Tepat di depan';
            if (delta > 15 && delta <= 60) return `Geser kanan ${Math.round(abs)}°`;
            if (delta < -15 && delta >= -60) return `Geser kiri ${Math.round(abs)}°`;
            if (delta > 60) return `Putar kanan ${Math.round(abs)}°`;
            return `Putar kiri ${Math.round(abs)}°`;
        },
    };
}
</script>
</body>
</html>
