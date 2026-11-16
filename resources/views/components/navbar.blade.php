@php
    $user = auth()->user();
    $roleValue = $user?->role?->value;
    $workspaceRoute = match ($roleValue) {
        'admin' => 'admin.dashboard',
        'pemilik' => 'pemilik.dashboard',
        'wisatawan' => 'wisatawan.booking.index',
        default => null,
    };
    $workspaceLabel = match ($roleValue) {
        'admin' => 'Panel Admin Pokdarwis',
        'pemilik' => 'Kelola Homestay & Tamu',
        'wisatawan' => 'Pesanan & E-Tiket Saya',
        default => null,
    };
    $workspaceIcon = match ($roleValue) {
        'admin' => 'admin_panel_settings',
        'pemilik' => 'cottage',
        'wisatawan' => 'confirmation_number',
        default => 'person',
    };
    $roleBadge = match ($roleValue) {
        'admin' => 'Pokdarwis Admin',
        'pemilik' => 'Mitra Pemilik',
        'wisatawan' => 'Wisatawan',
        default => '',
    };
    $navItems = array_values(array_filter([
        [
            'label' => 'Beranda',
            'url' => route('home'),
            'active' => request()->routeIs('home'),
            'icon' => null,
            'iconColor' => '',
            'badge' => null,
        ],
        Route::has('homestay.index') ? [
            'label' => 'Jelajahi Homestay',
            'url' => route('homestay.index'),
            'active' => request()->routeIs('homestay.*'),
            'icon' => 'travel_explore',
            'iconColor' => 'text-[#13391b]',
            'badge' => null,
        ] : null,
        [
            'label' => 'Radar AR',
            'url' => route('radar.index'),
            'active' => request()->routeIs('radar.*'),
            'icon' => 'radar',
            'iconColor' => 'text-orange-600',
            'badge' => 'Baru',
        ],
        [
            'label' => 'Paket Wisata',
            'url' => route('paket.index'),
            'active' => request()->routeIs('paket.*'),
            'icon' => 'local_activity',
            'iconColor' => 'text-[#ea580c]',
            'badge' => null,
        ],
    ]));
@endphp

<!-- TOP NAVBAR -->
<header x-data="{ open: false, userMenu: false, logoutConfirm: false }" @keydown.escape.window="userMenu = false; logoutConfirm = false; open = false" {{ $attributes->merge(['class' => 'sticky top-0 z-50 bg-[#faf9f5]/95 backdrop-blur-md shadow-2xs']) }}>
    <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 h-14 sm:h-20 flex items-center justify-between gap-3 sm:gap-4">

        <!-- Logo Brand -->
        <a href="{{ route('home') }}" class="flex items-center gap-3 group focus:outline-none shrink-0">
            <x-logo />
        </a>

        <!-- Menu Links 4 Inti (Simpel, Bersih & Active State Seragam) -->
        <nav class="hidden md:flex items-center gap-1.5 text-sm font-semibold text-stone-700" aria-label="Navigasi Utama">
            @foreach ($navItems as $item)
                <a
                    href="{{ $item['url'] }}"
                    @if ($item['active']) aria-current="page" @endif
                    class="px-4 py-2 rounded-full transition-colors flex items-center gap-1.5 {{ $item['active'] ? 'bg-emerald-100/75 text-[#13391b] font-bold' : 'hover:text-[#13391b] hover:bg-emerald-50/60' }}"
                >
                    @if ($item['icon'])
                        <span class="material-symbols-outlined text-base {{ $item['iconColor'] }}">{{ $item['icon'] }}</span>
                    @endif
                    <span>{{ $item['label'] }}</span>
                    @if ($item['badge'])
                        <span class="px-1.5 py-0.5 rounded text-[9px] font-extrabold uppercase bg-orange-100 text-[#ea580c]">{{ $item['badge'] }}</span>
                    @endif
                </a>
            @endforeach
        </nav>

        <!-- Auth / User Account Dropdown Desktop -->
        <div class="hidden md:flex items-center gap-3">
            @guest
                <a href="{{ route('login') }}" class="text-sm font-semibold text-stone-700 hover:text-[#13391b] px-4 py-2 rounded-full transition-colors">
                    Masuk
                </a>
                <a href="{{ route('register') }}" class="bg-[#13391b] hover:bg-[#0e2c14] text-white text-sm font-bold px-5 py-2.5 rounded-full shadow-xs transition-all hover:shadow-sm">
                    Daftar Sekarang
                </a>
            @else
                <div class="relative">
                    <button
                        type="button"
                        @click="userMenu = !userMenu"
                        :aria-expanded="userMenu"
                        class="flex items-center gap-2.5 bg-white hover:bg-stone-50 pl-2 pr-3.5 py-1.5 rounded-full shadow-soft transition-all cursor-pointer"
                    >
                        @if ($user->avatarUrl())
                            <img
                                src="{{ $user->avatarUrl() }}"
                                alt="{{ $user->displayName() }}"
                                class="h-9 w-9 rounded-full object-cover shadow-2xs shrink-0"
                            >
                        @else
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#13391b] text-xs font-extrabold text-white">
                                {{ $user->initials() }}
                            </span>
                        @endif

                        <div class="leading-tight text-left max-w-[130px]">
                            <span class="block text-xs font-extrabold text-stone-900 truncate">{{ $user->displayName() }}</span>
                            <span class="block text-[10px] font-semibold text-emerald-700">{{ $roleBadge }}</span>
                        </div>

                        <span class="material-symbols-outlined text-base text-stone-400 transition-transform duration-200" :class="userMenu ? 'rotate-180' : ''">expand_more</span>
                    </button>

                    <!-- Dropdown Account Menu (Ringkas & Tidak Dobel) -->
                    <div
                        x-show="userMenu"
                        x-cloak
                        @click.outside="userMenu = false"
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 scale-100"
                        x-transition:leave-end="opacity-0 scale-95"
                        class="absolute right-0 mt-2.5 w-72 rounded-3xl bg-white p-3 shadow-lift z-50"
                    >
                        <!-- Header Mini Akun -->
                        <div class="flex items-center gap-3 rounded-2xl bg-[#faf9f5] p-3 mb-2">
                            @if ($user->avatarUrl())
                                <img src="{{ $user->avatarUrl() }}" alt="{{ $user->displayName() }}" class="h-10 w-10 rounded-full object-cover shrink-0">
                            @else
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#13391b] text-sm font-extrabold text-white">
                                    {{ $user->initials() }}
                                </span>
                            @endif
                            <div class="min-w-0">
                                <p class="text-xs font-extrabold text-stone-900 truncate">{{ $user->displayName() }}</p>
                                <p class="text-[11px] text-stone-500 truncate">{{ '@' . $user->username }} · {{ $roleBadge }}</p>
                            </div>
                        </div>

                        <div class="space-y-1">
                            @if ($workspaceRoute)
                                <a href="{{ route($workspaceRoute) }}" class="group flex items-center gap-3 rounded-2xl px-3.5 py-2.5 bg-emerald-50/80 hover:bg-emerald-100/90 transition">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-white text-[#ea580c] shadow-2xs group-hover:scale-105 transition-transform">
                                        <span class="material-symbols-outlined text-base">{{ $workspaceIcon }}</span>
                                    </span>
                                    <div class="min-w-0">
                                        <p class="text-xs font-extrabold text-[#13391b]">{{ $workspaceLabel }}</p>
                                        <p class="text-[10px] text-emerald-700/80 truncate">
                                            {{ $roleValue === 'wisatawan' ? 'Daftar booking, pembayaran & QR E-Tiket' : ($roleValue === 'pemilik' ? 'Kelola unit homestay & tamu masuk' : 'Verifikasi pembayaran & layanan desa') }}
                                        </p>
                                    </div>
                                </a>
                            @endif

                            <a href="{{ route('profil.show') }}" class="group flex items-center gap-3 rounded-2xl px-3.5 py-2.5 hover:bg-[#faf9f5] transition {{ request()->routeIs('profil.*') ? 'bg-[#faf9f5]' : '' }}">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-stone-100 text-stone-600 group-hover:bg-[#13391b] group-hover:text-white transition-colors">
                                    <span class="material-symbols-outlined text-base">manage_accounts</span>
                                </span>
                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-stone-800 group-hover:text-[#13391b]">Profil &amp; Pengaturan Akun</p>
                                    <p class="text-[10px] text-stone-500 truncate">Foto profil, biodata, sandi &amp; bantuan</p>
                                </div>
                            </a>
                        </div>

                        <div class="mt-2 pt-2 border-t border-stone-100">
                            <button
                                type="button"
                                @click="userMenu = false; logoutConfirm = true"
                                class="flex w-full items-center gap-3 rounded-2xl px-3.5 py-2.5 text-xs font-bold text-red-600 hover:bg-red-50 transition cursor-pointer"
                            >
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-red-50 text-red-600">
                                    <span class="material-symbols-outlined text-base">logout</span>
                                </span>
                                <span>Keluar Akun</span>
                            </button>
                        </div>
                    </div>
                </div>
            @endguest
        </div>

        <!-- Mobile Hamburger Button -->
        <button
            type="button"
            class="md:hidden inline-flex h-10 w-10 items-center justify-center rounded-xl bg-white text-stone-900 shadow-soft transition-colors hover:bg-stone-50 cursor-pointer"
            @click="open = !open"
            :aria-expanded="open"
            aria-label="Buka Menu"
        >
            <span class="material-symbols-outlined text-xl" x-text="open ? 'close' : 'menu'">menu</span>
        </button>
    </div>

    <!-- Mobile Drawer Menu -->
    <div
        id="mobile-menu"
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0 -translate-y-2"
        class="bg-[#faf9f5] px-4 pb-5 pt-3 md:hidden shadow-lift max-h-[calc(100dvh-3.5rem)] overflow-y-auto"
    >
        <nav class="flex flex-col gap-2">
            @foreach ($navItems as $item)
                <a
                    href="{{ $item['url'] }}"
                    @if ($item['active']) aria-current="page" @endif
                    class="px-3.5 py-2.5 rounded-2xl text-sm font-bold flex items-center gap-2 transition {{ $item['active'] ? 'bg-emerald-100/75 text-[#13391b]' : 'text-stone-700 hover:bg-stone-100' }}"
                >
                    @if ($item['icon'])
                        <span class="material-symbols-outlined text-base {{ $item['iconColor'] }}">{{ $item['icon'] }}</span>
                    @endif
                    <span>{{ $item['label'] }}</span>
                    @if ($item['badge'])
                        <span class="ml-auto px-1.5 py-0.5 rounded text-[9px] font-extrabold uppercase bg-orange-100 text-[#ea580c]">{{ $item['badge'] }}</span>
                    @endif
                </a>
            @endforeach

            @auth
                <div class="mt-3 pt-3 border-t border-stone-200/80 space-y-2">
                    <a href="{{ route('profil.show') }}" class="flex items-center gap-3 rounded-2xl bg-white p-3 shadow-2xs">
                        @if ($user->avatarUrl())
                            <img src="{{ $user->avatarUrl() }}" alt="{{ $user->displayName() }}" class="h-10 w-10 rounded-full object-cover shrink-0">
                        @else
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#13391b] text-xs font-extrabold text-white">
                                {{ $user->initials() }}
                            </span>
                        @endif
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-extrabold text-stone-900 truncate">{{ $user->displayName() }}</p>
                            <p class="text-xs font-semibold text-emerald-700">{{ $roleBadge }} · Buka Profil</p>
                        </div>
                    </a>

                    @if ($workspaceRoute)
                        <a href="{{ route($workspaceRoute) }}" class="px-4 py-2.5 rounded-2xl text-sm font-bold text-[#13391b] bg-emerald-50 flex items-center gap-2">
                            <span class="material-symbols-outlined text-base text-[#ea580c]">{{ $workspaceIcon }}</span>
                            <span>{{ $workspaceLabel }}</span>
                        </a>
                    @endif

                    <button
                        type="button"
                        @click="open = false; logoutConfirm = true"
                        class="w-full flex items-center justify-center gap-2 bg-red-50 text-red-600 px-4 py-2.5 rounded-2xl text-xs font-bold hover:bg-red-100 cursor-pointer"
                    >
                        <span class="material-symbols-outlined text-base">logout</span>
                        <span>Keluar Akun</span>
                    </button>
                </div>
            @else
                <div class="mt-4 pt-4 grid grid-cols-2 gap-3">
                    <a href="{{ route('login') }}" class="text-center py-2.5 rounded-full bg-white text-stone-800 text-sm font-bold shadow-2xs">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="text-center py-2.5 rounded-full bg-[#13391b] text-white text-sm font-bold shadow-xs">
                        Daftar
                    </a>
                </div>
            @endguest
        </nav>
    </div>

    <!-- Modal Konfirmasi Keluar (Anti Salah Pencet Logout) -->
    @auth
        <div
            x-show="logoutConfirm"
            x-cloak
            class="fixed inset-0 z-[100] flex items-center justify-center bg-black/45 p-4 backdrop-blur-xs"
            role="dialog"
            aria-modal="true"
            aria-labelledby="logout-modal-title"
        >
            <div @click.outside="logoutConfirm = false" class="w-full max-w-sm rounded-3xl bg-white p-6 shadow-lift text-center">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-red-50 text-red-600 mb-3">
                    <span class="material-symbols-outlined text-2xl">logout</span>
                </div>
                <h2 id="logout-modal-title" class="text-lg font-extrabold text-stone-900">Keluar dari Akun?</h2>
                <p class="mt-1.5 text-xs text-stone-500 leading-relaxed">
                    Anda akan keluar dari sesi <strong>{{ $user->displayName() }}</strong>. Untuk melihat E-Tiket atau mengelola pesanan, Anda perlu masuk kembali.
                </p>

                <div class="mt-5 grid grid-cols-2 gap-2.5">
                    <button
                        type="button"
                        @click="logoutConfirm = false"
                        class="rounded-full bg-stone-100 hover:bg-stone-200 px-4 py-2.5 text-xs font-bold text-stone-700 transition cursor-pointer"
                    >
                        Batal
                    </button>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            type="submit"
                            class="w-full rounded-full bg-red-600 hover:bg-red-700 px-4 py-2.5 text-xs font-bold text-white shadow-xs transition cursor-pointer"
                        >
                            Ya, Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endauth
</header>
