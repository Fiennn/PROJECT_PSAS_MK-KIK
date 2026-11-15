@extends('layouts.dashboard')

@section('title', 'Ringkasan Perjalanan')
@section('page_title', 'Ringkasan Perjalanan Anda')
@section('page_description', 'Pantau pesanan aktif, total pengeluaran liburan desa, dan akses cepat menuju E-Tiket Anda.')
@section('hero_image', 'https://images.unsplash.com/photo-1587061949409-02df41d5e562?auto=format&fit=crop&w=1800&q=80')

@section('page_actions')
    @if (Route::has('homestay.index'))
        <a href="{{ route('homestay.index') }}" class="inline-flex items-center gap-2 rounded-full bg-[#ea580c] hover:bg-[#c2410c] px-5 py-3 text-xs font-bold text-white shadow-sm transition-all duration-200 hover:-translate-y-0.5">
            <span class="material-symbols-outlined text-base">travel_explore</span>
            <span>Jelajahi Homestay</span>
        </a>
    @endif
@endsection

@section('dashboard')
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Total Pemesanan" :value="$stats['total']" hint="Semua" />
        <x-stat-card label="Akan Menginap" :value="$stats['upcoming']" hint="Dikonfirmasi" tone="sky" />
        <x-stat-card label="Selesai" :value="$stats['selesai']" hint="Perjalanan" tone="clay" />
        <x-stat-card label="Total Pengeluaran" :value="rupiah($stats['pengeluaran'])" hint="Aktif & selesai" tone="sand" />
    </div>

    <div class="rounded-3xl bg-white shadow-soft overflow-hidden">
        <div class="flex flex-col gap-2 p-6 sm:flex-row sm:items-center sm:justify-between bg-[#faf9f5]/70">
            <div>
                <h2 class="text-xl font-extrabold text-stone-900">Pemesanan Terbaru</h2>
                <p class="mt-0.5 text-xs text-stone-500">Lima pemesanan terakhir yang Anda buat.</p>
            </div>
            @if (Route::has('wisatawan.booking.index'))
                <a href="{{ route('wisatawan.booking.index') }}" class="inline-flex items-center gap-1.5 rounded-full bg-[#13391b] hover:bg-[#0e2c14] px-4 py-2 text-xs font-bold text-white transition">
                    <span>Semua Pemesanan</span>
                    <span class="material-symbols-outlined text-sm">arrow_forward</span>
                </a>
            @endif
        </div>

        @if ($bookings->isEmpty())
            <div class="p-10 text-center space-y-3">
                <span class="material-symbols-outlined text-4xl text-stone-300">luggage</span>
                <p class="text-base font-extrabold text-stone-800">Belum Ada Pemesanan</p>
                <p class="text-xs text-stone-500">Mulai jelajahi homestay desa wisata dan pesan kamar pertama Anda.</p>
                @if (Route::has('homestay.index'))
                    <a href="{{ route('homestay.index') }}" class="mt-2 inline-flex items-center gap-1.5 rounded-full bg-[#13391b] px-5 py-2.5 text-xs font-bold text-white">
                        <span class="material-symbols-outlined text-sm text-orange-300">travel_explore</span>
                        <span>Jelajahi Homestay</span>
                    </a>
                @endif
            </div>
        @else
            <div class="divide-y divide-stone-100">
                @foreach ($bookings as $booking)
                    <div class="flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between hover:bg-[#faf9f5]/60 transition">
                        <div class="flex items-center gap-4 min-w-0">
                            <img
                                src="{{ $booking->kamar->homestay->coverPhotoUrl() }}"
                                alt="{{ $booking->kamar->homestay->nama_homestay }}"
                                class="h-16 w-20 rounded-2xl object-cover shrink-0 bg-stone-100"
                            >
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-[11px] font-mono font-bold text-stone-400">#{{ kode_tiket($booking->id_booking) }}</span>
                                    <p class="font-extrabold text-stone-900 truncate">{{ $booking->kamar->homestay->nama_homestay }}</p>
                                    <x-badge :status="$booking->status->value" />
                                </div>
                                <p class="mt-1 text-xs font-semibold text-stone-600">
                                    {{ $booking->kamar->nama_kamar }} · {{ tanggal_id($booking->tgl_checkin) }} – {{ tanggal_id($booking->tgl_checkout) }}
                                </p>
                                <p class="mt-0.5 text-[11px] text-stone-400">{{ $booking->jumlah_malam }} malam · {{ $booking->jumlah_tamu }} tamu</p>
                            </div>
                        </div>

                        <div class="flex items-center justify-between gap-4 sm:flex-col sm:items-end shrink-0">
                            <p class="text-lg font-extrabold text-[#13391b]">{{ rupiah($booking->total_harga) }}</p>
                            @if (Route::has('wisatawan.booking.show'))
                                <a href="{{ route('wisatawan.booking.show', $booking) }}" class="inline-flex items-center gap-1 rounded-full bg-[#13391b] hover:bg-[#0e2c14] px-4 py-2 text-xs font-bold text-white transition">
                                    <span class="material-symbols-outlined text-sm">visibility</span>
                                    <span>Lihat detail</span>
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
