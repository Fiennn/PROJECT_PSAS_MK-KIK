@extends('layouts.app')

@section('title', 'Profil & Akun Saya')

@section('content')
    @php
        $role = $user->role->value;
        $roleLabel = match ($role) {
            'admin' => 'Admin Pokdarwis',
            'pemilik' => 'Mitra Pemilik Homestay',
            'wisatawan' => 'Wisatawan Nusantara',
            default => ucfirst($role),
        };
        $fullName = match ($role) {
            'wisatawan' => $user->wisatawan?->nama_wisatawan ?? $user->username,
            'pemilik' => $user->pemilikHomestay?->nama_pemilik ?? $user->username,
            default => $user->username,
        };
        $badgeCount = match ($role) {
            'wisatawan' => (int) ($activity['aktif_booking'] ?? 0),
            'pemilik' => (int) ($activity['booking_dikonfirmasi'] ?? 0),
            'admin' => (int) ($activity['pembayaran_pending'] ?? 0),
            default => 0,
        };
        $tabs = [
            'pengaturan' => ['label' => 'Profil & Foto', 'icon' => 'manage_accounts'],
            'aktivitas' => ['label' => $role === 'wisatawan' ? 'Ringkasan Pesanan' : 'Ringkasan Kelola', 'icon' => 'receipt_long', 'count' => $badgeCount],
            'keamanan' => ['label' => 'Keamanan & Sandi', 'icon' => 'lock'],
            'info' => ['label' => 'Pusat Bantuan', 'icon' => 'help'],
        ];
    @endphp

    <div
        x-data="{
            previewUrl: '{{ $user->avatarUrl() ?? '' }}',
            logoutModal: false,
            handleFile(e) {
                const file = e.target.files?.[0];
                if (file) {
                    this.previewUrl = URL.createObjectURL(file);
                }
            }
        }"
        class="relative overflow-hidden bg-[#faf9f5] min-h-screen"
    >
        <!-- Full-Bleed Atmospheric Village Hero Banner (Seragam dengan /homestay & /paket-wisata) -->
        <section class="relative overflow-hidden bg-[#0e2a14] pt-6 pb-12 sm:pt-12 sm:pb-24 text-white">
            <img
                src="https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=1800&q=80"
                alt="Lanskap desa wisata"
                class="animate-hero-kenburns absolute inset-0 h-full w-full object-cover opacity-45"
            >
            <div class="absolute inset-0 bg-gradient-to-r from-[#0d2712]/90 via-[#13391b]/70 to-[#0d2712]/75"></div>
            <div class="absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-[#faf9f5]/15 to-transparent"></div>

            <div class="relative z-10 mx-auto max-w-6xl px-3 sm:px-6 lg:px-8 animate-fade-up">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 sm:gap-6">
                    <div class="flex items-center gap-3.5 sm:gap-5">
                        <div class="relative group shrink-0">
                            <template x-if="previewUrl">
                                <img :src="previewUrl" alt="{{ $user->displayName() }}" class="h-16 w-16 sm:h-24 sm:w-24 rounded-full object-cover ring-4 ring-white/25 shadow-lg transition-transform duration-300 group-hover:scale-105">
                            </template>
                            <template x-if="!previewUrl">
                                <div class="flex h-16 w-16 sm:h-24 sm:w-24 items-center justify-center rounded-full bg-white/15 backdrop-blur-xs text-xl sm:text-3xl font-extrabold text-orange-300 ring-4 ring-white/25 shadow-lg">
                                    {{ $user->initials() }}
                                </div>
                            </template>

                            @if ($tab === 'pengaturan')
                                <label
                                    for="foto_profil"
                                    title="Ganti foto profil"
                                    class="absolute -bottom-1 -right-1 flex h-7 w-7 sm:h-8 sm:w-8 items-center justify-center rounded-full bg-[#ea580c] text-white shadow-md ring-2 ring-[#0e2a14] hover:bg-[#c2410c] transition cursor-pointer"
                                >
                                    <span class="material-symbols-outlined text-sm sm:text-base">photo_camera</span>
                                </label>
                            @endif
                        </div>

                        <div class="min-w-0">
                            <span class="inline-flex items-center gap-1 rounded-full bg-white/15 backdrop-blur-xs px-2.5 py-0.5 sm:px-3 sm:py-1 text-[10px] font-bold uppercase tracking-wider text-orange-300">
                                <span class="material-symbols-outlined text-xs">verified_user</span>
                                <span>{{ $roleLabel }}</span>
                            </span>
                            <h1 class="mt-1.5 sm:mt-2 text-xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight truncate">{{ $user->displayName() }}</h1>
                            <p class="mt-0.5 text-[11px] sm:text-sm text-emerald-100/85 flex flex-wrap items-center gap-x-2 gap-y-0.5 truncate">
                                <span>{{ '@' . $user->username }}</span>
                                <span aria-hidden="true">&bull;</span>
                                <span class="truncate">{{ $user->email }}</span>
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 sm:gap-2.5 shrink-0">
                        @if ($role === 'wisatawan')
                            <a href="{{ route('wisatawan.booking.index') }}" class="inline-flex items-center gap-1.5 sm:gap-2 rounded-full bg-[#ea580c] hover:bg-[#c2410c] px-4 py-2 sm:px-5 sm:py-3 text-xs font-bold text-white shadow-sm transition-all duration-200 hover:-translate-y-0.5">
                                <span class="material-symbols-outlined text-sm sm:text-base">confirmation_number</span>
                                <span>Pesanan &amp; E-Tiket Saya</span>
                            </a>
                        @elseif ($role === 'pemilik')
                            <a href="{{ route('pemilik.dashboard') }}" class="inline-flex items-center gap-1.5 sm:gap-2 rounded-full bg-[#ea580c] hover:bg-[#c2410c] px-4 py-2 sm:px-5 sm:py-3 text-xs font-bold text-white shadow-sm transition-all duration-200 hover:-translate-y-0.5">
                                <span class="material-symbols-outlined text-sm sm:text-base">cottage</span>
                                <span>Kelola Homestay Saya</span>
                            </a>
                        @elseif ($role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 sm:gap-2 rounded-full bg-[#ea580c] hover:bg-[#c2410c] px-4 py-2 sm:px-5 sm:py-3 text-xs font-bold text-white shadow-sm transition-all duration-200 hover:-translate-y-0.5">
                                <span class="material-symbols-outlined text-sm sm:text-base">admin_panel_settings</span>
                                <span>Panel Admin Pokdarwis</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        <!-- Low-Opacity Scenic Canvas Backdrop + Floating Horizontal Pill Tabs (Tanpa Sidebar Ganda) -->
        <div class="relative">
            <div class="pointer-events-none absolute inset-0 z-0 overflow-hidden">
                <img
                    src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1800&q=80"
                    alt=""
                    aria-hidden="true"
                    class="h-full w-full object-cover opacity-[0.08]"
                >
                <div class="absolute inset-0 bg-gradient-to-b from-[#faf9f5]/45 via-[#faf9f5]/75 to-[#faf9f5]"></div>
            </div>

            <div class="relative z-10 mx-auto max-w-6xl px-3 pb-12 sm:px-6 lg:px-8 sm:pb-16 space-y-5 sm:space-y-7">
                <!-- Floating Pill Navigation Bar (Menggantikan Sidebar Kiri yang Dobel dengan Dropdown) -->
                <div class="-mt-6 sm:-mt-8 animate-fade-up">
                    <nav aria-label="Menu Pengaturan Akun" class="inline-flex max-w-full items-center gap-1.5 overflow-x-auto no-scrollbar rounded-3xl bg-white/95 backdrop-blur-md p-2 shadow-lift">
                        @foreach ($tabs as $key => $item)
                            <a
                                href="{{ route('profil.show', ['tab' => $key]) }}"
                                class="inline-flex items-center gap-2 whitespace-nowrap rounded-2xl px-4 py-2.5 text-xs font-bold transition-all duration-200 {{ $tab === $key ? 'bg-[#13391b] text-white shadow-xs' : 'text-stone-700 hover:bg-[#faf9f5] hover:text-[#13391b]' }}"
                            >
                                <span class="material-symbols-outlined text-base {{ $tab === $key ? 'text-orange-300' : 'text-stone-400' }}">{{ $item['icon'] }}</span>
                                <span>{{ $item['label'] }}</span>
                                @if (!empty($item['count']))
                                    <span class="inline-flex h-5 min-w-5 items-center justify-center rounded-full px-1.5 text-[10px] font-extrabold {{ $tab === $key ? 'bg-[#ea580c] text-white' : 'bg-orange-100 text-[#ea580c]' }}">
                                        {{ $item['count'] }}
                                    </span>
                                @endif
                            </a>
                        @endforeach
                    </nav>
                </div>

                @include('partials.flash')

                @if ($tab === 'pengaturan')
                    <form
                        method="POST"
                        action="{{ route('profil.update') }}"
                        enctype="multipart/form-data"
                        class="grid gap-6 lg:grid-cols-[0.36fr_0.64fr] lg:items-start animate-fade-up-delay"
                    >
                        @csrf
                        @method('PATCH')

                        <!-- Kartu Visual Foto Profil -->
                        <div class="rounded-3xl bg-white p-6 shadow-soft transition-all duration-300 hover:shadow-lift space-y-5">
                            <div class="text-center">
                                <div class="relative mx-auto w-28 h-28 group">
                                    <template x-if="previewUrl">
                                        <img :src="previewUrl" alt="Preview foto profil" class="h-28 w-28 rounded-full object-cover shadow-soft ring-4 ring-[#faf9f5] transition-transform duration-300 group-hover:scale-105">
                                    </template>
                                    <template x-if="!previewUrl">
                                        <div class="flex h-28 w-28 items-center justify-center rounded-full bg-[#13391b] text-3xl font-extrabold text-white shadow-soft ring-4 ring-[#faf9f5]">
                                            {{ $user->initials() }}
                                        </div>
                                    </template>

                                    <label
                                        for="foto_profil"
                                        class="absolute inset-0 flex flex-col items-center justify-center rounded-full bg-black/45 text-white opacity-0 group-hover:opacity-100 transition-opacity duration-200 cursor-pointer"
                                    >
                                        <span class="material-symbols-outlined text-xl">photo_camera</span>
                                        <span class="text-[10px] font-bold mt-0.5">Ubah Foto</span>
                                    </label>
                                </div>

                                <h3 class="mt-4 text-base font-extrabold text-stone-900">{{ $user->displayName() }}</h3>
                                <p class="text-xs text-stone-500">{{ $roleLabel }}</p>
                            </div>

                            <div class="rounded-2xl bg-[#faf9f5] p-4 space-y-3">
                                <label for="foto_profil" class="block text-xs font-extrabold text-stone-800">Unggah Foto Baru</label>
                                <input
                                    id="foto_profil"
                                    type="file"
                                    name="foto_profil"
                                    accept=".jpg,.jpeg,.png,.webp"
                                    @change="handleFile($event)"
                                    class="field py-2 text-xs file:mr-3 file:rounded-full file:border-0 file:bg-[#13391b] file:px-4 file:py-1.5 file:text-xs file:font-bold file:text-white cursor-pointer"
                                >
                                <p class="text-[11px] text-stone-500">JPG, PNG, atau WebP maksimal 2 MB.</p>

                                @if ($user->foto_profil)
                                    <label class="inline-flex items-center gap-2 text-xs font-semibold text-red-600 cursor-pointer pt-1">
                                        <input type="checkbox" name="hapus_foto" value="1" class="rounded text-red-600">
                                        <span>Hapus foto profil saat ini</span>
                                    </label>
                                @endif

                                @error('foto_profil')
                                    <p class="error-text">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-2 gap-2.5 text-center">
                                <div class="rounded-2xl bg-emerald-50/70 p-3">
                                    <p class="text-[10px] font-bold uppercase text-stone-400">Status</p>
                                    <p class="mt-0.5 text-xs font-extrabold text-[#13391b]">Akun Aktif</p>
                                </div>
                                <div class="rounded-2xl bg-orange-50/70 p-3">
                                    <p class="text-[10px] font-bold uppercase text-stone-400">Username</p>
                                    <p class="mt-0.5 text-xs font-extrabold text-[#ea580c] truncate">{{ '@' . $user->username }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Kartu Form Biodata -->
                        <div class="rounded-3xl bg-white p-6 sm:p-8 shadow-soft transition-all duration-300 hover:shadow-lift space-y-6">
                            <div>
                                <h2 class="text-xl font-extrabold text-stone-900">Biodata &amp; Kontak Aktif</h2>
                                <p class="mt-1 text-xs text-stone-500">Data ini memudahkan tuan rumah homestay dan pemandu wisata berkoordinasi saat Anda berkunjung.</p>
                            </div>

                            <div class="grid gap-5 sm:grid-cols-2">
                                <x-form.input
                                    name="username"
                                    label="Username"
                                    :value="$user->username"
                                    required
                                />

                                <x-form.input
                                    name="email"
                                    type="email"
                                    label="Alamat Email"
                                    :value="$user->email"
                                    required
                                />

                                @if ($role === 'wisatawan')
                                    <x-form.input
                                        name="nama_lengkap"
                                        label="Nama Lengkap Wisatawan"
                                        :value="$fullName"
                                        required
                                    />

                                    <x-form.input
                                        name="no_hp"
                                        label="Nomor HP / WhatsApp"
                                        :value="$user->wisatawan?->no_hp"
                                        required
                                    />

                                    <div class="sm:col-span-2">
                                        <x-form.input
                                            name="asal_kota"
                                            label="Kota / Daerah Asal"
                                            :value="$user->wisatawan?->asal_kota"
                                            required
                                        />
                                    </div>
                                @elseif ($role === 'pemilik')
                                    <x-form.input
                                        name="nama_lengkap"
                                        label="Nama Lengkap Pengelola"
                                        :value="$fullName"
                                        required
                                    />

                                    <x-form.input
                                        name="no_hp"
                                        label="Nomor HP / WhatsApp"
                                        :value="$user->pemilikHomestay?->no_hp"
                                        required
                                    />

                                    <div class="sm:col-span-2">
                                        <x-form.textarea
                                            name="alamat"
                                            label="Alamat Lengkap"
                                            :value="$user->pemilikHomestay?->alamat"
                                            rows="2"
                                            required
                                        />
                                    </div>
                                @endif
                            </div>

                            <div class="flex justify-end pt-2">
                                <button
                                    type="submit"
                                    class="inline-flex items-center gap-2 rounded-full bg-[#13391b] hover:bg-[#0e2c14] px-6 py-3 text-xs font-bold text-white shadow-sm transition-all duration-200 hover:-translate-y-0.5 cursor-pointer"
                                >
                                    <span class="material-symbols-outlined text-base text-orange-300">save</span>
                                    <span>Simpan Perubahan Profil</span>
                                </button>
                            </div>
                        </div>
                    </form>
                @elseif ($tab === 'aktivitas')
                    <div class="rounded-3xl bg-white p-6 sm:p-8 shadow-soft space-y-6 animate-fade-up-delay">
                        @if ($role === 'wisatawan')
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <h2 class="text-xl font-extrabold text-stone-900">Ringkasan Pesanan Terbaru</h2>
                                    <p class="mt-1 text-xs text-stone-500">Pantau status singkat reservasi Anda, atau buka halaman daftar lengkap untuk unggah bukti &amp; unduh E-Tiket.</p>
                                </div>
                                <a href="{{ route('wisatawan.booking.index') }}" class="inline-flex items-center gap-1.5 rounded-full bg-[#13391b] hover:bg-[#0e2c14] px-5 py-2.5 text-xs font-bold text-white transition-all duration-200 hover:-translate-y-0.5">
                                    <span>Buka Daftar Pesanan Lengkap</span>
                                    <span class="material-symbols-outlined text-sm">arrow_forward</span>
                                </a>
                            </div>

                            <div class="grid grid-cols-3 gap-2 sm:gap-4">
                                <div class="rounded-2xl bg-[#faf9f5] p-3 sm:p-5 transition-transform duration-200 hover:-translate-y-0.5">
                                    <p class="text-[10px] sm:text-[11px] font-bold uppercase text-stone-400">Total</p>
                                    <p class="mt-0.5 sm:mt-1 text-xl sm:text-3xl font-extrabold text-stone-900">{{ $activity['total_booking'] }}</p>
                                </div>
                                <div class="rounded-2xl bg-orange-50 p-3 sm:p-5 transition-transform duration-200 hover:-translate-y-0.5">
                                    <p class="text-[10px] sm:text-[11px] font-bold uppercase text-[#ea580c]">Berjalan</p>
                                    <p class="mt-0.5 sm:mt-1 text-xl sm:text-3xl font-extrabold text-[#ea580c]">{{ $activity['aktif_booking'] }}</p>
                                </div>
                                <div class="rounded-2xl bg-emerald-50 p-3 sm:p-5 transition-transform duration-200 hover:-translate-y-0.5">
                                    <p class="text-[10px] sm:text-[11px] font-bold uppercase text-[#13391b]">Selesai</p>
                                    <p class="mt-0.5 sm:mt-1 text-xl sm:text-3xl font-extrabold text-[#13391b]">{{ $activity['selesai_booking'] }}</p>
                                </div>
                            </div>

                            @if ($activity['recent_bookings']->isEmpty())
                                <div class="rounded-2xl bg-[#faf9f5] p-10 text-center">
                                    <span class="material-symbols-outlined text-4xl text-stone-400">luggage</span>
                                    <p class="mt-2 text-sm font-extrabold text-stone-800">Belum Ada Riwayat Pemesanan</p>
                                    <p class="mt-1 text-xs text-stone-500">Yuk mulai eksplorasi homestay dan paket wisata desa mitra kami!</p>
                                    <a href="{{ route('homestay.index') }}" class="mt-4 inline-flex items-center gap-1.5 rounded-full bg-[#13391b] px-5 py-2.5 text-xs font-bold text-white">
                                        <span class="material-symbols-outlined text-sm">travel_explore</span>
                                        <span>Jelajahi Homestay</span>
                                    </a>
                                </div>
                            @else
                                <div class="space-y-3">
                                    @foreach ($activity['recent_bookings'] as $item)
                                        <div class="rounded-2xl bg-[#faf9f5] p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 transition-all duration-200 hover:bg-stone-100/70 hover:-translate-y-0.5">
                                            <div>
                                                <div class="flex items-center gap-2">
                                                    <span class="text-xs font-mono font-bold text-stone-500">#{{ kode_tiket($item->id_booking) }}</span>
                                                    <x-badge :status="$item->status->value" />
                                                </div>
                                                <p class="mt-1 text-sm font-extrabold text-stone-900">{{ $item->kamar->homestay->nama_homestay }}</p>
                                                <p class="text-xs text-stone-500">{{ tanggal_id($item->tgl_checkin) }} – {{ tanggal_id($item->tgl_checkout) }}</p>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                @if (in_array($item->status->value, ['dikonfirmasi', 'selesai']))
                                                    <a href="{{ route('wisatawan.booking.ticket', $item) }}" class="inline-flex items-center gap-1 rounded-full bg-orange-50 hover:bg-orange-100 px-3.5 py-2 text-xs font-bold text-[#ea580c] transition">
                                                        <span class="material-symbols-outlined text-sm">qr_code_2</span>
                                                        <span>E-Tiket</span>
                                                    </a>
                                                @endif
                                                <a href="{{ route('wisatawan.booking.show', $item) }}" class="inline-flex items-center gap-1 rounded-full bg-[#13391b] hover:bg-[#0e2c14] px-4 py-2 text-xs font-bold text-white transition">
                                                    <span>Detail</span>
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        @elseif ($role === 'pemilik')
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <h2 class="text-xl font-extrabold text-stone-900">Ringkasan Pengelola Homestay</h2>
                                    <p class="mt-1 text-xs text-stone-500">Pintasan menuju pengelolaan kamar, paket wisata, dan reservasi tamu.</p>
                                </div>
                                <a href="{{ route('pemilik.dashboard') }}" class="inline-flex items-center gap-1.5 rounded-full bg-[#13391b] px-5 py-2.5 text-xs font-bold text-white">
                                    <span>Buka Ruang Kelola</span>
                                    <span class="material-symbols-outlined text-sm">arrow_forward</span>
                                </a>
                            </div>

                            <div class="grid grid-cols-3 gap-4">
                                <div class="rounded-2xl bg-[#faf9f5] p-5">
                                    <p class="text-[11px] font-bold uppercase text-stone-400">Unit Homestay</p>
                                    <p class="mt-1 text-2xl sm:text-3xl font-extrabold text-stone-900">{{ $activity['total_homestay'] }}</p>
                                </div>
                                <div class="rounded-2xl bg-[#faf9f5] p-5">
                                    <p class="text-[11px] font-bold uppercase text-stone-400">Total Reservasi</p>
                                    <p class="mt-1 text-2xl sm:text-3xl font-extrabold text-stone-900">{{ $activity['total_booking'] }}</p>
                                </div>
                                <div class="rounded-2xl bg-emerald-50 p-5">
                                    <p class="text-[11px] font-bold uppercase text-[#13391b]">Tamu Siap Datang</p>
                                    <p class="mt-1 text-2xl sm:text-3xl font-extrabold text-[#13391b]">{{ $activity['booking_dikonfirmasi'] }}</p>
                                </div>
                            </div>
                        @else
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <h2 class="text-xl font-extrabold text-stone-900">Ringkasan Tugas Admin Pokdarwis</h2>
                                    <p class="mt-1 text-xs text-stone-500">Pintasan verifikasi pembayaran, homestay mitra, dan pengelolaan Radar AR.</p>
                                </div>
                                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 rounded-full bg-[#13391b] px-5 py-2.5 text-xs font-bold text-white">
                                    <span>Buka Panel Pokdarwis</span>
                                    <span class="material-symbols-outlined text-sm">arrow_forward</span>
                                </a>
                            </div>

                            <div class="grid grid-cols-3 gap-4">
                                <div class="rounded-2xl bg-orange-50 p-5">
                                    <p class="text-[11px] font-bold uppercase text-[#ea580c]">Bukti Bayar Menunggu</p>
                                    <p class="mt-1 text-2xl sm:text-3xl font-extrabold text-[#ea580c]">{{ $activity['pembayaran_pending'] }}</p>
                                </div>
                                <div class="rounded-2xl bg-[#faf9f5] p-5">
                                    <p class="text-[11px] font-bold uppercase text-stone-400">Homestay Menunggu</p>
                                    <p class="mt-1 text-2xl sm:text-3xl font-extrabold text-stone-900">{{ $activity['homestay_pending'] }}</p>
                                </div>
                                <div class="rounded-2xl bg-emerald-50 p-5">
                                    <p class="text-[11px] font-bold uppercase text-[#13391b]">Total Pengguna</p>
                                    <p class="mt-1 text-2xl sm:text-3xl font-extrabold text-[#13391b]">{{ $activity['total_users'] }}</p>
                                </div>
                            </div>
                        @endif
                    </div>
                @elseif ($tab === 'keamanan')
                    <div class="grid gap-6 lg:grid-cols-[0.65fr_0.35fr] lg:items-start animate-fade-up-delay">
                        <div class="rounded-3xl bg-white p-6 sm:p-8 shadow-soft space-y-6">
                            <div>
                                <h2 class="text-xl font-extrabold text-stone-900">Keamanan &amp; Kata Sandi</h2>
                                <p class="mt-1 text-xs text-stone-500">Ubah kata sandi akun secara berkala untuk menjaga keamanan reservasi dan data pribadi Anda.</p>
                            </div>

                            <form method="POST" action="{{ route('profil.password') }}" class="space-y-4">
                                @csrf
                                @method('PATCH')

                                <x-form.input
                                    name="current_password"
                                    type="password"
                                    label="Kata Sandi Saat Ini"
                                    autocomplete="current-password"
                                    required
                                />

                                <div class="grid gap-4 sm:grid-cols-2">
                                    <x-form.input
                                        name="password"
                                        type="password"
                                        label="Kata Sandi Baru"
                                        hint="Minimal 8 karakter."
                                        autocomplete="new-password"
                                        required
                                    />

                                    <x-form.input
                                        name="password_confirmation"
                                        type="password"
                                        label="Konfirmasi Kata Sandi Baru"
                                        autocomplete="new-password"
                                        required
                                    />
                                </div>

                                <div class="flex justify-end pt-2">
                                    <button
                                        type="submit"
                                        class="inline-flex items-center gap-2 rounded-full bg-[#13391b] hover:bg-[#0e2c14] px-6 py-3 text-xs font-bold text-white shadow-sm transition-all duration-200 hover:-translate-y-0.5 cursor-pointer"
                                    >
                                        <span class="material-symbols-outlined text-base text-orange-300">lock_reset</span>
                                        <span>Perbarui Kata Sandi</span>
                                    </button>
                                </div>
                            </form>
                        </div>

                        <div class="rounded-3xl bg-white p-6 shadow-soft space-y-4">
                            <div class="flex items-center gap-3">
                                <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-red-50 text-red-600">
                                    <span class="material-symbols-outlined text-xl">logout</span>
                                </span>
                                <div>
                                    <p class="text-sm font-extrabold text-stone-900">Sesi Perangkat</p>
                                    <p class="text-[11px] text-stone-500">Akhiri sesi dengan aman</p>
                                </div>
                            </div>
                            <p class="text-xs text-stone-600 leading-relaxed">
                                Gunakan tombol ini jika Anda membuka akun di perangkat umum agar data reservasi tetap terlindungi.
                            </p>
                            <button
                                type="button"
                                @click="logoutModal = true"
                                class="w-full inline-flex items-center justify-center gap-2 rounded-full bg-red-600 hover:bg-red-700 px-5 py-2.5 text-xs font-bold text-white transition cursor-pointer"
                            >
                                <span class="material-symbols-outlined text-sm">logout</span>
                                <span>Keluar Akun</span>
                            </button>
                        </div>
                    </div>
                @else
                    <div class="rounded-3xl bg-white p-6 sm:p-8 shadow-soft space-y-6 animate-fade-up-delay">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <h2 class="text-xl font-extrabold text-stone-900">Pusat Informasi &amp; Bantuan Desa</h2>
                                <p class="mt-1 text-xs text-stone-500">Panduan ringkas memesan homestay, pembayaran resmi Pokdarwis, serta penggunaan Radar AR.</p>
                            </div>
                            <a href="{{ route('radar.index') }}" class="inline-flex items-center gap-1.5 rounded-full bg-orange-50 hover:bg-orange-100 px-4 py-2 text-xs font-bold text-[#ea580c] transition">
                                <span class="material-symbols-outlined text-base">radar</span>
                                <span>Buka Radar AR</span>
                            </a>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2 text-xs">
                            <div class="rounded-2xl bg-[#faf9f5] p-5 space-y-2 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-soft">
                                <div class="flex items-center gap-2 font-extrabold text-stone-900">
                                    <span class="material-symbols-outlined text-lg text-[#ea580c]">schedule</span>
                                    <span>Batas Waktu Bayar 12 Jam</span>
                                </div>
                                <p class="text-stone-600 leading-relaxed">
                                    Setelah membuat reservasi, kamar terkunci otomatis selama 12 jam. Jika belum ada bukti transfer yang diunggah, sistem otomatis melepaskan kamar kembali.
                                </p>
                            </div>

                            <div class="rounded-2xl bg-[#faf9f5] p-5 space-y-2 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-soft">
                                <div class="flex items-center gap-2 font-extrabold text-stone-900">
                                    <span class="material-symbols-outlined text-lg text-[#13391b]">qr_code_2</span>
                                    <span>E-Tiket &amp; Kode QR Instan</span>
                                </div>
                                <p class="text-stone-600 leading-relaxed">
                                    Begitu bukti transfer disahkan Admin Pokdarwis, E-Tiket langsung terbit. Tunjukkan kode HSG / QR ke pemilik homestay saat tiba untuk check-in.
                                </p>
                            </div>

                            <div class="rounded-2xl bg-[#faf9f5] p-5 space-y-2 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-soft">
                                <div class="flex items-center gap-2 font-extrabold text-stone-900">
                                    <span class="material-symbols-outlined text-lg text-[#ea580c]">radar</span>
                                    <span>Radar AR Banyumas &amp; Rute</span>
                                </div>
                                <p class="text-stone-600 leading-relaxed">
                                    Gunakan menu Radar AR untuk memantau arah mata angin kamera menuju penginapan/pos Pokdarwis atau membuka rute jalan Google Maps langsung.
                                </p>
                            </div>

                            <div class="rounded-2xl bg-[#faf9f5] p-5 space-y-2 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-soft">
                                <div class="flex items-center gap-2 font-extrabold text-stone-900">
                                    <span class="material-symbols-outlined text-lg text-[#13391b]">support_agent</span>
                                    <span>Sekretariat Pokdarwis Resmi</span>
                                </div>
                                <p class="text-stone-600 leading-relaxed">
                                    Butuh bantuan mendadak terkait kamar atau penjemputan dusun? Hubungi Pokdarwis via WhatsApp <strong>0812-2650-9910</strong> atau chat langsung tuan rumah homestay.
                                </p>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Modal Konfirmasi Keluar dari Halaman Profil -->
        <div
            x-show="logoutModal"
            x-cloak
            class="fixed inset-0 z-[100] flex items-center justify-center bg-black/45 p-4 backdrop-blur-xs"
            role="dialog"
            aria-modal="true"
        >
            <div @click.outside="logoutModal = false" class="w-full max-w-sm rounded-3xl bg-white p-6 shadow-lift text-center">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-red-50 text-red-600 mb-3">
                    <span class="material-symbols-outlined text-2xl">logout</span>
                </div>
                <h3 class="text-lg font-extrabold text-stone-900">Yakin Ingin Keluar?</h3>
                <p class="mt-1.5 text-xs text-stone-500">Sesi login Anda akan ditutup sampai Anda masuk kembali.</p>
                <div class="mt-5 grid grid-cols-2 gap-2.5">
                    <button type="button" @click="logoutModal = false" class="rounded-full bg-stone-100 hover:bg-stone-200 px-4 py-2.5 text-xs font-bold text-stone-700 cursor-pointer">Batal</button>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full rounded-full bg-red-600 hover:bg-red-700 px-4 py-2.5 text-xs font-bold text-white cursor-pointer">Ya, Keluar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
