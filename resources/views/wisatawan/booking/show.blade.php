@extends('layouts.dashboard')

@section('title', 'Detail Pemesanan')
@section('page_title', 'Detail Pemesanan #' . $booking->id_booking)

@section('page_actions')
    <div class="flex items-center gap-2">
        @if (in_array($booking->status->value, ['dikonfirmasi', 'selesai']))
            <a href="{{ route('wisatawan.booking.ticket', $booking) }}"
               class="inline-flex items-center gap-1.5 rounded-full bg-[#13391b] hover:bg-[#0e2c14] px-4 py-2 text-xs font-bold text-white shadow-sm transition">
                <span class="material-symbols-outlined text-sm text-orange-300">qr_code</span>
                E-Tiket Resmi
            </a>
        @endif
        <x-button :href="route('wisatawan.booking.index')" variant="secondary">Kembali ke daftar</x-button>
    </div>
@endsection

@section('dashboard')
    @php
        $homestay = $booking->kamar->homestay;
        $latestPayment = $booking->pembayaran->first();
        $hasPendingPayment = $booking->pembayaran->contains(fn ($payment) => $payment->status_verifikasi->value === 'menunggu');
        $hasVerifiedPayment = $booking->pembayaranTerverifikasi();

        $rawPhone = preg_replace('/[^0-9]/', '', (string) ($homestay->pemilik->no_hp ?? ''));
        if (str_starts_with($rawPhone, '08')) {
            $rawPhone = '628'.substr($rawPhone, 2);
        }
        $waHostUrl = $rawPhone
            ? 'https://wa.me/'.$rawPhone.'?text='.urlencode("Halo {$homestay->pemilik->nama_pemilik}, saya tamu untuk pemesanan #".kode_tiket($booking->id_booking)." di {$homestay->nama_homestay}.")
            : null;

        // Progres 5 langkah proses pemesanan
        $statusVal = $booking->status->value;
        $isCancelledOrRejected = in_array($statusVal, ['dibatalkan', 'ditolak'], true);
        $currentStep = match (true) {
            $statusVal === 'selesai' || $booking->checked_in_at !== null => 5,
            $statusVal === 'dikonfirmasi' => 4,
            $statusVal === 'menunggu_verifikasi' => 3,
            $statusVal === 'menunggu_pembayaran' => 2,
            default => 1,
        };
        $steps = [
            1 => ['label' => 'Reservasi Dibuat', 'icon' => 'event_available'],
            2 => ['label' => 'Bayar & Unggah', 'icon' => 'payments'],
            3 => ['label' => 'Verifikasi Admin', 'icon' => 'fact_check'],
            4 => ['label' => 'Dikonfirmasi & E-Tiket', 'icon' => 'qr_code_2'],
            5 => ['label' => 'Check-In / Selesai', 'icon' => 'task_alt'],
        ];
    @endphp

    <div class="space-y-6">
        @if ($booking->catatan_penolakan && in_array($statusVal, ['menunggu_pembayaran', 'ditolak', 'dibatalkan'], true))
            <x-alert type="warning">
                <strong>Catatan Sistem / Pengelola:</strong> {{ $booking->catatan_penolakan }}
            </x-alert>
        @endif

        @if ($booking->checked_in_at)
            <div class="rounded-3xl bg-emerald-50 px-5 py-4 flex items-center gap-3 text-emerald-950 shadow-2xs">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#13391b] text-white">
                    <span class="material-symbols-outlined text-lg">how_to_reg</span>
                </span>
                <div class="text-xs">
                    <p class="font-extrabold">Anda Sudah Tercatat Check-In</p>
                    <p class="text-emerald-800/90 mt-0.5">Waktu kedatangan tercatat pada {{ $booking->checked_in_at->format('d M Y, H:i') }} WIB. Selamat menikmati desa wisata!</p>
                </div>
            </div>
        @endif
        <!-- Step Progress Timeline (Horizontal Swipe Rapi di HP) -->
        @if (! $isCancelledOrRejected)
            <div class="rounded-2xl sm:rounded-3xl bg-white p-4 sm:p-6 shadow-soft">
                <div class="flex items-center justify-between gap-2 mb-3 sm:mb-4">
                    <p class="text-[11px] sm:text-xs font-extrabold uppercase tracking-wider text-stone-500">Progres Pemesanan Anda</p>
                    <x-badge :status="$statusVal" />
                </div>
                <div class="flex items-stretch gap-2.5 overflow-x-auto no-scrollbar pb-1 sm:pb-0 sm:grid sm:grid-cols-5 sm:gap-3">
                    @foreach ($steps as $num => $step)
                        @php
                            $done = $num < $currentStep || ($num === 5 && in_array($statusVal, ['dikonfirmasi', 'selesai'], true));
                            $active = $num === $currentStep && ! ($num === 5 && in_array($statusVal, ['dikonfirmasi', 'selesai'], true));
                        @endphp
                        <div class="min-w-[140px] sm:min-w-0 shrink-0 rounded-2xl p-2.5 sm:p-3 flex items-center gap-2 sm:gap-2.5 {{ $done ? 'bg-emerald-50 text-[#13391b]' : ($active ? 'bg-orange-50 text-[#ea580c]' : 'bg-[#faf9f5] text-stone-400') }}">
                            <span class="flex h-7 w-7 sm:h-8 sm:w-8 shrink-0 items-center justify-center rounded-xl text-xs font-extrabold {{ $done ? 'bg-[#13391b] text-white' : ($active ? 'bg-[#ea580c] text-white' : 'bg-white text-stone-400') }}">
                                <span class="material-symbols-outlined text-sm sm:text-base">{{ $done ? 'check' : $step['icon'] }}</span>
                            </span>
                            <div class="min-w-0">
                                <span class="block text-[9px] sm:text-[10px] font-bold opacity-75">Tahap {{ $num }}</span>
                                <span class="block text-[11px] sm:text-xs font-extrabold truncate">{{ $step['label'] }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="grid gap-6 lg:grid-cols-[1.35fr_0.65fr] lg:items-start">
            <div class="space-y-6">
                <!-- Info Utama Booking -->
                <div class="rounded-3xl bg-white p-6 sm:p-8 shadow-soft">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between pb-5">
                        <div>
                            <p class="text-xs font-extrabold uppercase tracking-wider text-[#ea580c]">Pemesanan #{{ $booking->id_booking }}</p>
                            <h2 class="mt-1 text-2xl font-extrabold text-stone-900">{{ $homestay->nama_homestay }}</h2>
                            <p class="mt-1 text-xs font-medium text-stone-500">{{ $homestay->alamat }}</p>
                        </div>
                        <x-badge :status="$booking->status->value" class="self-start" />
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2">
                        <div class="rounded-2xl bg-[#faf9f5] p-4">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Kamar</p>
                            <p class="mt-1 font-extrabold text-stone-900">{{ $booking->kamar->nama_kamar }}</p>
                            <p class="mt-0.5 text-xs text-stone-500">Maks. {{ $booking->kamar->kapasitas }} tamu</p>
                        </div>
                        <div class="rounded-2xl bg-[#faf9f5] p-4">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Jumlah Tamu</p>
                            <p class="mt-1 font-extrabold text-stone-900">{{ $booking->jumlah_tamu }} orang</p>
                            <p class="mt-0.5 text-xs text-stone-500">Dipesan {{ tanggal_id($booking->tgl_booking) }}</p>
                        </div>
                        <div class="rounded-2xl bg-[#faf9f5] p-4">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Check-in</p>
                            <p class="mt-1 font-extrabold text-stone-900">{{ tanggal_id($booking->tgl_checkin) }}</p>
                            <p class="mt-0.5 text-xs text-stone-500">Mulai pukul 14.00 WIB</p>
                        </div>
                        <div class="rounded-2xl bg-[#faf9f5] p-4">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Check-out</p>
                            <p class="mt-1 font-extrabold text-stone-900">{{ tanggal_id($booking->tgl_checkout) }}</p>
                            <p class="mt-0.5 text-xs text-stone-500">{{ $booking->jumlah_malam }} malam · Maks. 12.00 WIB</p>
                        </div>
                    </div>

                    @if ($booking->catatan_tamu)
                        <div class="mt-4 rounded-2xl bg-[#faf9f5] p-4">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Catatan Khusus Anda untuk Pengelola</p>
                            <p class="mt-1 text-xs leading-relaxed text-stone-700">{{ $booking->catatan_tamu }}</p>
                        </div>
                    @endif

                    @if ($booking->paket->isNotEmpty())
                        <div class="mt-6">
                            <p class="text-xs font-extrabold uppercase tracking-wider text-stone-400 mb-3">Paket Wisata Desa</p>
                            <ul class="space-y-2">
                                @foreach ($booking->paket as $package)
                                    <li class="flex items-center justify-between gap-3 rounded-2xl bg-[#faf9f5] px-4 py-3 text-sm">
                                        <div>
                                            <p class="font-bold text-stone-900">{{ $package->nama_paket }}</p>
                                            <p class="text-xs text-stone-500">{{ $package->pivot->jumlah_peserta }} peserta</p>
                                        </div>
                                        <p class="font-extrabold text-[#13391b]">{{ rupiah($package->pivot->subtotal) }}</p>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>

                <!-- Unggah Bukti Pembayaran -->
                @can('uploadPayment', $booking)
                    <div class="rounded-3xl bg-white p-6 sm:p-8 shadow-soft">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-orange-50 text-[#ea580c]">
                                <span class="material-symbols-outlined text-lg">payments</span>
                            </span>
                            <h2 class="text-xl font-extrabold text-stone-900">Unggah Bukti Pembayaran</h2>
                        </div>
                        <p class="text-xs text-stone-500">
                            Transfer tepat sejumlah <strong class="text-[#13391b]">{{ rupiah($booking->total_harga) }}</strong>, lalu unggah bukti bayar (JPG, PNG, atau PDF maks. 2 MB).
                        </p>

                        @if ($booking->batas_bayar_at)
                            <div class="mt-3 inline-flex items-center gap-2 rounded-full bg-orange-50 px-3.5 py-1.5 text-xs font-bold text-[#ea580c]">
                                <span class="material-symbols-outlined text-sm">schedule</span>
                                <span>Batas waktu unggah pembayaran: {{ $booking->batas_bayar_at->format('d M Y, H:i') }} WIB (12 jam)</span>
                            </div>
                        @endif

                        <!-- Info Rekening Tujuan (Per-Homestay atau Pokdarwis) -->
                        <div class="mt-4 rounded-2xl bg-[#faf9f5] p-4 grid gap-3 sm:grid-cols-2 text-xs">
                            @if ($homestay->hasCustomPayoutAccount())
                                <div>
                                    <span class="block text-[10px] font-bold uppercase tracking-wider text-stone-400">Transfer Bank Homestay</span>
                                    @if ($homestay->nomor_rekening)
                                        <p class="mt-1 font-extrabold text-stone-900">{{ $homestay->nama_bank ?: 'Bank Daerah' }} · {{ $homestay->nomor_rekening }}</p>
                                        <p class="text-stone-500">a.n. {{ $homestay->atas_nama_rekening ?: $homestay->pemilik->nama_pemilik }}</p>
                                    @else
                                        <p class="mt-1 text-stone-500">Gunakan kanal E-Wallet / QRIS di samping.</p>
                                    @endif
                                </div>
                                <div>
                                    <span class="block text-[10px] font-bold uppercase tracking-wider text-stone-400">Alternatif E-Wallet / QRIS Pengelola</span>
                                    @if ($homestay->nomor_ewallet)
                                        <p class="mt-1 font-extrabold text-stone-900">{{ $homestay->nomor_ewallet }}</p>
                                        <p class="text-stone-500">Cantumkan kode #{{ $booking->id_booking }} di catatan</p>
                                    @else
                                        <p class="mt-1 font-extrabold text-stone-900">QRIS / Dana / GoPay · 0812-2650-9910</p>
                                        <p class="text-stone-500">a.n. Pokdarwis (Kode #{{ $booking->id_booking }})</p>
                                    @endif
                                </div>
                            @else
                                <div>
                                    <span class="block text-[10px] font-bold uppercase tracking-wider text-stone-400">Transfer Bank Resmi Pokdarwis</span>
                                    <p class="mt-1 font-extrabold text-stone-900">Bank BRI · 0077-01-002481-53-9</p>
                                    <p class="text-stone-500">a.n. Pokdarwis Desa Wisata Banyumas</p>
                                </div>
                                <div>
                                    <span class="block text-[10px] font-bold uppercase tracking-wider text-stone-400">Alternatif E-Wallet / QRIS</span>
                                    <p class="mt-1 font-extrabold text-stone-900">QRIS / Dana / GoPay · 0812-2650-9910</p>
                                    <p class="text-stone-500">Cantumkan kode #{{ $booking->id_booking }} di catatan</p>
                                </div>
                            @endif
                        </div>

                        @if ($latestPayment && $latestPayment->status_verifikasi->value === 'ditolak')
                            <div class="mt-4">
                                <x-alert type="warning">
                                    <strong>Bukti pembayaran sebelumnya ditolak.</strong>
                                    {{ $latestPayment->catatan_penolakan ? ' Alasan: '.$latestPayment->catatan_penolakan : 'Silakan unggah bukti transfer yang benar agar pesanan dapat diproses.' }}
                                </x-alert>
                            </div>
                        @endif

                        @if ($hasPendingPayment)
                            <div class="mt-4">
                                <x-alert type="info">Bukti pembayaran Anda sedang menunggu verifikasi admin desa.</x-alert>
                            </div>
                        @else
                            <form method="POST" action="{{ route('wisatawan.booking.pembayaran', $booking) }}" enctype="multipart/form-data" class="mt-5 space-y-5">
                                @csrf

                                <x-form.select name="metode" label="Metode pembayaran" required>
                                    <option value="">Pilih metode</option>
                                    @foreach (['Transfer Bank', 'QRIS', 'E-Wallet'] as $method)
                                        <option value="{{ $method }}" @selected(old('metode') === $method)>{{ $method }}</option>
                                    @endforeach
                                </x-form.select>

                                <div>
                                    <label for="bukti_transfer" class="label">Bukti transfer <span class="text-[#ea580c]" aria-hidden="true">*</span></label>
                                    <input
                                        id="bukti_transfer"
                                        type="file"
                                        name="bukti_transfer"
                                        accept=".jpg,.jpeg,.png,.pdf"
                                        required
                                        class="field file:mr-4 file:rounded-full file:border-0 file:bg-emerald-50 file:px-4 file:py-2 file:text-xs file:font-bold file:text-[#13391b]"
                                    >
                                    @error('bukti_transfer')
                                        <p class="error-text">{{ $message }}</p>
                                    @enderror
                                    <p class="hint">Pastikan nominal dan nama pengirim terlihat jelas.</p>
                                </div>

                                <x-button type="submit">Kirim Bukti Pembayaran</x-button>
                            </form>
                        @endif
                    </div>
                @endcan

                <!-- Riwayat Pembayaran -->
                <div class="rounded-3xl bg-white p-6 sm:p-8 shadow-soft">
                    <h2 class="text-xl font-extrabold text-stone-900">Riwayat Pembayaran</h2>
                    <p class="mt-1 text-xs text-stone-500">Bukti transfer diverifikasi oleh admin desa wisata.</p>

                    @if ($booking->pembayaran->isEmpty())
                        <div class="mt-4 rounded-2xl bg-[#faf9f5] p-5 text-center text-xs text-stone-500">
                            Belum ada bukti pembayaran yang diunggah.
                        </div>
                    @else
                        <div class="mt-4 space-y-3">
                            @foreach ($booking->pembayaran as $payment)
                                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between rounded-2xl bg-[#faf9f5] p-4">
                                    <div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <p class="font-extrabold text-stone-900">{{ rupiah($payment->jumlah) }}</p>
                                            <x-badge :status="$payment->status_verifikasi->value" />
                                        </div>
                                        <p class="mt-1 text-xs text-stone-500">{{ $payment->metode }} · {{ $payment->tgl_bayar->format('d/m/Y H:i') }}</p>
                                    </div>
                                    <a href="{{ route('pembayaran.bukti', $payment) }}" target="_blank" rel="noopener"
                                       class="inline-flex items-center justify-center gap-1.5 rounded-full bg-white px-4 py-2 text-xs font-bold text-[#13391b] shadow-2xs hover:bg-stone-100 transition">
                                        <span>Lihat bukti</span>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                @if ($booking->ulasan)
                    <div class="rounded-3xl bg-white p-6 sm:p-8 shadow-soft">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h2 class="text-xl font-extrabold text-stone-900">Ulasan Anda</h2>
                            <x-rating-stars :rating="$booking->ulasan->rating" show-value />
                        </div>
                        <p class="mt-3 text-sm leading-relaxed text-stone-600">{{ $booking->ulasan->komentar }}</p>
                        <p class="mt-2 text-xs text-stone-400">Diulas {{ tanggal_id($booking->ulasan->tgl_ulasan) }}</p>
                    </div>
                @endif
            </div>

            <!-- Sidebar Kanan -->
            <aside class="space-y-4 lg:sticky lg:top-28">
                @if (in_array($booking->status->value, ['dikonfirmasi', 'selesai']))
                    <div class="rounded-3xl bg-[#13391b] p-6 text-white shadow-lift">
                        <div class="flex items-center justify-between">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 text-[11px] font-bold text-emerald-200 uppercase tracking-wider">
                                <span class="material-symbols-outlined text-sm">verified</span>
                                Tiket Siap
                            </span>
                            <span class="font-mono text-xs font-bold text-amber-300">#{{ kode_tiket($booking->id_booking) }}</span>
                        </div>
                        <h3 class="mt-3 text-lg font-extrabold text-white">E-Tiket &amp; Boarding Pass</h3>
                        <p class="mt-1 text-xs leading-relaxed text-emerald-100/85">
                            Tunjukkan kode QR dan E-Tiket ini saat tiba di homestay untuk proses check-in.
                        </p>
                        <a href="{{ route('wisatawan.booking.ticket', $booking) }}"
                           class="mt-4 flex w-full items-center justify-center gap-2 rounded-full bg-[#ea580c] hover:bg-[#c2410c] px-4 py-2.5 text-xs font-bold text-white shadow-md transition">
                            <span class="material-symbols-outlined text-base">receipt_long</span>
                            Buka E-Tiket &amp; Kode QR
                        </a>
                    </div>
                @endif

                <div class="rounded-3xl bg-white p-6 shadow-soft">
                    <h2 class="text-lg font-extrabold text-stone-900">Ringkasan Biaya</h2>
                    <dl class="mt-4 space-y-3 text-sm">
                        <div class="flex items-start justify-between gap-3">
                            <dt class="text-stone-600 text-xs">
                                {{ $booking->kamar->nama_kamar }}<br>
                                <span class="text-[11px] text-stone-400">{{ rupiah($booking->kamar->harga_per_malam) }} × {{ $booking->jumlah_malam }} malam</span>
                            </dt>
                            <dd class="font-bold text-stone-900">{{ rupiah((float) $booking->kamar->harga_per_malam * $booking->jumlah_malam) }}</dd>
                        </div>
                        @if ($booking->paket->isNotEmpty())
                            <div class="flex items-start justify-between gap-3">
                                <dt class="text-stone-600 text-xs">Paket wisata</dt>
                                <dd class="font-bold text-stone-900">{{ rupiah($booking->paket->sum(fn ($package) => (float) $package->pivot->subtotal)) }}</dd>
                            </div>
                        @endif
                        <div class="rounded-2xl bg-[#faf9f5] p-3.5 mt-2">
                            <div class="flex items-end justify-between gap-3">
                                <dt class="text-xs font-extrabold uppercase tracking-wider text-stone-500">Total</dt>
                                <dd class="text-2xl font-extrabold text-[#13391b]">{{ rupiah($booking->total_harga) }}</dd>
                            </div>
                        </div>
                    </dl>

                    @if (auth()->user()->can('review', $booking) || auth()->user()->can('cancel', $booking))
                        <div class="mt-5 space-y-2.5">
                            @can('review', $booking)
                                <x-button :href="route('wisatawan.ulasan.create', $booking)" class="w-full">Tulis Ulasan</x-button>
                            @endcan

                            @can('cancel', $booking)
                                <x-confirm-button
                                    :action="route('wisatawan.booking.cancel', $booking)"
                                    method="PATCH"
                                    label="Batalkan Pemesanan"
                                    title="Batalkan pemesanan ini?"
                                    message="Pemesanan yang dibatalkan tidak dapat dikembalikan. Kamar akan tersedia kembali untuk tamu lain."
                                    confirm-label="Ya, batalkan"
                                    class="w-full"
                                />
                            @endcan
                        </div>
                    @endif
                </div>

                <!-- Pengelola Homestay -->
                <div class="rounded-3xl bg-[#13391b] text-white p-6 shadow-lift">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-emerald-300">Pengelola Homestay</p>
                    <h2 class="mt-1.5 text-lg font-extrabold text-white">{{ $homestay->pemilik->nama_pemilik }}</h2>
                    <p class="mt-1 text-xs text-emerald-100/80">{{ $homestay->pemilik->no_hp }}</p>
                    <p class="mt-3 text-xs leading-relaxed text-emerald-100/75">
                        Hubungi pemilik bila perlu menyesuaikan jam kedatangan atau penjemputan dusun.
                    </p>
                    @if ($waHostUrl)
                        <a href="{{ $waHostUrl }}" target="_blank" rel="noopener noreferrer"
                           class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-full bg-white/15 hover:bg-white/25 px-4 py-2 text-xs font-bold text-white transition">
                            <span class="material-symbols-outlined text-sm text-emerald-300">chat</span>
                            <span>Chat Pemilik via WhatsApp</span>
                        </a>
                    @endif
                </div>
            </aside>
        </div>
    </div>
@endsection
