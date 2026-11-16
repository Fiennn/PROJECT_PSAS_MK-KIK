@extends('layouts.app')

@section('title', 'Pesan '.$kamar->nama_kamar)

@section('content')
    @php
        $homestay = $kamar->homestay;
        $paketHarga = $homestay->paket->mapWithKeys(fn ($package) => [$package->id_paket => (float) $package->harga])->all();
        $paketConfig = $homestay->paket->mapWithKeys(fn ($package) => [$package->id_paket => (int) ($selectedPackages[$package->id_paket] ?? 0)])->all();
        $queryCheckin = request('checkin');
        $queryCheckout = request('checkout');
        $defaultCheckin = old('tgl_checkin', ($queryCheckin && strtotime($queryCheckin) >= strtotime('today')) ? $queryCheckin : now()->addDay()->toDateString());
        $defaultCheckout = old('tgl_checkout', ($queryCheckout && strtotime($queryCheckout) > strtotime($defaultCheckin)) ? $queryCheckout : now()->addDays(3)->toDateString());

        $curatedPhotos = [
            'Homestay Rumah Kayu' => 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=800&q=80',
            'Homestay Baturraden Asri' => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=800&q=80',
            'Griya Sawah Hijau' => 'https://images.unsplash.com/photo-1587061949409-02df41d5e562?auto=format&fit=crop&w=800&q=80',
        ];
        $photoUrl = $curatedPhotos[$homestay->nama_homestay] ?? 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=800&q=80';
    @endphp

    <!-- Header Section -->
    <section class="bg-white shadow-xs">
        <div class="mx-auto max-w-7xl px-3 py-4 sm:px-6 lg:px-8 sm:py-7">
            <nav class="flex items-center gap-1.5 sm:gap-2 text-[11px] sm:text-xs text-stone-500 font-medium mb-2.5 sm:mb-3 overflow-x-auto no-scrollbar whitespace-nowrap" aria-label="Breadcrumb">
                <a href="{{ route('homestay.index') }}" class="hover:text-[#13391b] transition-colors">Homestay</a>
                <span class="text-stone-300">/</span>
                <a href="{{ route('homestay.show', $homestay) }}" class="hover:text-[#13391b] transition-colors truncate max-w-[140px] sm:max-w-none">{{ $homestay->nama_homestay }}</a>
                <span class="text-stone-300">/</span>
                <span class="text-stone-900 font-bold">Formulir Pemesanan</span>
            </nav>

            <div class="flex flex-col gap-3.5 sm:gap-5 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-[#13391b] text-[10px] sm:text-xs font-bold mb-1.5 sm:mb-2">
                        <span class="material-symbols-outlined text-sm text-[#ea580c]">event_seat</span>
                        <span>Langkah 1 dari 3 · Atur Jadwal &amp; Tamu</span>
                    </span>
                    <h1 class="text-xl sm:text-3xl font-extrabold text-stone-900 tracking-tight">Selesaikan Detail Menginap Anda</h1>
                    <p class="mt-1 text-xs sm:text-sm text-stone-500 max-w-xl">
                        Kalender langsung memeriksa bentrok jadwal secara otomatis sebelum pesanan dibuat.
                    </p>
                </div>

                <!-- Unit Preview Card (Tanpa Stroke) -->
                <div class="rounded-2xl sm:rounded-3xl bg-[#faf9f5] p-3 sm:p-3.5 sm:pr-5 flex items-center gap-3 sm:gap-4 shrink-0">
                    <img src="{{ $photoUrl }}" alt="{{ $homestay->nama_homestay }}" class="h-14 w-14 sm:h-16 sm:w-16 rounded-xl sm:rounded-2xl object-cover shrink-0" />
                    <div class="min-w-0">
                        <p class="text-[10px] sm:text-[11px] font-semibold text-stone-500 truncate">{{ $homestay->nama_homestay }}</p>
                        <p class="text-sm sm:text-base font-extrabold text-stone-900 truncate">{{ $kamar->nama_kamar }}</p>
                        <p class="text-[11px] sm:text-xs font-bold text-[#13391b]">Maks. {{ $kamar->kapasitas }} tamu · {{ rupiah($kamar->harga_per_malam) }}/malam</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Booking Form -->
    <section class="mx-auto max-w-7xl px-3 py-5 sm:px-6 lg:px-8 sm:py-10">
        <form
            method="POST"
            action="{{ route('wisatawan.booking.store') }}"
            x-data="{
                ...bookingForm({
                    checkin: @js($defaultCheckin),
                    checkout: @js($defaultCheckout),
                    tamu: @js((int) old('jumlah_tamu', 1)),
                    harga: @js((float) $kamar->harga_per_malam),
                    paket: @js($paketConfig),
                    paketHarga: @js($paketHarga),
                }),
                availabilityState: 'idle',
                availabilityMessage: '',
                async verifyDates() {
                    if (!this.checkin || !this.checkout || this.malam <= 0) {
                        this.availabilityState = 'invalid';
                        this.availabilityMessage = 'Tanggal check-out harus setelah check-in.';
                        return;
                    }
                    this.availabilityState = 'checking';
                    try {
                        const qs = new URLSearchParams({ checkin: this.checkin, checkout: this.checkout });
                        const res = await fetch('{{ route('homestay.availability', $homestay) }}?' + qs.toString(), {
                            headers: { 'Accept': 'application/json' }
                        });
                        const data = await res.json();
                        if (!res.ok) {
                            this.availabilityState = 'invalid';
                            this.availabilityMessage = data.message || 'Tanggal belum valid.';
                            return;
                        }
                        const found = (data.rooms || []).find((r) => Number(r.id_kamar) === {{ $kamar->id_kamar }});
                        if (found && found.tersedia) {
                            this.availabilityState = 'available';
                            this.availabilityMessage = `Kamar kosong & siap dipesan untuk ${data.nights} malam.`;
                        } else {
                            this.availabilityState = 'booked';
                            this.availabilityMessage = 'Maaf, kamar ini sudah dipesan tamu lain pada rentang tanggal tersebut.';
                        }
                    } catch (e) {
                        this.availabilityState = 'idle';
                    }
                },
                init() {
                    this.verifyDates();
                }
            }"
            class="grid gap-7 lg:grid-cols-[1.35fr_0.65fr] lg:items-start"
        >
            @csrf
            <input type="hidden" name="id_kamar" value="{{ $kamar->id_kamar }}">

            <div class="space-y-6">
                <!-- Detail Tanggal & Tamu -->
                <div class="rounded-3xl bg-white p-6 sm:p-8 shadow-soft">
                    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-emerald-50 text-[#13391b]">
                                    <span class="material-symbols-outlined text-lg">date_range</span>
                                </span>
                                <h2 class="text-lg font-extrabold text-stone-900">Detail Menginap</h2>
                            </div>
                            <p class="mt-1 text-xs text-stone-500">Pilih tanggal menginap dan jumlah tamu yang akan hadir.</p>
                        </div>

                        <!-- Live Availability Badge -->
                        <span
                            x-show="availabilityState !== 'idle'"
                            x-cloak
                            class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-bold"
                            :class="{
                                'bg-stone-100 text-stone-600': availabilityState === 'checking',
                                'bg-emerald-50 text-[#13391b]': availabilityState === 'available',
                                'bg-red-50 text-red-700': availabilityState === 'booked' || availabilityState === 'invalid'
                            }"
                        >
                            <span class="material-symbols-outlined text-sm" x-text="availabilityState === 'available' ? 'check_circle' : (availabilityState === 'checking' ? 'hourglass_top' : 'error')"></span>
                            <span x-text="availabilityState === 'checking' ? 'Memeriksa kalender...' : availabilityMessage"></span>
                        </span>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <x-form.input
                            name="tgl_checkin"
                            type="date"
                            label="Tanggal Check-in"
                            :value="$defaultCheckin"
                            min="{{ now()->toDateString() }}"
                            x-model="checkin"
                            @change="verifyDates()"
                            required
                        />

                        <x-form.input
                            name="tgl_checkout"
                            type="date"
                            label="Tanggal Check-out"
                            :value="$defaultCheckout"
                            min="{{ now()->addDay()->toDateString() }}"
                            x-model="checkout"
                            @change="verifyDates()"
                            required
                        />

                        <x-form.input
                            name="jumlah_tamu"
                            type="number"
                            label="Jumlah Tamu"
                            :value="old('jumlah_tamu', 1)"
                            min="1"
                            max="{{ $kamar->kapasitas }}"
                            hint="Kapasitas maksimal kamar ini {{ $kamar->kapasitas }} tamu."
                            x-model.number="jumlahTamu"
                            required
                        />

                        <div class="flex items-end">
                            <div class="w-full rounded-2xl bg-[#faf9f5] px-4 py-3.5">
                                <p class="text-[11px] text-stone-500 font-semibold uppercase tracking-wider">Durasi Menginap</p>
                                <p class="mt-0.5 text-2xl font-extrabold text-[#13391b]">
                                    <span x-text="malam"></span> <span class="text-sm font-semibold text-stone-500">malam</span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tambahan Paket Wisata dengan Stepper Bersih -->
                @if ($homestay->paket->isNotEmpty())
                    <div class="rounded-3xl bg-white p-6 sm:p-8 shadow-soft">
                        <div class="flex items-center justify-between gap-4 mb-1">
                            <div class="flex items-center gap-2">
                                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-orange-50 text-[#ea580c]">
                                    <span class="material-symbols-outlined text-lg">hiking</span>
                                </span>
                                <h2 class="text-lg font-extrabold text-stone-900">Paket Wisata Desa (Opsional)</h2>
                            </div>
                            <span class="text-[11px] font-bold text-[#ea580c] uppercase">Pengalaman Lokal</span>
                        </div>
                        <p class="text-xs text-stone-500 mb-5">Tambahkan jumlah peserta jika ingin ikut aktivitas wisata warga setempat.</p>

                        <div class="space-y-3">
                            @foreach ($homestay->paket as $package)
                                <div class="rounded-2xl bg-[#faf9f5] p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <h3 class="font-extrabold text-stone-900 text-sm">{{ $package->nama_paket }}</h3>
                                            <span class="px-2.5 py-0.5 rounded-full bg-white text-[10px] font-bold text-stone-700">{{ $package->durasi }}</span>
                                        </div>
                                        <p class="mt-1 text-xs text-stone-500 leading-relaxed">{{ $package->deskripsi }}</p>
                                        <p class="mt-1.5 text-xs font-extrabold text-[#13391b]">
                                            {{ rupiah($package->harga) }} <span class="text-[11px] font-normal text-stone-500">/ peserta</span>
                                        </p>
                                    </div>
                                    <div class="shrink-0">
                                        <label for="paket-{{ $package->id_paket }}" class="block text-[10px] font-bold text-stone-500 uppercase mb-1.5 sm:text-right">Peserta</label>
                                        <div class="inline-flex items-center rounded-full bg-white p-1 shadow-2xs">
                                            <button
                                                type="button"
                                                @click="paket[{{ $package->id_paket }}] = Math.max(0, (Number(paket[{{ $package->id_paket }}]) || 0) - 1)"
                                                class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-stone-100 hover:bg-stone-200 text-stone-700 font-bold transition"
                                            >−</button>
                                            <input
                                                id="paket-{{ $package->id_paket }}"
                                                type="number"
                                                name="paket[{{ $package->id_paket }}]"
                                                min="0"
                                                max="20"
                                                value="{{ $selectedPackages[$package->id_paket] ?? 0 }}"
                                                x-model.number="paket[{{ $package->id_paket }}]"
                                                class="w-12 border-0 bg-transparent text-center text-sm font-extrabold text-stone-900 focus:outline-none"
                                            />
                                            <button
                                                type="button"
                                                @click="paket[{{ $package->id_paket }}] = Math.min(20, (Number(paket[{{ $package->id_paket }}]) || 0) + 1)"
                                                class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#13391b] hover:bg-[#0e2c14] text-white font-bold transition"
                                            >+</button>
                                        </div>
                                    </div>
                                </div>
                                @error('paket.'.$package->id_paket)
                                    <p class="text-xs text-red-600 font-semibold mt-1">{{ $message }}</p>
                                @enderror
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Catatan Khusus Tamu (Opsional) -->
                <div class="rounded-3xl bg-white p-6 sm:p-8 shadow-soft">
                    <div class="flex items-center gap-2 mb-1">
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-emerald-50 text-[#13391b]">
                            <span class="material-symbols-outlined text-lg">edit_note</span>
                        </span>
                        <h2 class="text-lg font-extrabold text-stone-900">Catatan Khusus untuk Tuan Rumah (Opsional)</h2>
                    </div>
                    <p class="text-xs text-stone-500 mb-4">Informasikan perkiraan jam tiba, alergi makanan, kebutuhan penjemputan, atau permintaan khusus lainnya.</p>

                    <x-form.textarea
                        name="catatan_tamu"
                        label="Catatan / Permintaan Tambahan"
                        :value="old('catatan_tamu')"
                        rows="3"
                        placeholder="Contoh: Kami tiba sekitar pukul 16.00 WIB dari stasiun Purwokerto, mohon disiapkan makan malam hangat..."
                    />
                </div>

                <!-- Fasilitas Homestay -->
                <div class="rounded-3xl bg-white p-6 shadow-soft">
                    <h2 class="text-sm font-extrabold text-stone-900 uppercase tracking-wider mb-3">Fasilitas Termasuk</h2>
                    @if ($homestay->fasilitas->isEmpty())
                        <p class="text-xs text-stone-500">Fasilitas standar desa wisata telah disediakan.</p>
                    @else
                        <div class="flex flex-wrap gap-2">
                            @foreach ($homestay->fasilitas as $facility)
                                <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-[#faf9f5] text-xs font-semibold text-stone-700">
                                    <span class="material-symbols-outlined text-xs text-[#13391b]">check_circle</span>
                                    <span>{{ $facility->nama_fasilitas }}</span>
                                </span>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- Ringkasan Biaya Sidebar -->
            <aside class="space-y-4 lg:sticky lg:top-28">
                <div class="rounded-3xl bg-white p-6 sm:p-7 shadow-soft">
                    <h2 class="text-lg font-extrabold text-stone-900 mb-1">Ringkasan Biaya</h2>
                    <p class="text-xs text-stone-500 mb-5">Rincian transparan tanpa biaya tersembunyi.</p>

                    <dl class="space-y-3.5 text-sm">
                        <div class="flex items-start justify-between gap-3">
                            <dt class="text-stone-600 text-xs">
                                Kamar (<span x-text="malam"></span> malam)<br>
                                <span class="text-[11px] text-stone-400"><span x-text="formatRupiah(hargaKamar)"></span> / malam</span>
                            </dt>
                            <dd class="font-bold text-stone-900" x-text="formatRupiah(totalKamar)"></dd>
                        </div>

                        <div class="flex items-start justify-between gap-3 pt-2" x-show="totalPaket > 0" x-cloak>
                            <dt class="text-stone-600 text-xs">Total Paket Wisata</dt>
                            <dd class="font-bold text-stone-900" x-text="formatRupiah(totalPaket)"></dd>
                        </div>

                        <div class="rounded-2xl bg-[#faf9f5] p-4 mt-2">
                            <div class="flex items-end justify-between gap-3">
                                <dt class="text-xs font-extrabold uppercase tracking-wider text-stone-500">Total Pembayaran</dt>
                                <dd class="text-2xl font-extrabold text-[#13391b]" x-text="formatRupiah(grandTotal)"></dd>
                            </div>
                        </div>
                    </dl>

                    <div class="mt-4 rounded-2xl bg-emerald-50/70 p-3.5 text-xs text-emerald-950 flex items-start gap-2.5">
                        <span class="material-symbols-outlined text-lg text-[#13391b] shrink-0 mt-0.5">verified_user</span>
                        <p class="leading-relaxed">
                            <strong>Garansi Pokdarwis:</strong> Tanggal kamar dikunci otomatis hingga <strong>12 jam</strong> untuk menunggu pembayaran Anda.
                        </p>
                    </div>

                    <button
                        type="submit"
                        :disabled="availabilityState === 'booked' || availabilityState === 'invalid'"
                        class="w-full mt-5 inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full bg-[#13391b] hover:bg-[#0e2c14] text-white text-sm font-bold shadow-sm transition-all cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        <span class="material-symbols-outlined text-base text-orange-300">check_circle</span>
                        <span>Konfirmasi &amp; Lanjut Pembayaran</span>
                    </button>

                    <a
                        href="{{ route('homestay.show', $homestay) }}"
                        class="w-full mt-2.5 inline-flex items-center justify-center px-4 py-2.5 rounded-full bg-stone-100 hover:bg-stone-200 text-stone-700 text-xs font-bold transition-colors"
                    >
                        Kembali ke Detail Homestay
                    </a>
                </div>
            </aside>
        </form>
    </section>
@endsection
