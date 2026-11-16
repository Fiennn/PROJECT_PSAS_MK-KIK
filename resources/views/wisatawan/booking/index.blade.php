@extends('layouts.dashboard')

@section('title', 'Pemesanan Saya')
@section('page_title', 'Pemesanan & E-Tiket Saya')
@section('page_description', 'Pantau batas bayar 12 jam, status verifikasi Pokdarwis, unduh E-Tiket QR, dan riwayat menginap Anda di desa wisata.')
@section('hero_image', 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=1800&q=80')

@section('page_actions')
    @if (Route::has('homestay.index'))
        <a href="{{ route('homestay.index') }}" class="inline-flex items-center gap-2 rounded-full bg-[#ea580c] hover:bg-[#c2410c] px-5 py-3 text-xs font-bold text-white shadow-sm transition-all duration-200 hover:-translate-y-0.5">
            <span class="material-symbols-outlined text-base">travel_explore</span>
            <span>Jelajahi Homestay</span>
        </a>
    @endif
    <a href="{{ route('paket.index') }}" class="inline-flex items-center gap-2 rounded-full bg-white/15 hover:bg-white/25 backdrop-blur-xs px-5 py-3 text-xs font-bold text-white transition">
        <span class="material-symbols-outlined text-base text-orange-300">local_activity</span>
        <span>Paket Wisata</span>
    </a>
@endsection

@section('dashboard')
    @php
        $counts = $statusCounts ?? [];
        $statusTabs = [
            '' => ['label' => 'Semua', 'icon' => 'apps', 'count' => (int) ($counts['all'] ?? $bookings->total())],
            'menunggu_pembayaran' => ['label' => 'Menunggu Bayar', 'icon' => 'payments', 'count' => (int) ($counts['menunggu_pembayaran'] ?? 0)],
            'menunggu_verifikasi' => ['label' => 'Verifikasi Admin', 'icon' => 'hourglass_top', 'count' => (int) ($counts['menunggu_verifikasi'] ?? 0)],
            'dikonfirmasi' => ['label' => 'Dikonfirmasi', 'icon' => 'verified', 'count' => (int) ($counts['dikonfirmasi'] ?? 0)],
            'selesai' => ['label' => 'Selesai', 'icon' => 'task_alt', 'count' => (int) ($counts['selesai'] ?? 0)],
            'ditolak' => ['label' => 'Ditolak', 'icon' => 'cancel', 'count' => (int) ($counts['ditolak'] ?? 0)],
            'dibatalkan' => ['label' => 'Dibatalkan', 'icon' => 'block', 'count' => (int) ($counts['dibatalkan'] ?? 0)],
        ];
    @endphp

    <!-- Ringkasan Cepat Status (Selalu 3 Kolom Sejajar di HP agar Tidak Memanjang Vertikal) -->
    <div class="grid grid-cols-3 gap-2 sm:gap-4">
        <div class="rounded-2xl sm:rounded-3xl bg-white p-3 sm:p-5 shadow-soft flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-4 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-lift">
            <div class="flex h-9 w-9 sm:h-12 sm:w-12 shrink-0 items-center justify-center rounded-xl sm:rounded-2xl bg-orange-50 text-[#ea580c]">
                <span class="material-symbols-outlined text-lg sm:text-2xl">payments</span>
            </div>
            <div class="min-w-0">
                <p class="text-[9px] sm:text-[11px] font-bold uppercase tracking-wider text-stone-400 truncate">Menunggu Bayar</p>
                <p class="mt-0.5 text-lg sm:text-2xl font-extrabold text-stone-900">{{ (int) ($counts['menunggu_pembayaran'] ?? 0) }}</p>
            </div>
        </div>

        <div class="rounded-2xl sm:rounded-3xl bg-white p-3 sm:p-5 shadow-soft flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-4 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-lift">
            <div class="flex h-9 w-9 sm:h-12 sm:w-12 shrink-0 items-center justify-center rounded-xl sm:rounded-2xl bg-emerald-50 text-[#13391b]">
                <span class="material-symbols-outlined text-lg sm:text-2xl">qr_code_2</span>
            </div>
            <div class="min-w-0">
                <p class="text-[9px] sm:text-[11px] font-bold uppercase tracking-wider text-stone-400 truncate">E-Tiket Aktif</p>
                <p class="mt-0.5 text-lg sm:text-2xl font-extrabold text-[#13391b]">{{ (int) ($counts['dikonfirmasi'] ?? 0) }}</p>
            </div>
        </div>

        <div class="rounded-2xl sm:rounded-3xl bg-white p-3 sm:p-5 shadow-soft flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-4 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-lift">
            <div class="flex h-9 w-9 sm:h-12 sm:w-12 shrink-0 items-center justify-center rounded-xl sm:rounded-2xl bg-[#faf9f5] text-stone-700">
                <span class="material-symbols-outlined text-lg sm:text-2xl text-emerald-700">task_alt</span>
            </div>
            <div class="min-w-0">
                <p class="text-[9px] sm:text-[11px] font-bold uppercase tracking-wider text-stone-400 truncate">Selesai</p>
                <p class="mt-0.5 text-lg sm:text-2xl font-extrabold text-stone-900">{{ (int) ($counts['selesai'] ?? 0) }}</p>
            </div>
        </div>
    </div>

    <!-- Filter Status Pills dengan Ikon & Angka -->
    <div class="rounded-2xl sm:rounded-3xl bg-white p-2 sm:p-4 shadow-soft">
        <div class="flex items-center gap-1.5 sm:gap-2 overflow-x-auto no-scrollbar">
            @foreach ($statusTabs as $value => $tabInfo)
                @php $activeTab = (string) $status === (string) $value; @endphp
                <a
                    href="{{ $value === '' ? route('wisatawan.booking.index') : route('wisatawan.booking.index', ['status' => $value]) }}"
                    class="focus-ring inline-flex shrink-0 items-center gap-1.5 sm:gap-2 rounded-xl sm:rounded-2xl px-3 py-1.5 sm:px-4 sm:py-2 text-[11px] sm:text-xs font-bold transition-all duration-200 {{ $activeTab ? 'bg-[#13391b] text-white shadow-xs' : 'bg-[#faf9f5] text-stone-700 hover:bg-emerald-50 hover:text-[#13391b]' }}"
                >
                    <span class="material-symbols-outlined text-sm sm:text-base {{ $activeTab ? 'text-orange-300' : 'text-stone-400' }}">{{ $tabInfo['icon'] }}</span>
                    <span>{{ $tabInfo['label'] }}</span>
                    @if ($tabInfo['count'] > 0)
                        <span class="inline-flex h-4 sm:h-5 min-w-4 sm:min-w-5 items-center justify-center rounded-full px-1 text-[9px] sm:text-[10px] font-extrabold {{ $activeTab ? 'bg-[#ea580c] text-white' : 'bg-white text-stone-600 shadow-2xs' }}">
                            {{ $tabInfo['count'] }}
                        </span>
                    @endif
                </a>
            @endforeach
        </div>
    </div>

    @if ($bookings->isEmpty())
        <div class="rounded-3xl bg-white p-10 sm:p-14 text-center shadow-soft space-y-4">
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-3xl bg-emerald-50 text-[#13391b]">
                <span class="material-symbols-outlined text-3xl">luggage</span>
            </div>
            <div>
                <h2 class="text-lg font-extrabold text-stone-900">Belum Ada Pemesanan pada Kategori Ini</h2>
                <p class="mt-1 text-xs sm:text-sm text-stone-500 max-w-md mx-auto">
                    Temukan homestay warga yang terverifikasi atau tambahkan paket aktivitas lokal untuk rencana liburanmu berikutnya.
                </p>
            </div>
            <div class="pt-1 flex flex-wrap justify-center gap-3">
                @if (Route::has('homestay.index'))
                    <a href="{{ route('homestay.index') }}" class="inline-flex items-center gap-2 rounded-full bg-[#13391b] hover:bg-[#0e2c14] px-6 py-3 text-xs font-bold text-white shadow-sm transition">
                        <span class="material-symbols-outlined text-base text-orange-300">travel_explore</span>
                        <span>Jelajahi Homestay</span>
                    </a>
                @endif
                @if ($status)
                    <a href="{{ route('wisatawan.booking.index') }}" class="inline-flex items-center gap-2 rounded-full bg-[#faf9f5] hover:bg-stone-100 px-5 py-3 text-xs font-bold text-stone-700 transition">
                        <span class="material-symbols-outlined text-base">refresh</span>
                        <span>Lihat Semua Pemesanan</span>
                    </a>
                @endif
            </div>
        </div>
    @else
        <div class="space-y-4">
            @foreach ($bookings as $booking)
                @php
                    $homestay = $booking->kamar->homestay;
                    $statusVal = $booking->status->value;
                @endphp
                <article class="group rounded-2xl sm:rounded-3xl bg-white p-3.5 sm:p-5 shadow-soft hover:shadow-lift transition-all duration-300 hover:-translate-y-0.5 flex flex-col lg:flex-row lg:items-center gap-3.5 sm:gap-5">
                    <!-- Thumbnail Homestay -->
                    <a href="{{ route('wisatawan.booking.show', $booking) }}" class="relative h-32 w-full sm:h-36 lg:w-52 shrink-0 overflow-hidden rounded-xl sm:rounded-2xl bg-stone-100">
                        <img
                            src="{{ $homestay->coverPhotoUrl() }}"
                            alt="{{ $homestay->nama_homestay }}"
                            loading="lazy"
                            class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-black/55 via-transparent to-transparent"></div>
                        <span class="absolute top-2.5 left-2.5 rounded-full bg-white/95 px-2.5 py-1 text-[10px] font-mono font-extrabold text-stone-900 shadow-xs">
                            #{{ kode_tiket($booking->id_booking) }}
                        </span>
                        <span class="absolute bottom-2.5 left-2.5 inline-flex items-center gap-1 rounded-full bg-black/60 backdrop-blur-xs px-2.5 py-1 text-[10px] font-semibold text-white">
                            <span class="material-symbols-outlined text-xs text-orange-300">bed</span>
                            <span>{{ $booking->jumlah_malam }} Malam</span>
                        </span>
                    </a>

                    <!-- Info Reservasi Utama -->
                    <div class="flex-1 min-w-0 space-y-2">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="text-lg font-extrabold text-stone-900 group-hover:text-[#13391b] transition-colors">
                                <a href="{{ route('wisatawan.booking.show', $booking) }}">{{ $homestay->nama_homestay }}</a>
                            </h2>
                            <x-badge :status="$statusVal" />
                        </div>

                        <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs font-semibold text-stone-600">
                            <span class="inline-flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-sm text-[#13391b]">door_front</span>
                                <span>{{ $booking->kamar->nama_kamar }}</span>
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-sm text-stone-400">group</span>
                                <span>{{ $booking->jumlah_tamu }} tamu</span>
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-sm text-stone-400">calendar_month</span>
                                <span>{{ tanggal_id($booking->tgl_checkin) }} – {{ tanggal_id($booking->tgl_checkout) }}</span>
                            </span>
                        </div>

                        <p class="text-[11px] text-stone-400 flex items-center gap-1">
                            <span class="material-symbols-outlined text-xs">location_on</span>
                            <span class="truncate">{{ $homestay->alamat }} · Dipesan {{ tanggal_id($booking->tgl_booking) }}</span>
                        </p>

                        <div class="flex flex-wrap items-center gap-2 pt-0.5">
                            @if ($booking->paket->isNotEmpty())
                                <span class="inline-flex items-center gap-1 rounded-full bg-orange-50 px-3 py-1 text-[11px] font-bold text-[#ea580c]">
                                    <span class="material-symbols-outlined text-xs">local_activity</span>
                                    <span>{{ $booking->paket->map(fn ($package) => $package->nama_paket.' ('.$package->pivot->jumlah_peserta.' org)')->join(', ') }}</span>
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 rounded-full bg-[#faf9f5] px-3 py-1 text-[11px] font-semibold text-stone-500">
                                    <span class="material-symbols-outlined text-xs">night_shelter</span>
                                    <span>Menginap Saja</span>
                                </span>
                            @endif

                            @if ($statusVal === 'menunggu_pembayaran' && $booking->batas_bayar_at)
                                <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-3 py-1 text-[11px] font-bold text-amber-800">
                                    <span class="material-symbols-outlined text-xs">schedule</span>
                                    <span>Batas bayar {{ $booking->batas_bayar_at->format('d M H:i') }} WIB</span>
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Harga & Tombol Aksi Kontekstual -->
                    <div class="flex shrink-0 flex-row lg:flex-col items-center lg:items-end justify-between gap-3 pt-3 lg:pt-0 border-t lg:border-t-0 lg:border-l border-stone-100 lg:pl-5">
                        <div class="lg:text-right">
                            <span class="block text-[10px] font-bold uppercase tracking-wider text-stone-400">Total Tagihan</span>
                            <p class="text-xl font-extrabold text-[#13391b]">{{ rupiah($booking->total_harga) }}</p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            @if ($statusVal === 'menunggu_pembayaran')
                                <a href="{{ route('wisatawan.booking.show', $booking) }}"
                                   class="inline-flex items-center gap-1.5 rounded-full bg-[#ea580c] hover:bg-[#c2410c] px-4 py-2.5 text-xs font-bold text-white shadow-xs transition">
                                    <span class="material-symbols-outlined text-sm">payments</span>
                                    <span>Bayar Sekarang</span>
                                </a>
                            @elseif (in_array($statusVal, ['dikonfirmasi', 'selesai']))
                                <a href="{{ route('wisatawan.booking.ticket', $booking) }}"
                                   class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 hover:bg-emerald-100 px-3.5 py-2.5 text-xs font-bold text-[#13391b] transition">
                                    <span class="material-symbols-outlined text-sm text-[#ea580c]">qr_code_2</span>
                                    <span>E-Tiket</span>
                                </a>
                                @if ($statusVal === 'selesai' && !$booking->ulasan)
                                    <a href="{{ route('wisatawan.booking.show', $booking) }}#ulasan"
                                       class="inline-flex items-center gap-1 rounded-full bg-orange-50 hover:bg-orange-100 px-3.5 py-2.5 text-xs font-bold text-[#ea580c] transition">
                                        <span class="material-symbols-outlined text-sm">rate_review</span>
                                        <span>Beri Ulasan</span>
                                    </a>
                                @endif
                            @endif

                            <a href="{{ route('wisatawan.booking.show', $booking) }}"
                               class="inline-flex items-center gap-1.5 rounded-full {{ $statusVal === 'menunggu_pembayaran' ? 'bg-[#faf9f5] hover:bg-stone-100 text-stone-700' : 'bg-[#13391b] hover:bg-[#0e2c14] text-white' }} px-4 py-2.5 text-xs font-bold transition">
                                <span class="material-symbols-outlined text-sm">visibility</span>
                                <span>Lihat detail</span>
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <x-pagination :paginator="$bookings" />
    @endif
@endsection
