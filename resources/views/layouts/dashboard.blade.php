@extends('layouts.app')

@section('content')
    <div class="relative overflow-hidden bg-[#faf9f5] min-h-screen">
        <!-- Atmospheric Workspace Hero Banner (Seragam dengan Halaman Publik & Profil) -->
        <section class="relative overflow-hidden bg-[#0e2a14] pt-6 pb-12 sm:pt-11 sm:pb-20 text-white">
            <img
                src="@yield('hero_image', 'https://images.unsplash.com/photo-1587061949409-02df41d5e562?auto=format&fit=crop&w=1800&q=80')"
                alt="Suasana desa wisata HomeStay Go"
                class="animate-hero-kenburns absolute inset-0 h-full w-full object-cover opacity-40"
            >
            <div class="absolute inset-0 bg-gradient-to-r from-[#0d2712]/90 via-[#13391b]/75 to-[#0e2a14]/70"></div>
            <div class="absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-[#faf9f5]/20 to-transparent"></div>

            <div class="relative z-10 mx-auto max-w-7xl px-3 sm:px-6 lg:px-8 animate-fade-up">
                <div class="flex flex-col gap-3.5 sm:gap-5 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 sm:px-3.5 sm:py-1.5 rounded-full bg-white/15 backdrop-blur-xs text-orange-300 text-[10px] sm:text-xs font-bold uppercase tracking-wider mb-2 sm:mb-3">
                            <span class="material-symbols-outlined text-xs sm:text-sm">shield_person</span>
                            <span>Ruang Kerja {{ ucfirst(auth()->user()->role->value) }}</span>
                        </span>
                        <h1 class="text-xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight text-white">@yield('page_title', 'Dashboard')</h1>
                        @hasSection('page_description')
                            <p class="mt-1.5 sm:mt-2 max-w-2xl text-xs sm:text-sm text-emerald-100/85 leading-relaxed">@yield('page_description')</p>
                        @endif
                    </div>
                    @hasSection('page_actions')
                        <div class="flex flex-wrap gap-2 sm:gap-2.5 shrink-0">@yield('page_actions')</div>
                    @endif
                </div>
            </div>
        </section>

        <!-- Low-Opacity Scenic Canvas Backdrop + Floating Navigation -->
        <div class="relative">
            <div class="pointer-events-none absolute inset-0 z-0 overflow-hidden">
                <img
                    src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1800&q=80"
                    alt=""
                    aria-hidden="true"
                    class="h-full w-full object-cover opacity-[0.06]"
                >
                <div class="absolute inset-0 bg-gradient-to-b from-[#faf9f5]/45 via-[#faf9f5]/75 to-[#faf9f5]"></div>
            </div>

            <div class="relative z-10 mx-auto max-w-7xl px-3 pb-12 sm:px-6 lg:px-8 sm:pb-16">
                <div class="-mt-6 sm:-mt-7 animate-fade-up">
                    <x-dashboard-nav />
                </div>

                <div class="mt-5 sm:mt-7 space-y-4 sm:space-y-6 animate-fade-up-delay">
                    @include('partials.flash')
                    @yield('dashboard')
                </div>
            </div>
        </div>
    </div>
@endsection
