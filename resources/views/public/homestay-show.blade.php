@extends('layouts.app')

@section('title', $homestay->nama_homestay)
@section('meta_description', 'Detail kamar, fasilitas, paket wisata, dan ulasan '.$homestay->nama_homestay.' binaan Pokdarwis.')

@section('content')
    @php
        $curatedPhotos = [
            'Homestay Rumah Kayu' => 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=1600&q=85',
            'Homestay Rumah Kayu Asri' => 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=1600&q=85',
            'Griya Sawah Hijau' => 'https://images.unsplash.com/photo-1587061949409-02df41d5e562?auto=format&fit=crop&w=1600&q=85',
            'Joglo Lembah Serayu' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1600&q=85',
            'Omah Jati' => 'https://images.unsplash.com/photo-1512100356356-de1b84283e18?auto=format&fit=crop&w=1600&q=85',
            'Omah Jati Penglipuran' => 'https://images.unsplash.com/photo-1512100356356-de1b84283e18?auto=format&fit=crop&w=1600&q=85',
            'Rumah Bambu Lestari' => 'https://images.unsplash.com/photo-1596394516093-501ba68a0ba6?auto=format&fit=crop&w=1600&q=85',
            'Homestay Baturraden Asri' => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1600&q=85',
            'Homestay Bukit Menoreh' => 'https://images.unsplash.com/photo-1510798831971-661eb04b3739?auto=format&fit=crop&w=1600&q=85',
            'Pondok Kopi Priangan' => 'https://images.unsplash.com/photo-1518780664697-55e3ad937233?auto=format&fit=crop&w=1600&q=85',
        ];
        $fallbackPhotos = [
            'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=1600&q=85',
            'https://images.unsplash.com/photo-1587061949409-02df41d5e562?auto=format&fit=crop&w=1600&q=85',
            'https://images.unsplash.com/photo-1512100356356-de1b84283e18?auto=format&fit=crop&w=1600&q=85',
            'https://images.unsplash.com/photo-1596394516093-501ba68a0ba6?auto=format&fit=crop&w=1600&q=85',
        ];
        $photoUrl = $curatedPhotos[$homestay->nama_homestay] ?? $fallbackPhotos[$homestay->id_homestay % count($fallbackPhotos)];

        $minHarga = $homestay->kamar->min('harga_per_malam');
        $mapsUrl = ($homestay->latitude && $homestay->longitude)
            ? 'https://www.google.com/maps/dir/?api=1&destination='.$homestay->latitude.','.$homestay->longitude
            : 'https://www.google.com/maps/search/?api=1&query='.urlencode($homestay->nama_homestay.' '.$homestay->alamat);

        $rawOwnerPhone = preg_replace('/[^0-9]/', '', (string) ($homestay->pemilik->no_hp ?? ''));
        if (str_starts_with($rawOwnerPhone, '08')) {
            $rawOwnerPhone = '628'.substr($rawOwnerPhone, 2);
        }
        $waHostUrl = $rawOwnerPhone
            ? 'https://wa.me/'.$rawOwnerPhone.'?text='.urlencode("Halo {$homestay->pemilik->nama_pemilik}, saya melihat {$homestay->nama_homestay} di HomeStay Go dan ingin bertanya ketersediaan kamar.")
            : null;

        $facilityIcons = [
            'wifi' => 'wifi',
            'internet' => 'wifi',
            'sarapan' => 'restaurant',
            'air panas' => 'water_heater',
            'parkir' => 'local_parking',
            'kamar mandi dalam' => 'bathtub',
            'dapur' => 'kitchen',
            'pemandangan' => 'landscape',
            'tur' => 'explore',
            'pemandu' => 'badge',
            'santai' => 'deck',
        ];
    @endphp

    <!-- Hero Banner Homestay -->
    <section class="relative min-h-[260px] sm:min-h-[390px] flex items-end bg-stone-900 text-white overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img src="{{ $photoUrl }}" alt="{{ $homestay->nama_homestay }}" class="h-full w-full object-cover" />
            <div class="absolute inset-0 bg-gradient-to-t from-stone-950/90 via-stone-950/50 to-stone-950/20"></div>
        </div>

        <div class="relative z-10 mx-auto max-w-7xl w-full px-4 py-6 sm:px-6 lg:px-8 sm:py-11">
            <nav class="flex items-center gap-1.5 sm:gap-2 text-[11px] sm:text-xs text-stone-300 font-medium mb-3 sm:mb-4" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-emerald-300 transition-colors">Beranda</a>
                <span class="text-stone-500">/</span>
                <a href="{{ route('homestay.index') }}" class="hover:text-emerald-300 transition-colors">Homestay</a>
                <span class="text-stone-500">/</span>
                <span class="text-white font-bold truncate max-w-[180px] sm:max-w-xs">{{ $homestay->nama_homestay }}</span>
            </nav>

            <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4 sm:gap-6">
                <div class="max-w-3xl">
                    <div class="flex flex-wrap items-center gap-1.5 sm:gap-2 mb-2.5 sm:mb-3">
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 sm:px-3.5 sm:py-1.5 rounded-full bg-white text-stone-900 text-[10px] sm:text-xs font-bold shadow-md">
                            <span class="material-symbols-outlined text-xs sm:text-sm text-[#13391b]">verified</span>
                            <span>Terverifikasi Pokdarwis</span>
                        </span>
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 sm:px-3.5 sm:py-1.5 rounded-full bg-white/15 backdrop-blur-md text-white text-[10px] sm:text-xs font-semibold">
                            <span class="material-symbols-outlined text-xs sm:text-sm text-amber-300">eco</span>
                            <span>Desa Wisata Binaan</span>
                        </span>
                        @if ($reviewCount > 0)
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 sm:px-3.5 sm:py-1.5 rounded-full bg-white/15 backdrop-blur-md text-white text-[10px] sm:text-xs font-bold">
                                <span class="material-symbols-outlined text-amber-400 text-xs sm:text-sm">star</span>
                                <span>{{ number_format($averageRating, 1, ',', '.') }}</span>
                                <span class="text-stone-300 font-normal">({{ $reviewCount }})</span>
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 sm:px-3.5 sm:py-1.5 rounded-full bg-white/15 backdrop-blur-md text-stone-200 text-[10px] sm:text-xs font-semibold">
                                <span class="material-symbols-outlined text-amber-400 text-xs sm:text-sm">star</span>
                                <span>4.9 (Mitra Pilihan)</span>
                            </span>
                        @endif
                    </div>

                    <h1 class="text-2xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight text-white">
                        {{ $homestay->nama_homestay }}
                    </h1>

                    <p class="mt-2 flex items-center gap-1.5 text-xs sm:text-base text-stone-200">
                        <span class="material-symbols-outlined text-emerald-400 text-base sm:text-lg shrink-0">location_on</span>
                        <span>{{ $homestay->alamat }}</span>
                    </p>
                </div>

                <!-- Hero Quick Action Bar -->
                <div class="flex flex-wrap items-center gap-2.5 sm:gap-3 lg:justify-end shrink-0">
                    @if ($minHarga)
                        <div class="rounded-2xl bg-white/15 backdrop-blur-md px-3.5 py-2 sm:px-4 sm:py-2.5 text-white">
                            <span class="block text-[9px] sm:text-[10px] font-semibold uppercase tracking-wider text-stone-200">Mulai Dari</span>
                            <span class="text-base sm:text-lg font-extrabold text-white">{{ rupiah($minHarga) }}</span>
                            <span class="text-[11px] sm:text-xs text-stone-200">/malam</span>
                        </div>
                    @endif
                    <a href="#pilihan-kamar"
                       class="inline-flex items-center gap-1.5 sm:gap-2 rounded-full bg-[#ea580c] hover:bg-[#c2410c] px-5 py-2.5 sm:px-6 sm:py-3 text-xs sm:text-sm font-bold text-white shadow-lg transition">
                        <span class="material-symbols-outlined text-base">bed</span>
                        <span>Pilih Kamar</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="mx-auto max-w-7xl px-3 py-6 sm:px-6 lg:px-8 sm:py-10">
        <div class="grid gap-5 sm:gap-7 lg:grid-cols-[1.4fr_0.6fr] lg:items-start">

            <!-- Left Column -->
            <div class="space-y-5 sm:space-y-6">

                <!-- Tentang Homestay + Ringkasan Cepat -->
                <div class="rounded-2xl sm:rounded-3xl bg-white p-5 sm:p-8 shadow-soft">
                    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                        <div>
                            <span class="inline-block rounded-full bg-orange-50 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-[#ea580c]">
                                Suasana &amp; Keasrian
                            </span>
                            <h2 class="mt-2 text-2xl font-extrabold text-stone-900">Tentang Homestay Ini</h2>
                        </div>

                        <div class="flex items-center gap-2">
                            <div class="rounded-2xl bg-[#faf9f5] px-3.5 py-2 text-center">
                                <span class="block text-[10px] font-semibold text-stone-400">Kamar</span>
                                <span class="text-sm font-extrabold text-[#13391b]">{{ $homestay->kamar->count() }}</span>
                            </div>
                            <div class="rounded-2xl bg-[#faf9f5] px-3.5 py-2 text-center">
                                <span class="block text-[10px] font-semibold text-stone-400">Fasilitas</span>
                                <span class="text-sm font-extrabold text-[#13391b]">{{ $homestay->fasilitas->count() }}</span>
                            </div>
                            <div class="rounded-2xl bg-[#faf9f5] px-3.5 py-2 text-center">
                                <span class="block text-[10px] font-semibold text-stone-400">Paket Tur</span>
                                <span class="text-sm font-extrabold text-[#13391b]">{{ $homestay->paket->count() }}</span>
                            </div>
                        </div>
                    </div>

                    <p class="whitespace-pre-line text-sm sm:text-base leading-relaxed text-stone-600">{{ $homestay->deskripsi }}</p>

                    <!-- Fasilitas Inline agar tidak sepi terpecah-pecah -->
                    <div class="mt-7 pt-6 bg-stone-50/0">
                        <h3 class="text-base font-extrabold text-stone-900 mb-3">Fasilitas Tersedia</h3>
                        @if ($homestay->fasilitas->isEmpty())
                            <p class="text-sm text-stone-500">Pemilik belum menambahkan fasilitas terperinci.</p>
                        @else
                            <ul class="grid gap-2.5 sm:grid-cols-2">
                                @foreach ($homestay->fasilitas as $facility)
                                    @php
                                        $fIcon = 'check_circle';
                                        $fLow = strtolower($facility->nama_fasilitas);
                                        foreach ($facilityIcons as $k => $v) {
                                            if (str_contains($fLow, $k)) {
                                                $fIcon = $v;
                                                break;
                                            }
                                        }
                                    @endphp
                                    <li class="flex items-center gap-3 rounded-2xl bg-[#faf9f5] px-4 py-3 text-sm font-semibold text-stone-800">
                                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-[#13391b]">
                                            <span class="material-symbols-outlined text-lg">{{ $fIcon }}</span>
                                        </span>
                                        <span>{{ $facility->nama_fasilitas }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>

                <!-- Pilihan Kamar -->
                <div id="pilihan-kamar" class="rounded-3xl bg-white p-6 sm:p-8 shadow-soft scroll-mt-24">
                    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                        <div>
                            <h2 class="text-2xl font-extrabold text-stone-900">Pilihan Kamar</h2>
                            <p class="mt-1 text-xs text-stone-500">Harga per malam sudah termasuk sarapan khas desa dan fasilitas dasar.</p>
                        </div>
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-emerald-50 text-[#13391b] text-xs font-bold">
                            <span class="material-symbols-outlined text-sm">bed</span>
                            <span>{{ $homestay->kamar->count() }} Tipe Kamar</span>
                        </span>
                    </div>

                    @if ($homestay->kamar->isEmpty())
                        <div class="rounded-2xl bg-[#faf9f5] p-8 text-center">
                            <span class="material-symbols-outlined text-4xl text-stone-300">hotel</span>
                            <p class="mt-2 text-sm text-stone-500">Belum ada kamar aktif yang dapat dipesan.</p>
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach ($homestay->kamar as $room)
                                <article class="rounded-2xl bg-[#faf9f5] p-5 sm:p-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between hover:bg-stone-100/80 transition-colors">
                                    <div class="flex items-start gap-4">
                                        <div class="hidden sm:flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-[#13391b] text-white shadow-xs">
                                            <span class="material-symbols-outlined text-2xl text-orange-300">king_bed</span>
                                        </div>
                                        <div>
                                            <div class="flex flex-wrap items-center gap-2">
                                                <h3 class="text-lg font-extrabold text-stone-900">{{ $room->nama_kamar }}</h3>
                                                @if ($room->status->value === 'tersedia')
                                                    <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-[#13391b] text-[11px] font-bold">Tersedia</span>
                                                @else
                                                    <span class="px-2.5 py-0.5 rounded-full bg-stone-200 text-stone-600 text-[11px] font-semibold">Nonaktif</span>
                                                @endif
                                            </div>

                                            <div class="mt-1.5 flex flex-wrap items-center gap-3 text-xs text-stone-500">
                                                <span class="inline-flex items-center gap-1">
                                                    <span class="material-symbols-outlined text-sm text-stone-400">group</span>
                                                    <span>Maks. {{ $room->kapasitas }} tamu</span>
                                                </span>
                                                <span class="inline-flex items-center gap-1">
                                                    <span class="material-symbols-outlined text-sm text-emerald-700">free_breakfast</span>
                                                    <span>Termasuk sarapan</span>
                                                </span>
                                            </div>

                                            <p class="mt-2.5 text-xl font-extrabold text-[#13391b]">
                                                {{ rupiah($room->harga_per_malam) }}
                                                <span class="text-xs font-medium text-stone-500">/malam</span>
                                            </p>
                                        </div>
                                    </div>

                                    <div class="sm:text-right shrink-0">
                                        @auth
                                            @if (auth()->user()->role->value === 'wisatawan' && Route::has('wisatawan.booking.create'))
                                                <a
                                                    href="{{ route('wisatawan.booking.create', $room) }}"
                                                    class="inline-flex w-full sm:w-auto items-center justify-center gap-2 px-6 py-3 rounded-full bg-[#13391b] hover:bg-[#0e2c14] text-white text-xs font-bold shadow-sm transition-all cursor-pointer"
                                                >
                                                    <span class="material-symbols-outlined text-base text-orange-300">calendar_month</span>
                                                    <span>Pesan Kamar</span>
                                                </a>
                                            @else
                                                <span class="text-xs text-stone-400 block max-w-xs">Pemesanan khusus akun wisatawan.</span>
                                            @endif
                                        @else
                                            <a
                                                href="{{ route('wisatawan.booking.create', $room) }}"
                                                class="inline-flex w-full sm:w-auto items-center justify-center gap-2 px-5 py-3 rounded-full bg-[#13391b] hover:bg-[#0e2c14] text-white text-xs font-bold shadow-sm transition-colors cursor-pointer"
                                            >
                                                <span class="material-symbols-outlined text-base text-orange-300">login</span>
                                                <span>Masuk untuk Memesan</span>
                                            </a>
                                        @endauth
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Paket Wisata Desa Mitra -->
                @if ($homestay->paket->isNotEmpty())
                    <div class="rounded-3xl bg-white p-6 sm:p-8 shadow-soft">
                        <div class="flex items-center justify-between gap-4 mb-2">
                            <div>
                                <span class="inline-block rounded-full bg-orange-50 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-[#ea580c]">
                                    Pengalaman Budaya &amp; Alam
                                </span>
                                <h2 class="mt-2 text-2xl font-extrabold text-stone-900">Paket Wisata Desa</h2>
                            </div>
                            <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-emerald-50 text-[#13391b]">
                                <span class="material-symbols-outlined text-2xl">tour</span>
                            </span>
                        </div>
                        <p class="text-xs text-stone-500 mb-5">Tambahkan aktivitas lokal ini langsung pada formulir pemesanan kamar.</p>

                        <div class="grid gap-4 sm:grid-cols-2">
                            @foreach ($homestay->paket as $package)
                                <div class="rounded-2xl bg-[#faf9f5] p-5 flex flex-col justify-between">
                                    <div>
                                        <div class="flex items-start justify-between gap-2">
                                            <h3 class="font-extrabold text-stone-900 text-base">{{ $package->nama_paket }}</h3>
                                            <span class="shrink-0 px-2.5 py-0.5 rounded-full bg-white text-stone-700 text-[10px] font-bold shadow-2xs">{{ $package->durasi }}</span>
                                        </div>
                                        <p class="mt-2 text-xs text-stone-600 leading-relaxed">{{ $package->deskripsi }}</p>
                                    </div>
                                    <div class="mt-4 pt-3 flex items-center justify-between">
                                        <span class="text-[11px] text-stone-400 font-semibold">Biaya / peserta</span>
                                        <span class="text-base font-extrabold text-[#13391b]">{{ rupiah($package->harga) }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Ulasan Wisatawan -->
                <div class="rounded-3xl bg-white p-6 sm:p-8 shadow-soft">
                    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                        <div>
                            <h2 class="text-2xl font-extrabold text-stone-900">Ulasan Wisatawan</h2>
                            <p class="mt-1 text-xs text-stone-500">Pengalaman nyata dari tamu yang telah menginap.</p>
                        </div>
                        @if ($reviewCount > 0)
                            <div class="flex items-center gap-2.5 px-4 py-2 rounded-2xl bg-[#faf9f5]">
                                <span class="text-2xl font-extrabold text-[#13391b]">{{ number_format($averageRating, 1, ',', '.') }}</span>
                                <div class="text-xs">
                                    <div class="flex text-amber-500">
                                        @for ($i = 0; $i < 5; $i++)
                                            <span class="material-symbols-outlined text-sm">star</span>
                                        @endfor
                                    </div>
                                    <span class="text-stone-500 font-medium">{{ $reviewCount }} ulasan</span>
                                </div>
                            </div>
                        @endif
                    </div>

                    @if ($reviews->isEmpty())
                        <div class="rounded-2xl bg-[#faf9f5] p-8 text-center text-stone-500">
                            <span class="material-symbols-outlined text-4xl text-stone-300">rate_review</span>
                            <p class="mt-2 text-sm font-bold text-stone-700">Belum ada ulasan untuk homestay ini.</p>
                            <p class="text-xs text-stone-400 mt-1">Jadilah tamu pertama yang berbagi cerita setelah liburan selesai.</p>
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach ($reviews as $review)
                                <div class="rounded-2xl bg-[#faf9f5] p-5">
                                    <div class="flex items-center justify-between gap-3">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-full bg-emerald-100 text-[#13391b] font-extrabold text-sm flex items-center justify-center">
                                                {{ strtoupper(substr($review->booking->wisatawan->nama_wisatawan ?? 'W', 0, 1)) }}
                                            </div>
                                            <div>
                                                <p class="font-bold text-stone-900 text-sm">{{ $review->booking->wisatawan->nama_wisatawan }}</p>
                                                <p class="text-[11px] text-stone-400">{{ tanggal_id($review->tgl_ulasan) }}</p>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-0.5 text-amber-500">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <span class="material-symbols-outlined text-sm {{ $i <= $review->rating ? 'text-amber-500' : 'text-stone-300' }}">star</span>
                                            @endfor
                                        </div>
                                    </div>
                                    <p class="mt-3 text-sm text-stone-600 leading-relaxed">{{ $review->komentar }}</p>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-6">
                            <x-pagination :paginator="$reviews" />
                        </div>
                    @endif
                </div>

            </div>

            <!-- Right Sidebar -->
            <aside class="space-y-6 lg:sticky lg:top-28">

                <!-- Cek Ketersediaan Kalender Interaktif -->
                <div
                    x-data="{
                        checkin: '{{ now()->toDateString() }}',
                        checkout: '{{ now()->addDay()->toDateString() }}',
                        loading: false,
                        error: '',
                        result: null,
                        isGuest: {{ auth()->guest() ? 'true' : 'false' }},
                        isWisatawan: {{ auth()->check() && auth()->user()->role->value === 'wisatawan' ? 'true' : 'false' }},
                        loginUrl: '{{ route('login') }}',
                        bookingBaseUrl: '{{ url('/wisatawan/kamar') }}',
                        formatRupiah(value) {
                            return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                        },
                        bookingUrl(roomId) {
                            if (!this.isGuest && !this.isWisatawan) return this.loginUrl;
                            const qs = new URLSearchParams({
                                checkin: this.result?.checkin || this.checkin,
                                checkout: this.result?.checkout || this.checkout
                            });
                            return `${this.bookingBaseUrl}/${roomId}/booking?${qs.toString()}`;
                        },
                        async check() {
                            this.loading = true;
                            this.error = '';
                            this.result = null;
                            try {
                                const params = new URLSearchParams({ checkin: this.checkin, checkout: this.checkout });
                                const response = await fetch('{{ route('homestay.availability', $homestay) }}?' + params.toString(), {
                                    headers: { 'Accept': 'application/json' }
                                });
                                const data = await response.json();
                                if (! response.ok) {
                                    this.error = data.message || 'Tanggal belum valid.';
                                    if (data.errors) {
                                        this.error = Object.values(data.errors).flat().join(' ');
                                    }
                                    return;
                                }
                                this.result = data;
                            } catch (exception) {
                                this.error = 'Tidak dapat memeriksa ketersediaan. Silakan coba lagi.';
                            } finally {
                                this.loading = false;
                            }
                        }
                    }"
                    class="rounded-3xl bg-white p-6 shadow-soft"
                >
                    <div class="flex items-center gap-2 mb-1">
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-emerald-50 text-[#13391b]">
                            <span class="material-symbols-outlined text-lg">event_available</span>
                        </span>
                        <h2 class="text-lg font-extrabold text-stone-900">Cek ketersediaan</h2>
                    </div>
                    <p class="text-xs text-stone-500">Pilih tanggal menginap untuk melihat kamar kosong dan total biaya.</p>

                    <form class="mt-4 space-y-3" @submit.prevent="check">
                        <div>
                            <label for="availability-checkin" class="block text-[11px] font-bold text-stone-500 uppercase tracking-wider mb-1">Check-in</label>
                            <input
                                id="availability-checkin"
                                type="date"
                                x-model="checkin"
                                class="w-full rounded-2xl bg-[#faf9f5] px-4 py-2.5 text-sm font-semibold text-stone-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-200"
                                :min="'{{ now()->toDateString() }}'"
                            />
                        </div>

                        <div>
                            <label for="availability-checkout" class="block text-[11px] font-bold text-stone-500 uppercase tracking-wider mb-1">Check-out</label>
                            <input
                                id="availability-checkout"
                                type="date"
                                x-model="checkout"
                                class="w-full rounded-2xl bg-[#faf9f5] px-4 py-2.5 text-sm font-semibold text-stone-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-200"
                                :min="checkin"
                            />
                        </div>

                        <button
                            type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-full bg-[#13391b] hover:bg-[#0e2c14] text-white text-xs font-bold shadow-sm transition-all cursor-pointer disabled:opacity-60"
                            :disabled="loading"
                        >
                            <span class="material-symbols-outlined text-base" x-show="!loading">search_check</span>
                            <span x-show="!loading">Periksa Kalender</span>
                            <span x-show="loading" x-cloak>Memeriksa...</span>
                        </button>
                    </form>

                    <p x-show="error" x-cloak class="mt-3 rounded-2xl bg-red-50 p-3 text-xs font-medium text-red-700" x-text="error"></p>

                    <div x-show="result" x-cloak class="mt-4 pt-4">
                        <p class="text-xs font-bold text-stone-600 mb-2.5" x-text="'Durasi terpilih: ' + result?.nights + ' malam'"></p>
                        <ul class="space-y-2.5">
                            <template x-for="room in result?.rooms ?? []" :key="room.id_kamar">
                                <li class="rounded-2xl bg-[#faf9f5] p-3.5 space-y-2.5">
                                    <div class="flex items-start justify-between gap-2">
                                        <div>
                                            <p class="text-xs font-extrabold text-stone-900" x-text="room.nama_kamar"></p>
                                            <p class="text-[11px] text-stone-500" x-text="'Maks. ' + room.kapasitas + ' tamu'"></p>
                                        </div>
                                        <div class="text-right">
                                            <span
                                                class="inline-block rounded-full px-2.5 py-0.5 text-[10px] font-bold"
                                                :class="room.tersedia ? 'bg-emerald-100 text-[#13391b]' : 'bg-red-100 text-red-700'"
                                                x-text="room.tersedia ? 'Tersedia' : 'Penuh'"
                                            ></span>
                                            <p class="mt-1 text-xs font-extrabold text-[#13391b]" x-text="formatRupiah(room.total)"></p>
                                        </div>
                                    </div>
                                    <a
                                        x-show="room.tersedia"
                                        :href="bookingUrl(room.id_kamar)"
                                        class="flex w-full items-center justify-center gap-1.5 rounded-full bg-[#ea580c] hover:bg-[#c2410c] px-4 py-2 text-[11px] font-bold text-white transition"
                                        x-text="isWisatawan ? 'Pesan Tanggal Ini' : 'Masuk untuk Pesan'"
                                    ></a>
                                </li>
                            </template>
                        </ul>
                    </div>
                </div>

                <!-- Pengelola Resmi (Deep Forest Green - Serasi Brand HomeStay Go) -->
                <div class="rounded-3xl bg-[#13391b] text-white p-6 shadow-lift">
                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/15 font-extrabold text-base text-orange-300">
                            {{ strtoupper(substr($homestay->pemilik->nama_pemilik, 0, 1)) }}
                        </div>
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-wider text-emerald-300">Pengelola Resmi</p>
                            <h3 class="text-lg font-extrabold text-white">{{ $homestay->pemilik->nama_pemilik }}</h3>
                        </div>
                    </div>
                    <p class="mt-3 text-xs text-emerald-100/80 leading-relaxed">{{ $homestay->pemilik->alamat }}</p>

                    <div class="mt-4 pt-3 flex items-center gap-2 text-xs text-emerald-100/90">
                        <span class="material-symbols-outlined text-sm text-amber-300">verified_user</span>
                        <span>Didampingi Pokdarwis &amp; sistem garansi HomeStay Go.</span>
                    </div>

                    @if ($waHostUrl)
                        <a href="{{ $waHostUrl }}" target="_blank" rel="noopener noreferrer"
                           class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-full bg-white/15 hover:bg-white/25 px-4 py-2.5 text-xs font-bold text-white transition">
                            <span class="material-symbols-outlined text-sm text-emerald-300">chat</span>
                            <span>Tanya Pengelola (WhatsApp)</span>
                        </a>
                    @endif
                </div>

                <!-- Rute & Panduan Lokasi -->
                <div class="rounded-3xl bg-white p-6 shadow-soft">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-orange-50 text-[#ea580c]">
                            <span class="material-symbols-outlined text-lg">map</span>
                        </span>
                        <h3 class="text-base font-extrabold text-stone-900">Rute &amp; Panduan Lokasi</h3>
                    </div>
                    <p class="text-xs text-stone-600 leading-relaxed">
                        {{ $homestay->alamat }}
                    </p>
                    <div class="mt-3 rounded-2xl bg-[#faf9f5] p-3.5 text-xs text-stone-600 space-y-2">
                        <div class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-[#13391b] text-sm mt-0.5">signpost</span>
                            <span><strong>Patokan Dusun:</strong> Ikuti petunjuk desa wisata menuju homestay warga atau gunakan Radar AR di lokasi.</span>
                        </div>
                        <div class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-[#13391b] text-sm mt-0.5">local_parking</span>
                            <span><strong>Akses Kendaraan:</strong> Motor dan mobil dapat masuk hingga area parkir homestay.</span>
                        </div>
                    </div>
                    <div class="mt-4 space-y-2">
                        @if ($homestay->arShelter?->is_aktif)
                            <a href="{{ route('radar.index', ['target' => $homestay->arShelter->id_shelter]) }}"
                               class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-full bg-[#13391b] hover:bg-[#0e2c14] text-white text-xs font-bold shadow-sm transition-all">
                                <span class="material-symbols-outlined text-orange-300 text-base">radar</span>
                                <span>Pandu Arah via Radar AR</span>
                            </a>
                        @endif
                        <a href="{{ $mapsUrl }}"
                           target="_blank" rel="noopener noreferrer"
                           class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-full bg-orange-50 hover:bg-orange-100 text-[#ea580c] text-xs font-bold transition-all">
                            <span class="material-symbols-outlined text-base">directions</span>
                            <span>Buka Rute di Google Maps</span>
                            <span class="material-symbols-outlined text-xs">open_in_new</span>
                        </a>
                    </div>
                </div>

                <!-- Kearifan Lokal Desa -->
                <div class="rounded-3xl bg-emerald-50/70 p-6">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="material-symbols-outlined text-[#13391b] text-xl">volunteer_activism</span>
                        <h3 class="text-base font-extrabold text-stone-900">Kearifan Lokal Desa</h3>
                    </div>
                    <p class="text-xs text-stone-600 leading-relaxed">
                        Sebagai tamu kehormatan di desa wisata, mari saling menghargai bersama warga lokal:
                    </p>
                    <ul class="mt-3 space-y-2 text-xs text-stone-700">
                        <li class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-[#13391b] text-sm shrink-0 mt-0.5">handshake</span>
                            <span><strong>Keramahan Warga:</strong> Saling bertegur sapa santun saat bertemu tetangga dusun.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-[#13391b] text-sm shrink-0 mt-0.5">bedtime</span>
                            <span><strong>Jam Tenang Malam:</strong> Menjaga ketenangan dusun di atas pukul 22.00 WIB.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-[#13391b] text-sm shrink-0 mt-0.5">checkroom</span>
                            <span><strong>Busana Sopan:</strong> Berpakaian santun selama berada di kawasan desa wisata.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-[#13391b] text-sm shrink-0 mt-0.5">eco</span>
                            <span><strong>Kelestarian Lingkungan:</strong> Menjaga kebersihan aliran sungai dan pekarangan desa.</span>
                        </li>
                    </ul>
                </div>

            </aside>
        </div>
    </section>
@endsection
