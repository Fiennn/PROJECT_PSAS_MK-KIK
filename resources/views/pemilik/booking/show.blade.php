@extends('layouts.dashboard')

@section('title', 'Detail Pesanan #'.$booking->id_booking)
@section('page_title', 'Detail Reservasi #'.$booking->id_booking)
@section('page_description', 'Tinjau rincian tamu, jadwal menginap, catatan permintaan khusus, dan kelola check-in serta status reservasi.')

@section('page_actions')
    <a
        href="{{ route('pemilik.booking.index') }}"
        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-white hover:bg-stone-100 text-stone-700 text-xs font-bold shadow-soft transition-all"
    >
        <span class="material-symbols-outlined text-sm">arrow_back</span>
        <span>Kembali ke Daftar Booking</span>
    </a>
@endsection

@section('dashboard')
    @php
        $homestay = $booking->kamar->homestay;
        $hasVerifiedPayment = $booking->pembayaran->contains(fn ($payment) => $payment->status_verifikasi->value === 'terverifikasi');
        $cleanPhone = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $booking->wisatawan->no_hp ?? ''));
        $waMessage = urlencode("Halo {$booking->wisatawan->nama_wisatawan}, kami dari pengelola {$homestay->nama_homestay} desa wisata ingin menyapa terkait pesanan Anda (#{$booking->id_booking}).");
    @endphp

    <div class="grid gap-6 lg:grid-cols-[1.35fr_0.65fr] lg:items-start">
        <div class="space-y-6">
            <!-- Kartu Rincian Tamu & Reservasi -->
            <div class="rounded-3xl bg-white p-6 sm:p-8 shadow-soft">
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 pb-5">
                    <div>
                        <span class="inline-block px-3 py-1 rounded-full bg-emerald-50 text-[#13391b] text-[11px] font-bold uppercase tracking-wider mb-2">
                            Homestay Mitra Pokdarwis
                        </span>
                        <h2 class="text-2xl font-extrabold text-stone-900 tracking-tight">{{ $homestay->nama_homestay }}</h2>
                        <p class="mt-1 text-sm font-semibold text-stone-500">{{ $booking->kamar->nama_kamar }} &bull; {{ $homestay->alamat }}</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 self-start">
                        <x-badge :status="$booking->status->value" />
                        @if ($booking->checked_in_at)
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-emerald-100 text-[#13391b] text-xs font-bold">
                                <span class="material-symbols-outlined text-sm">how_to_reg</span>
                                <span>Check-In {{ $booking->checked_in_at->format('d/m H:i') }}</span>
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Informasi Wisatawan -->
                <div class="mt-2">
                    <p class="text-xs font-extrabold uppercase tracking-wider text-stone-400 mb-3">Data Wisatawan</p>
                    <div class="rounded-2xl bg-[#faf9f5] p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#13391b] text-white font-extrabold text-base">
                                {{ strtoupper(substr($booking->wisatawan->nama_wisatawan ?? 'W', 0, 2)) }}
                            </div>
                            <div>
                                <h3 class="text-sm font-extrabold text-stone-900">{{ $booking->wisatawan->nama_wisatawan }}</h3>
                                <p class="text-xs text-stone-500">Asal: {{ $booking->wisatawan->asal_kota ?: 'Wisatawan Nusantara' }}</p>
                                <p class="text-xs text-stone-600 mt-0.5">{{ $booking->wisatawan->no_hp }}</p>
                            </div>
                        </div>

                        @if ($cleanPhone)
                            <a
                                href="https://wa.me/{{ $cleanPhone }}?text={{ $waMessage }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-full bg-[#25D366] hover:bg-emerald-600 text-white text-xs font-bold shadow-xs transition-all cursor-pointer"
                            >
                                <span class="material-symbols-outlined text-base">chat</span>
                                <span>Hubungi via WhatsApp</span>
                            </a>
                        @endif
                    </div>
                </div>

                @if ($booking->catatan_tamu)
                    <div class="mt-4 rounded-2xl bg-orange-50/70 p-4 text-xs">
                        <p class="font-extrabold uppercase tracking-wider text-[#ea580c] text-[10px]">Catatan Khusus dari Tamu</p>
                        <p class="mt-1 text-stone-800 leading-relaxed">{{ $booking->catatan_tamu }}</p>
                    </div>
                @endif

                @if ($booking->catatan_penolakan)
                    <div class="mt-4 rounded-2xl bg-red-50 p-4 text-xs">
                        <p class="font-extrabold uppercase tracking-wider text-red-700 text-[10px]">Catatan Penolakan / Kedaluwarsa</p>
                        <p class="mt-1 text-red-900 leading-relaxed">{{ $booking->catatan_penolakan }}</p>
                    </div>
                @endif

                <!-- Jadwal Menginap & Tamu -->
                <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-4">
                    <div class="rounded-2xl bg-[#faf9f5] p-4">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Tanggal Check-In</span>
                        <p class="mt-1 text-sm font-extrabold text-stone-900">{{ tanggal_id($booking->tgl_checkin) }}</p>
                        <p class="text-[11px] text-stone-500">Mulai 14.00 WIB</p>
                    </div>

                    <div class="rounded-2xl bg-[#faf9f5] p-4">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Tanggal Check-Out</span>
                        <p class="mt-1 text-sm font-extrabold text-stone-900">{{ tanggal_id($booking->tgl_checkout) }}</p>
                        <p class="text-[11px] text-stone-500">Sebelum 12.00 WIB</p>
                    </div>

                    <div class="rounded-2xl bg-[#faf9f5] p-4">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Durasi Menginap</span>
                        <p class="mt-1 text-sm font-extrabold text-[#13391b]">{{ $booking->jumlah_malam }} Malam</p>
                        <p class="text-[11px] text-stone-500">Kamar siap dihuni</p>
                    </div>

                    <div class="rounded-2xl bg-[#faf9f5] p-4">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Jumlah Tamu</span>
                        <p class="mt-1 text-sm font-extrabold text-[#ea580c]">{{ $booking->jumlah_tamu }} Orang</p>
                        <p class="text-[11px] text-stone-500">Kapasitas: {{ $booking->kamar->kapasitas }} orang</p>
                    </div>
                </div>

                <!-- Paket Wisata yang Dipesan -->
                @if ($booking->paket->isNotEmpty())
                    <div class="mt-6">
                        <p class="text-xs font-extrabold uppercase tracking-wider text-stone-400 mb-3">Paket Wisata Tambahan</p>
                        <div class="space-y-2">
                            @foreach ($booking->paket as $package)
                                <div class="flex items-center justify-between p-3.5 rounded-2xl bg-orange-50/60 text-xs">
                                    <div class="flex items-center gap-2.5">
                                        <span class="material-symbols-outlined text-[#ea580c]">hiking</span>
                                        <div>
                                            <p class="font-extrabold text-stone-900">{{ $package->nama_paket }}</p>
                                            <p class="text-[11px] text-stone-500">{{ $package->pivot->jumlah_peserta }} peserta &bull; Durasi {{ $package->durasi }}</p>
                                        </div>
                                    </div>
                                    <p class="font-extrabold text-stone-900">{{ rupiah($package->pivot->subtotal) }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Status Pembayaran Pokdarwis -->
            <div class="rounded-3xl bg-white p-6 sm:p-8 shadow-soft">
                <div class="flex items-center gap-3 mb-5">
                    <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-emerald-50 text-[#13391b]">
                        <span class="material-symbols-outlined text-lg">payments</span>
                    </span>
                    <div>
                        <h3 class="text-base font-extrabold text-stone-900">Verifikasi Pembayaran Tamu</h3>
                        <p class="text-xs text-stone-500">Setelah bukti pembayaran disahkan Admin Pokdarwis, pesanan otomatis aktif untuk check-in tamu.</p>
                    </div>
                </div>

                @if ($booking->pembayaran->isEmpty())
                    <div class="rounded-2xl bg-orange-50 p-4 text-xs text-orange-950 flex items-start gap-3">
                        <span class="material-symbols-outlined text-[#ea580c] text-lg shrink-0 mt-0.5">pending</span>
                        <div>
                            <p class="font-bold">Menunggu Pembayaran dari Tamu</p>
                            <p class="mt-0.5 text-stone-600 leading-relaxed">
                                Wisatawan belum mengunggah bukti pembayaran.
                                @if ($booking->batas_bayar_at)
                                    Batas waktu transfer hingga {{ $booking->batas_bayar_at->format('d M Y, H:i') }} WIB.
                                @endif
                            </p>
                        </div>
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach ($booking->pembayaran as $payment)
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between p-4 rounded-2xl bg-[#faf9f5] gap-3">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <p class="text-base font-extrabold text-stone-900">{{ rupiah($payment->jumlah) }}</p>
                                        <x-badge :status="$payment->status_verifikasi->value" />
                                    </div>
                                    <p class="mt-1 text-xs text-stone-500">
                                        Metode: <span class="font-semibold text-stone-800">{{ $payment->metode }}</span> &bull; Ditransfer: {{ $payment->tgl_bayar->format('d/m/Y H:i') }} WIB
                                    </p>
                                </div>

                                @if ($payment->status_verifikasi->value === 'terverifikasi')
                                    <div class="flex items-center gap-1.5 text-xs font-bold text-[#13391b] bg-emerald-100 px-3.5 py-1.5 rounded-full">
                                        <span class="material-symbols-outlined text-base text-emerald-700">verified</span>
                                        <span>Terverifikasi Pokdarwis</span>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Ulasan Wisatawan (Jika Ada) -->
            @if ($booking->ulasan)
                <div class="rounded-3xl bg-white p-6 sm:p-8 shadow-soft">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-base font-extrabold text-stone-900">Ulasan &amp; Kesan Menginap Tamu</h3>
                        <x-rating-stars :rating="$booking->ulasan->rating" show-value />
                    </div>
                    <p class="text-xs sm:text-sm text-stone-700 italic leading-relaxed">
                        “{{ $booking->ulasan->komentar }}”
                    </p>
                    <p class="mt-2 text-[11px] text-stone-400">
                        Ditulis pada {{ tanggal_id($booking->ulasan->tgl_ulasan) }}
                    </p>
                </div>
            @endif
        </div>

        <!-- ASIDE: Total Folio & Tindakan Pemilik -->
        <div class="space-y-6 lg:sticky lg:top-28">
            <div class="rounded-3xl bg-[#13391b] p-6 text-white shadow-lift">
                <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-300">Total Tagihan Reservasi</span>
                <p class="mt-2 text-3xl font-extrabold text-white tracking-tight">{{ rupiah($booking->total_harga) }}</p>

                <div class="mt-4 pt-4 space-y-2 text-xs text-emerald-100/90">
                    <div class="flex justify-between">
                        <span>Sewa Kamar ({{ $booking->jumlah_malam }} malam)</span>
                        <span class="font-bold text-white">{{ rupiah($booking->kamar->harga_per_malam * $booking->jumlah_malam) }}</span>
                    </div>
                    @if ($booking->paket->isNotEmpty())
                        <div class="flex justify-between text-orange-200">
                            <span>Total Paket Wisata</span>
                            <span class="font-bold text-orange-300">{{ rupiah($booking->paket->sum('pivot.subtotal')) }}</span>
                        </div>
                    @endif
                </div>
                <p class="mt-4 text-[11px] text-emerald-100/75 leading-relaxed">
                    E-Tiket #{{ kode_tiket($booking->id_booking) }} otomatis terbit saat pembayaran terverifikasi.
                </p>
            </div>

            <!-- Kartu Tindakan Pengelola -->
            <div class="rounded-3xl bg-white p-6 shadow-soft">
                <h3 class="text-sm font-extrabold text-stone-900 mb-3">Tindakan Pengelola</h3>

                @if ($booking->status->value === 'menunggu_verifikasi' && ! $hasVerifiedPayment)
                    <div class="mb-4 rounded-2xl bg-orange-50 p-3.5 text-xs text-orange-950 flex items-start gap-2">
                        <span class="material-symbols-outlined text-[#ea580c] text-base shrink-0 mt-0.5">info</span>
                        <span>Pembayaran tamu sedang dicek Admin Pokdarwis. Pesanan akan otomatis berstatus Dikonfirmasi setelah bukti disahkan.</span>
                    </div>
                @endif

                <div class="space-y-3">
                    @if ($booking->status->value === 'dikonfirmasi' && $booking->checked_in_at === null)
                        <form method="POST" action="{{ route('pemilik.booking.check-in', $booking) }}">
                            @csrf
                            @method('PATCH')
                            <button
                                type="submit"
                                class="w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-full bg-[#ea580c] hover:bg-[#c2410c] text-white text-xs font-bold shadow-sm transition-all cursor-pointer"
                            >
                                <span class="material-symbols-outlined text-base">how_to_reg</span>
                                <span>Tandai Tamu Check-In</span>
                            </button>
                        </form>
                    @elseif ($booking->checked_in_at !== null)
                        <div class="rounded-2xl bg-emerald-50 p-3.5 text-xs text-[#13391b] font-bold flex items-center gap-2">
                            <span class="material-symbols-outlined text-base">verified</span>
                            <span>Tamu sudah check-in ({{ $booking->checked_in_at->format('d M, H:i') }})</span>
                        </div>
                    @endif

                    @can('confirm', $booking)
                        <form
                            method="POST"
                            action="{{ route('pemilik.booking.confirm', $booking) }}"
                            onsubmit="return confirm('Konfirmasi penerimaan pesanan tamu ini?');"
                        >
                            @csrf
                            @method('PATCH')
                            <button
                                type="submit"
                                class="w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-full bg-[#13391b] hover:bg-[#0e2c14] text-white text-xs font-bold shadow-xs transition-all cursor-pointer"
                            >
                                <span class="material-symbols-outlined text-base">check_circle</span>
                                <span>Konfirmasi Sambut Tamu</span>
                            </button>
                        </form>
                    @endcan

                    @can('complete', $booking)
                        <form
                            method="POST"
                            action="{{ route('pemilik.booking.complete', $booking) }}"
                            onsubmit="return confirm('Tandai pesanan ini telah selesai? Tamu akan dapat memberikan ulasan.');"
                        >
                            @csrf
                            @method('PATCH')
                            <button
                                type="submit"
                                class="w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-xs transition-all cursor-pointer"
                            >
                                <span class="material-symbols-outlined text-base">done_all</span>
                                <span>Tandai Selesai (Check-Out)</span>
                            </button>
                        </form>
                    @endcan

                    @can('reject', $booking)
                        <form
                            method="POST"
                            action="{{ route('pemilik.booking.reject', $booking) }}"
                            onsubmit="return confirm('Tolak pesanan ini? Kamar akan kembali dibuka untuk tamu lain.');"
                            class="space-y-2.5 pt-2"
                        >
                            @csrf
                            @method('PATCH')
                            <div>
                                <label for="catatan_penolakan_pemilik" class="block text-[11px] font-bold text-stone-600 mb-1">Alasan Penolakan (Opsional)</label>
                                <textarea
                                    id="catatan_penolakan_pemilik"
                                    name="catatan_penolakan"
                                    rows="2"
                                    placeholder="Misal: Kamar sedang perbaikan mendadak..."
                                    class="field text-xs py-2"
                                ></textarea>
                            </div>
                            <button
                                type="submit"
                                class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-full bg-red-50 text-red-700 hover:bg-red-100 text-xs font-bold transition-all cursor-pointer"
                            >
                                <span class="material-symbols-outlined text-sm">cancel</span>
                                <span>Tolak Pesanan</span>
                            </button>
                        </form>
                    @endcan

                    @if (! auth()->user()->can('confirm', $booking) && ! auth()->user()->can('complete', $booking) && ! auth()->user()->can('reject', $booking) && $booking->status->value !== 'dikonfirmasi')
                        <div class="rounded-2xl bg-[#faf9f5] p-3.5 text-center text-xs text-stone-500">
                            Tidak ada tindakan manual yang diperlukan untuk status saat ini ({{ status_label($booking->status->value) }}).
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
