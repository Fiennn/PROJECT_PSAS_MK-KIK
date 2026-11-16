@extends('layouts.app')

@section('title', $paket->nama_paket)

@section('content')
    @php
        $homestay = $paket->homestay;
        $availableRooms = $homestay->kamar->where('status.value', 'tersedia');
        $rawPhone = preg_replace('/[^0-9]/', '', (string) ($homestay->pemilik->no_hp ?? ''));
        if (str_starts_with($rawPhone, '08')) {
            $rawPhone = '628'.substr($rawPhone, 2);
        }
        $waUrl = $rawPhone
            ? 'https://wa.me/'.$rawPhone.'?text='.urlencode("Halo {$homestay->pemilik->nama_pemilik}, saya tertarik dengan paket wisata \"{$paket->nama_paket}\" di {$homestay->nama_homestay}.")
            : null;
        $mapsUrl = ($homestay->latitude && $homestay->longitude)
            ? 'https://www.google.com/maps/dir/?api=1&destination='.$homestay->latitude.','.$homestay->longitude
            : 'https://www.google.com/maps/search/?api=1&query='.urlencode($homestay->nama_homestay.' '.$homestay->alamat);
    @endphp

    <div class="relative overflow-hidden">
        <div class="pointer-events-none absolute inset-0 z-0">
            <img
                src="{{ $paket->coverPhoto() }}"
                alt=""
                aria-hidden="true"
                class="h-full w-full object-cover opacity-[0.06]"
            >
            <div class="absolute inset-0 bg-gradient-to-b from-[#faf9f5]/85 via-transparent to-[#faf9f5]"></div>
        </div>

        <div class="relative z-10 mx-auto max-w-7xl px-3 py-5 sm:px-6 lg:px-8 sm:py-10 space-y-5 sm:space-y-8">
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-1.5 sm:gap-2 text-[11px] sm:text-xs font-semibold text-stone-500">
            <a href="{{ route('home') }}" class="hover:text-[#13391b] transition">Beranda</a>
            <span class="material-symbols-outlined text-sm">chevron_right</span>
            <a href="{{ route('paket.index') }}" class="hover:text-[#13391b] transition">Paket Wisata</a>
            <span class="material-symbols-outlined text-sm">chevron_right</span>
            <span class="text-stone-900 font-bold truncate">{{ $paket->nama_paket }}</span>
        </nav>

        <!-- Hero Card -->
        <div class="grid gap-4 sm:gap-6 lg:grid-cols-[1.15fr_0.85fr] items-stretch">
            <div class="relative rounded-2xl sm:rounded-3xl overflow-hidden shadow-soft bg-stone-100 min-h-[220px] sm:min-h-[380px]">
                <img
                    src="{{ $paket->coverPhoto() }}"
                    alt="{{ $paket->nama_paket }}"
                    class="h-full w-full object-cover"
                >
                <div class="absolute inset-0 bg-gradient-to-t from-black/65 via-black/15 to-transparent"></div>
                <div class="absolute top-4 left-4 flex flex-wrap gap-2">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white/95 px-3.5 py-1.5 text-xs font-bold text-stone-900 shadow-sm">
                        <span class="material-symbols-outlined text-sm text-[#ea580c]">schedule</span>
                        <span>Durasi {{ $paket->durasi }}</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#13391b]/95 px-3.5 py-1.5 text-xs font-bold text-white shadow-sm">
                        <span class="material-symbols-outlined text-sm text-orange-300">verified</span>
                        <span>Dipandu Warga Lokal</span>
                    </span>
                </div>
                <div class="absolute bottom-5 left-5 right-5 text-white">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-orange-300">{{ $homestay->alamat }}</p>
                    <h1 class="mt-1 text-2xl sm:text-3xl lg:text-4xl font-extrabold leading-tight">{{ $paket->nama_paket }}</h1>
                </div>
            </div>

            <div class="rounded-3xl bg-white p-6 sm:p-8 shadow-soft flex flex-col justify-between gap-6">
                <div>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-orange-50 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-[#ea580c]">
                        <span class="material-symbols-outlined text-sm">local_activity</span>
                        <span>Pengalaman Desa Mitra</span>
                    </span>

                    <div class="mt-4 flex items-baseline gap-2">
                        <span class="text-3xl sm:text-4xl font-extrabold text-[#13391b]">{{ rupiah($paket->harga) }}</span>
                        <span class="text-sm font-medium text-stone-500">/ peserta</span>
                    </div>

                    <p class="mt-4 text-sm leading-relaxed text-stone-600">
                        {{ $paket->deskripsi }}
                    </p>

                    <div class="mt-6 grid grid-cols-2 gap-3 text-xs">
                        <div class="rounded-2xl bg-[#faf9f5] p-3.5">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Penyelenggara</span>
                            <p class="mt-1 font-extrabold text-stone-900 truncate">{{ $homestay->nama_homestay }}</p>
                        </div>
                        <div class="rounded-2xl bg-[#faf9f5] p-3.5">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Durasi Kegiatan</span>
                            <p class="mt-1 font-extrabold text-stone-900">{{ $paket->durasi }}</p>
                        </div>
                    </div>
                </div>

                <div class="space-y-2.5">
                    <a
                        href="#pilih-kamar"
                        class="flex w-full items-center justify-center gap-2 rounded-full bg-[#13391b] hover:bg-[#0e2c14] px-6 py-3.5 text-sm font-bold text-white shadow-sm transition"
                    >
                        <span class="material-symbols-outlined text-lg text-orange-300">shopping_bag</span>
                        <span>Pesan Paket Bersama Kamar</span>
                    </a>

                    <div class="grid grid-cols-2 gap-2.5">
                        <a
                            href="{{ route('homestay.show', $homestay) }}"
                            class="inline-flex items-center justify-center gap-1.5 rounded-full bg-[#faf9f5] hover:bg-stone-200 px-4 py-2.5 text-xs font-bold text-stone-800 transition"
                        >
                            <span class="material-symbols-outlined text-sm text-[#13391b]">visibility</span>
                            <span>Lihat Homestay</span>
                        </a>
                        @if ($waUrl)
                            <a
                                href="{{ $waUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center justify-center gap-1.5 rounded-full bg-emerald-50 hover:bg-emerald-100 px-4 py-2.5 text-xs font-bold text-[#13391b] transition"
                            >
                                <span class="material-symbols-outlined text-sm text-[#25D366]">chat</span>
                                <span>Tanya Pemandu</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Detail Konten & Pilih Kamar -->
        <div class="grid gap-6 lg:grid-cols-[1.35fr_0.65fr] lg:items-start">
            <div class="space-y-6">
                <!-- Pilih Kamar Penyelenggara -->
                <div id="pilih-kamar" class="rounded-3xl bg-white p-6 sm:p-8 shadow-soft scroll-mt-24">
                    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                        <div>
                            <h2 class="text-xl sm:text-2xl font-extrabold text-stone-900">Pilih Kamar untuk Mengambil Paket Ini</h2>
                            <p class="mt-1 text-xs text-stone-500">
                                Paket <strong>{{ $paket->nama_paket }}</strong> akan otomatis terpilih di formulir pemesanan kamar pilihan Anda.
                            </p>
                        </div>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3.5 py-1.5 text-xs font-bold text-[#13391b]">
                            <span class="material-symbols-outlined text-sm">bed</span>
                            <span>{{ $availableRooms->count() }} Kamar Tersedia</span>
                        </span>
                    </div>

                    @if ($availableRooms->isEmpty())
                        <div class="rounded-2xl bg-[#faf9f5] p-6 text-center text-xs text-stone-500">
                            Saat ini belum ada kamar aktif di {{ $homestay->nama_homestay }}. Silakan cek homestay mitra lain.
                        </div>
                    @else
                        <div class="space-y-3">
                            @foreach ($availableRooms as $room)
                                <div class="rounded-2xl bg-[#faf9f5] p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 hover:bg-stone-100/80 transition">
                                    <div>
                                        <h3 class="text-base font-extrabold text-stone-900">{{ $room->nama_kamar }}</h3>
                                        <p class="mt-1 text-xs text-stone-500">Kapasitas maks. {{ $room->kapasitas }} tamu · Termasuk sarapan desa</p>
                                        <p class="mt-2 text-lg font-extrabold text-[#13391b]">
                                            {{ rupiah($room->harga_per_malam) }} <span class="text-xs font-medium text-stone-500">/ malam</span>
                                        </p>
                                    </div>

                                    <div class="shrink-0">
                                        @auth
                                            @if (auth()->user()->role->value === 'wisatawan')
                                                <a
                                                    href="{{ route('wisatawan.booking.create', [$room, 'paket' => $paket->id_paket]) }}"
                                                    class="inline-flex w-full sm:w-auto items-center justify-center gap-2 rounded-full bg-[#13391b] hover:bg-[#0e2c14] px-5 py-3 text-xs font-bold text-white shadow-sm transition"
                                                >
                                                    <span class="material-symbols-outlined text-base text-orange-300">shopping_bag</span>
                                                    <span>Pesan Paket + Kamar Ini</span>
                                                </a>
                                            @else
                                                <span class="text-xs font-semibold text-stone-400">Khusus akun wisatawan</span>
                                            @endif
                                        @else
                                            <a
                                                href="{{ route('wisatawan.booking.create', [$room, 'paket' => $paket->id_paket]) }}"
                                                class="inline-flex w-full sm:w-auto items-center justify-center gap-2 rounded-full bg-[#13391b] hover:bg-[#0e2c14] px-5 py-3 text-xs font-bold text-white shadow-sm transition"
                                            >
                                                <span class="material-symbols-outlined text-base text-orange-300">login</span>
                                                <span>Masuk &amp; Pesan Paket</span>
                                            </a>
                                        @endauth
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Highlight & Persiapan Tamu -->
                <div class="rounded-3xl bg-white p-6 sm:p-8 shadow-soft">
                    <h2 class="text-lg font-extrabold text-stone-900 mb-4">Yang Didapat &amp; Panduan Mengikuti Aktivitas</h2>
                    <div class="grid gap-3 sm:grid-cols-2 text-xs">
                        <div class="rounded-2xl bg-[#faf9f5] p-4 flex items-start gap-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-[#13391b]">
                                <span class="material-symbols-outlined text-base">groups</span>
                            </span>
                            <div>
                                <p class="font-extrabold text-stone-900">Pemandu Warga Lokal</p>
                                <p class="mt-0.5 text-stone-500">Didampingi langsung oleh pengelola Pokdarwis atau tuan rumah berpengalaman.</p>
                            </div>
                        </div>
                        <div class="rounded-2xl bg-[#faf9f5] p-4 flex items-start gap-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-orange-100 text-[#ea580c]">
                                <span class="material-symbols-outlined text-base">payments</span>
                            </span>
                            <div>
                                <p class="font-extrabold text-stone-900">Pembayaran Transparan</p>
                                <p class="mt-0.5 text-stone-500">100% biaya paket masuk dalam total reservasi resmi tanpa pungutan liar di lokasi.</p>
                            </div>
                        </div>
                        <div class="rounded-2xl bg-[#faf9f5] p-4 flex items-start gap-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-[#13391b]">
                                <span class="material-symbols-outlined text-base">checkroom</span>
                            </span>
                            <div>
                                <p class="font-extrabold text-stone-900">Siapkan Pakaian Nyaman</p>
                                <p class="mt-0.5 text-stone-500">Gunakan alas kaki anti-selip untuk kegiatan alam atau pakaian sopan saat aktivitas adat.</p>
                            </div>
                        </div>
                        <div class="rounded-2xl bg-[#faf9f5] p-4 flex items-start gap-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-orange-100 text-[#ea580c]">
                                <span class="material-symbols-outlined text-base">schedule</span>
                            </span>
                            <div>
                                <p class="font-extrabold text-stone-900">Koordinasi Jam Mulai</p>
                                <p class="mt-0.5 text-stone-500">Tulis jam kedatangan pada kolom Catatan Tamu saat memesan kamar.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar Info Tuan Rumah & Lokasi -->
            <aside class="space-y-5 lg:sticky lg:top-28">
                <div class="rounded-3xl bg-[#13391b] text-white p-6 shadow-lift">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-300">Homestay Tuan Rumah</span>
                    <h3 class="mt-1.5 text-xl font-extrabold text-white">{{ $homestay->nama_homestay }}</h3>
                    <p class="mt-1 text-xs text-emerald-100/80">{{ $homestay->pemilik->nama_pemilik }}</p>
                    <p class="mt-2 text-xs text-emerald-100/75 leading-relaxed">{{ $homestay->alamat }}</p>

                    <div class="mt-5 space-y-2.5">
                        <a
                            href="{{ $mapsUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="flex w-full items-center justify-center gap-2 rounded-full bg-white/15 hover:bg-white/25 px-4 py-2.5 text-xs font-bold text-white transition"
                        >
                            <span class="material-symbols-outlined text-sm text-orange-300">directions</span>
                            <span>Buka Rute Google Maps</span>
                        </a>
                        @if ($homestay->arShelter)
                            <a
                                href="{{ route('radar.index', ['target' => $homestay->arShelter->id_shelter]) }}"
                                class="flex w-full items-center justify-center gap-2 rounded-full bg-[#ea580c] hover:bg-[#c2410c] px-4 py-2.5 text-xs font-bold text-white transition"
                            >
                                <span class="material-symbols-outlined text-sm">radar</span>
                                <span>Pandu via Radar AR</span>
                            </a>
                        @endif
                    </div>
                </div>
            </aside>
        </div>

        <!-- Paket Terkait -->
        @if ($relatedPackages->isNotEmpty())
            <section class="pt-4">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-xl font-extrabold text-stone-900">Aktivitas Desa Lainnya</h2>
                    <a href="{{ route('paket.index') }}" class="inline-flex items-center gap-1 text-xs font-bold text-[#13391b] hover:text-[#ea580c] transition">
                        <span>Lihat Semua Aktivitas</span>
                        <span class="material-symbols-outlined text-sm">arrow_forward</span>
                    </a>
                </div>
                <div class="grid gap-5 sm:grid-cols-3">
                    @foreach ($relatedPackages as $rel)
                        <a href="{{ route('paket.show', $rel) }}" class="rounded-3xl bg-white p-4 shadow-soft hover:shadow-lift transition flex items-center gap-4 group">
                            <img src="{{ $rel->coverPhoto() }}" alt="{{ $rel->nama_paket }}" class="h-20 w-20 rounded-2xl object-cover shrink-0">
                            <div class="min-w-0">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-[#ea580c]">{{ $rel->durasi }}</span>
                                <h3 class="text-sm font-extrabold text-stone-900 group-hover:text-[#13391b] truncate">{{ $rel->nama_paket }}</h3>
                                <p class="text-[11px] text-stone-500 truncate">{{ $rel->homestay->nama_homestay }}</p>
                                <p class="mt-1 text-xs font-extrabold text-[#13391b]">{{ rupiah($rel->harga) }} / orang</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
        </div>
    </div>
@endsection
