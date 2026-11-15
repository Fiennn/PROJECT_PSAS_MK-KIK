@php
    $role = auth()->user()->role->value;
    $links = match ($role) {
        'wisatawan' => [
            ['route' => 'wisatawan.dashboard', 'label' => 'Ringkasan Perjalanan', 'active' => 'wisatawan.dashboard', 'icon' => 'insights'],
            ['route' => 'wisatawan.booking.index', 'label' => 'Pesanan & E-Tiket', 'active' => 'wisatawan.booking.*', 'icon' => 'confirmation_number'],
        ],
        'pemilik' => [
            ['route' => 'pemilik.dashboard', 'label' => 'Ringkasan', 'active' => 'pemilik.dashboard', 'icon' => 'dashboard'],
            ['route' => 'pemilik.homestay.index', 'label' => 'Homestay Saya', 'active' => 'pemilik.homestay.*', 'icon' => 'cottage'],
            ['route' => 'pemilik.booking.index', 'label' => 'Booking Masuk', 'active' => 'pemilik.booking.*', 'icon' => 'inbox'],
            ['route' => 'pemilik.pendapatan', 'label' => 'Pendapatan', 'active' => 'pemilik.pendapatan', 'icon' => 'payments'],
        ],
        'admin' => [
            ['route' => 'admin.dashboard', 'label' => 'Ringkasan', 'active' => 'admin.dashboard', 'icon' => 'dashboard'],
            ['route' => 'admin.users.index', 'label' => 'Pengguna', 'active' => 'admin.users.*', 'icon' => 'manage_accounts'],
            ['route' => 'admin.homestay.index', 'label' => 'Kelola Homestay', 'active' => 'admin.homestay.*', 'icon' => 'cottage'],
            ['route' => 'admin.radar.index', 'label' => 'Radar AR', 'active' => 'admin.radar.*', 'icon' => 'radar'],
            ['route' => 'admin.pembayaran.index', 'label' => 'Pembayaran', 'active' => 'admin.pembayaran.*', 'icon' => 'account_balance_wallet'],
            ['route' => 'admin.fasilitas.index', 'label' => 'Fasilitas', 'active' => 'admin.fasilitas.*', 'icon' => 'list_alt'],
            ['route' => 'admin.laporan.booking', 'label' => 'Laporan', 'active' => 'admin.laporan.*', 'icon' => 'analytics'],
        ],
        default => [],
    };
@endphp

<nav class="no-print -mx-4 overflow-x-auto px-4 pb-1 sm:mx-0 sm:px-0 no-scrollbar" aria-label="Navigasi ruang kerja">
    <div class="inline-flex min-w-max items-center gap-1.5 rounded-3xl bg-white/95 backdrop-blur-md p-2 shadow-lift">
        @foreach ($links as $link)
            @if (Route::has($link['route']))
                @php $isActive = request()->routeIs($link['active']); @endphp
                <a
                    href="{{ route($link['route']) }}"
                    @if ($isActive) aria-current="page" @endif
                    class="inline-flex items-center gap-2 whitespace-nowrap rounded-2xl px-4 py-2.5 text-xs font-bold transition-all duration-200 {{ $isActive ? 'bg-[#13391b] text-white shadow-xs' : 'text-stone-600 hover:text-[#13391b] hover:bg-[#faf9f5]' }}"
                >
                    <span class="material-symbols-outlined text-base {{ $isActive ? 'text-orange-300' : 'text-stone-400' }}">{{ $link['icon'] }}</span>
                    <span>{{ $link['label'] }}</span>
                </a>
            @endif
        @endforeach
    </div>
</nav>
