@extends('layouts.dashboard')

@section('title', 'Tinjau Pembayaran #'.$pembayaran->id_pembayaran)
@section('page_title', 'Validasi Pembayaran #'.$pembayaran->id_pembayaran)
@section('page_description', 'Cocokkan bukti transfer wisatawan dengan total tagihan reservasi sebelum mengaktifkan E-Tiket.')

@section('page_actions')
    <a
        href="{{ route('admin.pembayaran.index') }}"
        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-white hover:bg-stone-100 text-stone-700 text-xs font-bold shadow-soft transition-all"
    >
        <span class="material-symbols-outlined text-sm">arrow_back</span>
        <span>Kembali ke Daftar Pembayaran</span>
    </a>
@endsection

@section('dashboard')
    @php
        $booking = $pembayaran->booking;
        $homestay = $booking->kamar->homestay;
        $isPending = $pembayaran->status_verifikasi->value === 'menunggu';
        $diff = (float) $pembayaran->jumlah - (float) $booking->total_harga;
    @endphp

    <div class="grid gap-6 lg:grid-cols-[1.35fr_0.65fr] lg:items-start">
        <div class="space-y-6">
            <!-- Kartu Audit Bukti Transfer -->
            <div class="rounded-3xl bg-white p-6 sm:p-8 shadow-soft">
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 pb-5">
                    <div>
                        <span class="inline-block px-3 py-1 rounded-full bg-emerald-50 text-[#13391b] text-[11px] font-bold uppercase tracking-wider mb-2">
                            Audit Keuangan Pokdarwis
                        </span>
                        <h2 class="text-2xl font-extrabold text-stone-900 tracking-tight">{{ $booking->wisatawan->nama_wisatawan }}</h2>
                        <p class="mt-1 text-xs text-stone-500">
                            Unit: <strong class="text-stone-800">{{ $homestay->nama_homestay }}</strong> &bull; {{ $booking->kamar->nama_kamar }}
                        </p>
                    </div>
                    <div class="self-start">
                        <x-badge :status="$pembayaran->status_verifikasi->value" />
                    </div>
                </div>

                <!-- Perbandingan Nominal -->
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                    <div class="rounded-2xl bg-[#faf9f5] p-4">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Nominal Transfer</span>
                        <p class="mt-1 text-base sm:text-lg font-extrabold text-[#13391b]">{{ rupiah($pembayaran->jumlah) }}</p>
                        <p class="text-[11px] text-stone-500">Sesuai tagihan</p>
                    </div>

                    <div class="rounded-2xl bg-[#faf9f5] p-4">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Total Tagihan</span>
                        <p class="mt-1 text-base sm:text-lg font-extrabold text-stone-900">{{ rupiah($booking->total_harga) }}</p>
                        <p class="text-[11px] text-stone-500">Kamar + Paket</p>
                    </div>

                    <div class="rounded-2xl bg-[#faf9f5] p-4">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Metode Bayar</span>
                        <p class="mt-1 text-sm font-extrabold text-stone-900">{{ $pembayaran->metode }}</p>
                        <p class="text-[11px] text-stone-500">Transfer Bank / QRIS</p>
                    </div>

                    <div class="rounded-2xl bg-[#faf9f5] p-4">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Waktu Transfer</span>
                        <p class="mt-1 text-xs font-extrabold text-stone-900">{{ $pembayaran->tgl_bayar->format('d/m/Y') }}</p>
                        <p class="text-[11px] text-stone-500">{{ $pembayaran->tgl_bayar->format('H:i') }} WIB</p>
                    </div>
                </div>

                <!-- Rekening Tujuan yang Ditampilkan ke Tamu -->
                <div class="mt-4 rounded-2xl bg-emerald-50/70 p-4 text-xs">
                    <p class="font-extrabold uppercase tracking-wider text-[#13391b] text-[10px]">Tujuan Rekening Homestay</p>
                    @if ($homestay->hasCustomPayoutAccount())
                        <p class="mt-1 text-stone-800 font-semibold">
                            {{ $homestay->nama_bank ? $homestay->nama_bank.' · ' : '' }}{{ $homestay->nomor_rekening ?: $homestay->nomor_ewallet }}
                            {{ $homestay->atas_nama_rekening ? ' (a.n. '.$homestay->atas_nama_rekening.')' : '' }}
                        </p>
                    @else
                        <p class="mt-1 text-stone-800 font-semibold">Rekening Resmi Pokdarwis Desa Wisata (BRI 0077-01-002481-53-9 / QRIS 0812-2650-9910)</p>
                    @endif
                </div>

                @if ($diff != 0)
                    <div class="mt-4 rounded-2xl bg-orange-50 p-4 text-xs text-orange-950 flex items-start gap-3">
                        <span class="material-symbols-outlined text-[#ea580c] text-lg shrink-0 mt-0.5">warning</span>
                        <div>
                            <p class="font-bold">Perhatian: Nominal Berbeda dengan Total Tagihan</p>
                            <p class="mt-0.5 leading-relaxed">
                                Nominal tercatat <strong>{{ rupiah($pembayaran->jumlah) }}</strong>, sedangkan tagihan pesanan <strong>{{ rupiah($booking->total_harga) }}</strong> (selisih: {{ rupiah(abs($diff)) }}).
                            </p>
                        </div>
                    </div>
                @endif

                <!-- Akses Berkas Bukti Transfer -->
                <div class="mt-6 pt-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 rounded-2xl bg-[#faf9f5] p-4">
                    <div>
                        <p class="text-xs font-extrabold text-stone-900">Berkas Bukti Transfer Wisatawan</p>
                        <p class="text-[11px] text-stone-500">Berkas tersimpan aman di penyimpanan privat server.</p>
                    </div>
                    <a
                        href="{{ route('pembayaran.bukti', $pembayaran) }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-[#13391b] hover:bg-[#0e2c14] text-white text-xs font-bold shadow-xs transition-all cursor-pointer"
                    >
                        <span class="material-symbols-outlined text-base">visibility</span>
                        <span>Buka Berkas Bukti Transfer</span>
                    </a>
                </div>
            </div>

            <!-- Detail Reservasi Terkait -->
            <div class="rounded-3xl bg-white p-6 sm:p-8 shadow-soft">
                <h3 class="text-base font-extrabold text-stone-900 mb-4">Rincian Reservasi Terkait (#{{ $booking->id_booking }})</h3>

                <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 text-xs">
                    <div class="rounded-2xl bg-[#faf9f5] p-3.5">
                        <span class="text-stone-400 font-bold uppercase tracking-wider text-[10px]">Tanggal Check-in</span>
                        <p class="mt-1 font-bold text-stone-900">{{ tanggal_id($booking->tgl_checkin) }}</p>
                    </div>
                    <div class="rounded-2xl bg-[#faf9f5] p-3.5">
                        <span class="text-stone-400 font-bold uppercase tracking-wider text-[10px]">Tanggal Check-out</span>
                        <p class="mt-1 font-bold text-stone-900">{{ tanggal_id($booking->tgl_checkout) }}</p>
                    </div>
                    <div class="rounded-2xl bg-[#faf9f5] p-3.5">
                        <span class="text-stone-400 font-bold uppercase tracking-wider text-[10px]">Durasi &amp; Tamu</span>
                        <p class="mt-1 font-bold text-stone-900">{{ $booking->jumlah_malam }} Malam &bull; {{ $booking->jumlah_tamu }} Tamu</p>
                    </div>
                    <div class="rounded-2xl bg-[#faf9f5] p-3.5">
                        <span class="text-stone-400 font-bold uppercase tracking-wider text-[10px]">Status Pesanan</span>
                        <div class="mt-1"><x-badge :status="$booking->status->value" /></div>
                    </div>
                </div>

                @if ($booking->catatan_tamu)
                    <div class="mt-4 rounded-2xl bg-orange-50/60 p-3.5 text-xs">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-[#ea580c]">Catatan Tamu</p>
                        <p class="mt-1 text-stone-800">{{ $booking->catatan_tamu }}</p>
                    </div>
                @endif

                @if ($booking->paket->isNotEmpty())
                    <div class="mt-5">
                        <p class="text-xs font-extrabold uppercase tracking-wider text-stone-400 mb-2.5">Paket Wisata Tambahan</p>
                        <ul class="space-y-2 text-xs text-stone-700">
                            @foreach ($booking->paket as $pkg)
                                <li class="flex justify-between items-center rounded-2xl bg-[#faf9f5] px-4 py-2.5">
                                    <span>{{ $pkg->nama_paket }} ({{ $pkg->pivot->jumlah_peserta }} peserta)</span>
                                    <span class="font-extrabold text-[#13391b]">{{ rupiah($pkg->pivot->subtotal) }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </div>

        <!-- ASIDE: Keputusan Verifikasi & Profil Pemilik -->
        <div class="space-y-6 lg:sticky lg:top-28">
            <!-- Keputusan Pokdarwis -->
            <div class="rounded-3xl bg-white p-6 shadow-soft">
                <h3 class="text-sm font-extrabold text-stone-900 mb-2">Keputusan Validasi Pokdarwis</h3>

                @if ($isPending)
                    <p class="text-xs text-stone-500 leading-relaxed mb-4">
                        Periksa kecocokan rekening dan nominal pada bukti transfer. Jika sah, pesanan <strong>otomatis Dikonfirmasi</strong> dan E-Tiket wisatawan langsung aktif.
                    </p>

                    <div class="space-y-4">
                        @can('verify', $pembayaran)
                            <x-confirm-button
                                :action="route('admin.pembayaran.verify', $pembayaran)"
                                method="PATCH"
                                label="Sahkan & Verifikasi Pembayaran"
                                title="Verifikasi pembayaran ini?"
                                message="Pembayaran akan dinyatakan sah, reservasi otomatis berstatus Dikonfirmasi, dan E-Tiket wisatawan langsung diterbitkan."
                                confirm-label="Ya, sahkan & aktifkan E-Tiket"
                                variant="primary"
                                class="w-full"
                            />
                        @endcan

                        @can('reject', $pembayaran)
                            <form
                                method="POST"
                                action="{{ route('admin.pembayaran.reject', $pembayaran) }}"
                                onsubmit="return confirm('Tolak bukti transfer ini dan kembalikan pesanan agar wisatawan bisa unggah ulang?');"
                                class="rounded-2xl bg-[#faf9f5] p-4 space-y-3"
                            >
                                @csrf
                                @method('PATCH')
                                <div>
                                    <label for="catatan_penolakan_admin" class="block text-[11px] font-bold text-stone-700 mb-1">Alasan Penolakan (Ditampilkan ke Tamu)</label>
                                    <textarea
                                        id="catatan_penolakan_admin"
                                        name="catatan_penolakan"
                                        rows="2"
                                        placeholder="Misal: Foto buram, nominal kurang Rp 50.000, atau bukan bukti transfer resmi..."
                                        class="field text-xs py-2 bg-white"
                                    ></textarea>
                                </div>
                                <button
                                    type="submit"
                                    class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-full bg-red-50 text-red-700 hover:bg-red-100 text-xs font-bold transition-all cursor-pointer"
                                >
                                    <span class="material-symbols-outlined text-sm">cancel</span>
                                    <span>Tolak Bukti Transfer</span>
                                </button>
                            </form>
                        @endcan
                    </div>
                @else
                    <div class="rounded-2xl {{ $pembayaran->status_verifikasi->value === 'terverifikasi' ? 'bg-emerald-50 text-emerald-950' : 'bg-red-50 text-red-900' }} p-4 text-xs">
                        <div class="flex items-center gap-2 font-bold mb-1">
                            <span class="material-symbols-outlined text-base">
                                {{ $pembayaran->status_verifikasi->value === 'terverifikasi' ? 'check_circle' : 'cancel' }}
                            </span>
                            <span>{{ $pembayaran->status_verifikasi->value === 'terverifikasi' ? 'Pembayaran Telah Sah Diverifikasi' : 'Bukti Pembayaran Telah Ditolak' }}</span>
                        </div>
                        <p class="text-[11px] leading-relaxed">
                            {{ $pembayaran->status_verifikasi->value === 'terverifikasi'
                                ? 'Dana sah tercatat dalam sistem dan E-Tiket wisatawan telah aktif untuk proses check-in.'
                                : ($pembayaran->catatan_penolakan ?: 'Wisatawan telah diminta untuk mengunggah ulang bukti transfer yang valid.') }}
                        </p>
                    </div>
                @endif
            </div>

            <!-- Profil Pemilik Homestay -->
            <div class="rounded-3xl bg-[#13391b] text-white p-6 shadow-lift">
                <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-300">Tuan Rumah Pengelola</span>
                <p class="mt-2 text-base font-extrabold text-white">{{ $homestay->pemilik->nama_pemilik }}</p>
                <p class="text-xs text-emerald-100/80 mt-1">{{ $homestay->pemilik->no_hp }}</p>
                <p class="text-xs text-emerald-100/75 mt-1">{{ $homestay->pemilik->alamat }}</p>
            </div>
        </div>
    </div>
@endsection
