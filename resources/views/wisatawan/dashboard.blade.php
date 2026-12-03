@extends('layouts.dashboard')

@section('title', 'Dashboard Wisatawan')
@section('page_title', 'Perjalanan Anda')
@section('page_description', 'Pantau pesanan, pembayaran, dan cerita perjalanan Anda di desa wisata.')

@section('page_actions')
    @if (Route::has('homestay.index'))
        <a
            href="{{ route('homestay.index') }}"
            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#13391b] hover:bg-[#0e2c14] text-white text-xs sm:text-sm font-bold shadow-xs hover:shadow-md transition-all cursor-pointer"
        >
            <span class="material-symbols-outlined text-base">travel_explore</span>
            <span>Cari Homestay</span>
        </a>
    @endif
@endsection

@section('dashboard')
    <!-- 1. STRIP ORANYE TIPIS (Vibes Beranda) -->
    <div class="relative overflow-hidden rounded-2xl bg-[#ea580c] text-white px-4 py-3 sm:px-6 shadow-sm mb-5 border border-orange-600/80">
        <div class="flex flex-wrap items-center justify-between gap-3 text-[11px] sm:text-xs font-bold uppercase tracking-wider">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-white text-base">verified</span>
                <span>100% Bebas Double Booking</span>
            </div>
            <div class="hidden sm:flex items-center gap-2">
                <span class="material-symbols-outlined text-white text-base">star</span>
                <span>Terverifikasi Pokdarwis Nusantara</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-white text-base">handshake</span>
                <span>Dukung Ekonomi Warga Lokal</span>
            </div>
        </div>
    </div>

    <!-- 2. HERO BESAR (Gradasi Hijau Hutan) -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#0e2c14] via-[#13391b] to-[#1d5a2b] p-6 sm:p-10 lg:p-12 text-white shadow-xl pb-16 sm:pb-20">
        <!-- Blur Circles Dekoratif -->
        <div class="pointer-events-none absolute -right-16 -top-16 h-72 w-72 rounded-full bg-emerald-400/15 blur-3xl"></div>
        <div class="pointer-events-none absolute -left-12 -bottom-12 h-64 w-64 rounded-full bg-[#ea580c]/15 blur-3xl"></div>
        <div class="pointer-events-none absolute right-1/4 bottom-0 h-44 w-44 rounded-full bg-amber-400/10 blur-2xl"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div class="max-w-2xl">
                <!-- Badge Pill Oranye -->
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-orange-100 text-[#ea580c] text-xs font-extrabold uppercase tracking-wider mb-4 shadow-xs">
                    <span class="material-symbols-outlined text-sm">shield_person</span>
                    <span>Ruang Kerja Wisatawan</span>
                </div>

                <!-- Judul Fraunces -->
                <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-tight leading-tight">
                    Halo, {{ auth()->user()->displayName() }}!
                </h1>

                <!-- Subjudul -->
                <p class="mt-3 text-sm sm:text-base text-stone-200/90 leading-relaxed font-normal">
                    Selamat datang di beranda perjalanan Anda. Pantau status pemesanan homestay, akses e-tiket QR instan, dan jelajahi kehangatan desa wisata binaan Pokdarwis Nusantara.
                </p>
            </div>

            <!-- Tombol Pill Putih "Cari Homestay" -->
            <div class="flex flex-wrap items-center gap-3 shrink-0">
                @if (Route::has('homestay.index'))
                    <a
                        href="{{ route('homestay.index') }}"
                        class="inline-flex items-center gap-2.5 px-6 py-3.5 rounded-full bg-white hover:bg-stone-100 text-[#13391b] text-sm font-bold shadow-lg hover:shadow-xl hover:scale-[1.02] active:scale-[0.98] transition-all group cursor-pointer"
                    >
                        <span class="material-symbols-outlined text-lg text-[#ea580c] group-hover:scale-110 transition-transform">travel_explore</span>
                        <span>Cari Homestay</span>
                        <span class="material-symbols-outlined text-sm text-[#13391b] group-hover:translate-x-1 transition-transform">arrow_forward</span>
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- 3. KARTU STATISTIK (Menumpuk Sedikit ke Hero -mt-10) -->
    <div class="-mt-10 sm:-mt-12 relative z-10 px-3 sm:px-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
            <!-- 1. Total Pemesanan (Aksen Hijau) -->
            <div class="rounded-3xl border border-stone-200/90 bg-white p-5 sm:p-6 shadow-soft hover:shadow-lift hover:-translate-y-0.5 transition-all flex flex-col justify-between">
                <div class="flex items-center justify-between gap-3 mb-4">
                    <span class="text-xs font-bold uppercase tracking-wider text-stone-500">Total Pemesanan</span>
                    <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-800">
                        <span class="material-symbols-outlined text-xl">receipt_long</span>
                    </span>
                </div>
                <div>
                    <span class="font-display text-3xl sm:text-4xl font-extrabold text-stone-900">{{ $stats['total'] }}</span>
                    <div class="mt-2 flex items-center gap-1.5 text-xs text-stone-400">
                        <span class="material-symbols-outlined text-sm text-emerald-600">checklist</span>
                        <span>Semua status riwayat</span>
                    </div>
                </div>
            </div>

            <!-- 2. Akan Menginap (Aksen Biru) -->
            <div class="rounded-3xl border border-stone-200/90 bg-white p-5 sm:p-6 shadow-soft hover:shadow-lift hover:-translate-y-0.5 transition-all flex flex-col justify-between">
                <div class="flex items-center justify-between gap-3 mb-4">
                    <span class="text-xs font-bold uppercase tracking-wider text-stone-500">Akan Menginap</span>
                    <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-sky-100 text-sky-800">
                        <span class="material-symbols-outlined text-xl">calendar_month</span>
                    </span>
                </div>
                <div>
                    <span class="font-display text-3xl sm:text-4xl font-extrabold text-sky-700">{{ $stats['upcoming'] }}</span>
                    <div class="mt-2 flex items-center gap-1.5 text-xs text-sky-700">
                        <span class="h-1.5 w-1.5 rounded-full bg-sky-500"></span>
                        <span class="font-semibold">Siap berangkat</span>
                    </div>
                </div>
            </div>

            <!-- 3. Selesai (Aksen Oranye) -->
            <div class="rounded-3xl border border-stone-200/90 bg-white p-5 sm:p-6 shadow-soft hover:shadow-lift hover:-translate-y-0.5 transition-all flex flex-col justify-between">
                <div class="flex items-center justify-between gap-3 mb-4">
                    <span class="text-xs font-bold uppercase tracking-wider text-stone-500">Selesai Menginap</span>
                    <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-orange-100 text-[#ea580c]">
                        <span class="material-symbols-outlined text-xl">task_alt</span>
                    </span>
                </div>
                <div>
                    <span class="font-display text-3xl sm:text-4xl font-extrabold text-[#ea580c]">{{ $stats['selesai'] }}</span>
                    <div class="mt-2 flex items-center gap-1.5 text-xs text-orange-700">
                        <span class="material-symbols-outlined text-sm text-[#ea580c]">verified</span>
                        <span class="font-semibold">Perjalanan tuntas</span>
                    </div>
                </div>
            </div>

            <!-- 4. Total Pengeluaran (Aksen Hijau Tua) -->
            <div class="rounded-3xl border border-stone-200/90 bg-white p-5 sm:p-6 shadow-soft hover:shadow-lift hover:-translate-y-0.5 transition-all flex flex-col justify-between">
                <div class="flex items-center justify-between gap-3 mb-4">
                    <span class="text-xs font-bold uppercase tracking-wider text-stone-500">Total Pengeluaran</span>
                    <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-forest-100 text-[#13391b]">
                        <span class="material-symbols-outlined text-xl">payments</span>
                    </span>
                </div>
                <div>
                    <span class="font-display text-2xl sm:text-3xl font-extrabold text-[#13391b] truncate block">{{ rupiah($stats['pengeluaran']) }}</span>
                    <div class="mt-2 flex items-center gap-1.5 text-xs text-stone-400">
                        <span class="material-symbols-outlined text-sm text-[#13391b]">savings</span>
                        <span>Aktif &amp; terverifikasi</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 4. PEMESANAN TERBARU (Kartu-kartu Mewah Rural) -->
    <div class="mt-10">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 mb-6">
            <div>
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-[#13391b] text-xs font-bold uppercase tracking-wider mb-1.5">
                    <span class="material-symbols-outlined text-xs text-[#ea580c]">history</span>
                    <span>Aktivitas Reservasi</span>
                </div>
                <h2 class="font-display text-2xl sm:text-3xl font-bold text-stone-900">Pemesanan Terbaru</h2>
                <p class="mt-1 text-xs sm:text-sm text-stone-500">Lima pemesanan terakhir yang Anda lakukan di desa wisata.</p>
            </div>
            @if (Route::has('wisatawan.booking.index'))
                <a
                    href="{{ route('wisatawan.booking.index') }}"
                    class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-[#13391b] hover:text-[#ea580c] transition-colors group"
                >
                    <span>Lihat semua pemesanan</span>
                    <span class="material-symbols-outlined text-base group-hover:translate-x-1 transition-transform">arrow_forward</span>
                </a>
            @endif
        </div>

        @if ($bookings->isEmpty())
            <div class="rounded-3xl border border-stone-200/90 bg-white p-8 sm:p-12 text-center shadow-xs">
                <div class="w-16 h-16 rounded-3xl bg-emerald-50 text-[#13391b] flex items-center justify-center mx-auto mb-4 shadow-inner">
                    <span class="material-symbols-outlined text-3xl text-emerald-700">travel_explore</span>
                </div>
                <h3 class="font-display text-xl sm:text-2xl font-bold text-stone-900">Belum Ada Pemesanan</h3>
                <p class="mt-2 text-xs sm:text-sm text-stone-500 max-w-md mx-auto leading-relaxed">
                    Mulai jelajahi pilihan homestay desa binaan Pokdarwis, pilih tanggal liburan, dan pesan kamar pertama Anda dengan aman.
                </p>
                @if (Route::has('homestay.index'))
                    <div class="mt-6">
                        <a
                            href="{{ route('homestay.index') }}"
                            class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-[#13391b] hover:bg-[#0e2c14] text-white text-xs sm:text-sm font-bold shadow-md hover:shadow-lg transition-all"
                        >
                            <span class="material-symbols-outlined text-base">travel_explore</span>
                            <span>Jelajahi Homestay Sekarang</span>
                        </a>
                    </div>
                @endif
            </div>
        @else
            <div class="space-y-4">
                @foreach ($bookings as $booking)
                    <div class="rounded-3xl border border-stone-200/90 bg-white p-5 sm:p-6 shadow-xs hover:shadow-md transition-all flex flex-col md:flex-row md:items-center justify-between gap-5 group">
                        <div class="flex items-start sm:items-center gap-4 sm:gap-5 min-w-0">
                            <!-- Thumbnail / Placeholder Gradasi Hijau Botol -->
                            <div class="h-20 w-20 sm:h-24 sm:w-24 shrink-0 rounded-2xl bg-gradient-to-br from-[#0e2c14] via-[#13391b] to-[#1d5a2b] flex flex-col items-center justify-center text-white shadow-inner relative overflow-hidden group-hover:scale-105 transition-transform duration-300">
                                <div class="pointer-events-none absolute -right-3 -top-3 h-10 w-10 rounded-full bg-emerald-400/20 blur-md"></div>
                                <span class="material-symbols-outlined text-2xl sm:text-3xl text-emerald-300">cottage</span>
                                <span class="text-[9px] uppercase font-bold tracking-wider text-emerald-200/80 mt-0.5">Homestay</span>
                            </div>

                            <!-- Detail Booking -->
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2.5 mb-1.5">
                                    <h3 class="font-display text-lg sm:text-xl font-bold text-stone-900 group-hover:text-[#13391b] transition-colors truncate">
                                        {{ $booking->kamar->homestay->nama_homestay }}
                                    </h3>

                                    @php
                                        $statusKey = $booking->status->value;
                                        $statusBadge = match ($statusKey) {
                                            'selesai' => ['bg-emerald-50 text-emerald-800 border-emerald-200', 'bg-emerald-600', 'Selesai'],
                                            'dikonfirmasi' => ['bg-sky-50 text-sky-800 border-sky-200', 'bg-sky-600', 'Dikonfirmasi'],
                                            'menunggu_pembayaran' => ['bg-amber-50 text-amber-800 border-amber-200', 'bg-amber-500', 'Menunggu Pembayaran'],
                                            'menunggu_verifikasi' => ['bg-orange-50 text-orange-800 border-orange-200', 'bg-[#ea580c]', 'Menunggu Verifikasi'],
                                            'ditolak' => ['bg-red-50 text-red-800 border-red-200', 'bg-red-600', 'Ditolak'],
                                            'dibatalkan' => ['bg-stone-100 text-stone-700 border-stone-200', 'bg-stone-500', 'Dibatalkan'],
                                            default => ['bg-stone-100 text-stone-700 border-stone-200', 'bg-stone-500', status_label($statusKey)],
                                        };
                                    @endphp
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-bold border {{ $statusBadge[0] }} shadow-2xs">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $statusBadge[1] }}" aria-hidden="true"></span>
                                        <span>{{ $statusBadge[2] }}</span>
                                    </span>
                                </div>

                                <p class="text-xs sm:text-sm font-semibold text-stone-700 flex items-center gap-1.5 flex-wrap">
                                    <span class="text-emerald-900 font-bold">{{ $booking->kamar->nama_kamar }}</span>
                                    <span class="text-stone-300">&bull;</span>
                                    <span class="text-stone-500">{{ $booking->jumlah_malam }} malam</span>
                                    <span class="text-stone-300">&bull;</span>
                                    <span class="text-stone-500">{{ $booking->jumlah_tamu }} tamu</span>
                                </p>

                                <div class="mt-2 flex items-center gap-2 text-xs text-stone-500">
                                    <span class="material-symbols-outlined text-sm text-[#ea580c]">calendar_month</span>
                                    <span>{{ tanggal_id($booking->tgl_checkin) }} &mdash; {{ tanggal_id($booking->tgl_checkout) }}</span>
                                    <span class="text-stone-300 hidden sm:inline">&bull;</span>
                                    <span class="text-stone-400 hidden sm:inline">Dipesan {{ tanggal_id($booking->tgl_booking) }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Harga & Tombol Aksi -->
                        <div class="flex items-center justify-between md:flex-col md:items-end gap-3 pt-3 md:pt-0 border-t md:border-t-0 border-stone-100 shrink-0">
                            <div class="text-left md:text-right">
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-stone-400">Total Biaya</span>
                                <span class="font-display text-xl sm:text-2xl font-extrabold text-[#13391b]">{{ rupiah($booking->total_harga) }}</span>
                            </div>

                            <div class="flex items-center gap-2">
                                @if (in_array($booking->status->value, ['dikonfirmasi', 'selesai']) && Route::has('wisatawan.booking.ticket'))
                                    <a
                                        href="{{ route('wisatawan.booking.ticket', $booking) }}"
                                        class="inline-flex items-center gap-1 px-3.5 py-2 rounded-full border border-orange-200 bg-orange-50 hover:bg-orange-100 text-[#ea580c] font-bold text-xs transition-all shadow-2xs"
                                        title="Buka E-Tiket"
                                    >
                                        <span class="material-symbols-outlined text-sm">qr_code_2</span>
                                        <span class="hidden sm:inline">E-Tiket</span>
                                    </a>
                                @endif

                                @if (Route::has('wisatawan.booking.show'))
                                    <a
                                        href="{{ route('wisatawan.booking.show', $booking) }}"
                                        class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full bg-stone-100 hover:bg-[#13391b] text-stone-800 hover:text-white font-bold text-xs transition-all shadow-2xs hover:shadow-xs group/btn cursor-pointer"
                                    >
                                        <span>Lihat detail</span>
                                        <span class="material-symbols-outlined text-sm group-hover/btn:translate-x-0.5 transition-transform">arrow_forward</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
