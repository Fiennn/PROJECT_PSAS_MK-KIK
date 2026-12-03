@extends('layouts.dashboard')

@section('title', 'Pemesanan Saya')
@section('page_title', 'Pemesanan Saya')
@section('page_description', 'Pantau status pembayaran, konfirmasi pemilik, dan riwayat menginap Anda di desa wisata.')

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
    @php
        $statusTabs = [
            '' => 'Semua',
            'menunggu_pembayaran' => 'Menunggu Pembayaran',
            'menunggu_verifikasi' => 'Menunggu Verifikasi',
            'dikonfirmasi' => 'Dikonfirmasi',
            'selesai' => 'Selesai',
            'ditolak' => 'Ditolak',
            'dibatalkan' => 'Dibatalkan',
        ];
    @endphp

    <!-- Filter Tabs Status -->
    <div class="no-scrollbar -mx-4 overflow-x-auto px-4 pb-2 sm:mx-0 sm:px-0">
        <div class="flex min-w-max items-center gap-2">
            @foreach ($statusTabs as $value => $label)
                <a
                    href="{{ $value === '' ? route('wisatawan.booking.index') : route('wisatawan.booking.index', ['status' => $value]) }}"
                    class="rounded-full px-4 py-2 text-xs font-bold transition-all {{ (string) $status === (string) $value ? 'bg-[#13391b] text-white shadow-xs' : 'border border-stone-200/90 bg-white text-stone-700 hover:bg-stone-50 hover:text-[#13391b]' }}"
                >
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>

    @if ($bookings->isEmpty())
        <div class="mt-6 rounded-3xl border border-stone-200/90 bg-white p-8 sm:p-12 text-center shadow-xs">
            <div class="w-16 h-16 rounded-3xl bg-emerald-50 text-[#13391b] flex items-center justify-center mx-auto mb-4 shadow-inner">
                <span class="material-symbols-outlined text-3xl text-emerald-700">receipt_long</span>
            </div>
            <h3 class="font-display text-xl sm:text-2xl font-bold text-stone-900">Belum Ada Pemesanan</h3>
            <p class="mt-2 text-xs sm:text-sm text-stone-500 max-w-md mx-auto leading-relaxed">
                @if ($status)
                    Tidak ada pemesanan dengan status "{{ $statusTabs[$status] ?? $status }}".
                @else
                    Pemesanan yang Anda buat akan muncul di sini beserta status dan detail pembayarannya.
                @endif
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
        <div class="mt-6 space-y-4">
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

                            @if ($booking->paket->isNotEmpty())
                                <div class="mt-2 flex items-center gap-1.5 text-xs text-orange-800 font-medium">
                                    <span class="material-symbols-outlined text-sm text-[#ea580c]">hiking</span>
                                    <span>Paket: {{ $booking->paket->map(fn ($package) => $package->nama_paket.' ('.$package->pivot->jumlah_peserta.' orang)')->join(', ') }}</span>
                                </div>
                            @endif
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

        <div class="mt-6">
            <x-pagination :paginator="$bookings" />
        </div>
    @endif
@endsection
