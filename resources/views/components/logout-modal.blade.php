<div
    x-data="{ open: false }"
    @open-logout-modal.window="open = true"
    @keydown.escape.window="open = false"
    x-show="open"
    x-cloak
    class="fixed inset-0 z-[100] flex items-center justify-center p-4 overflow-y-auto"
    role="dialog"
    aria-modal="true"
    aria-labelledby="logout-modal-title"
>
    <!-- Backdrop Gelap Blur -->
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="open = false"
        class="fixed inset-0 bg-stone-900/60 backdrop-blur-sm"
        aria-hidden="true"
    ></div>

    <!-- Kartu Putih Modal di Tengah -->
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-95 translate-y-2"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
        x-transition:leave-end="opacity-0 scale-95 translate-y-2"
        @click.outside="open = false"
        class="relative w-full max-w-sm rounded-3xl bg-white p-6 sm:p-7 shadow-2xl border border-stone-200/90 text-center z-10 mx-auto"
    >
        <!-- Ikon Logout di Lingkaran Oranye Muda -->
        <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-orange-100 text-[#ea580c] shadow-inner">
            <span class="material-symbols-outlined text-2xl">logout</span>
        </div>

        <!-- Judul -->
        <h3 id="logout-modal-title" class="font-display text-xl font-extrabold text-stone-900">
            Keluar dari akun?
        </h3>

        <!-- Teks Deskripsi -->
        <p class="mt-2 text-xs sm:text-sm text-stone-500 leading-relaxed font-normal">
            Kamu akan keluar dari HomeStay Go. Pastikan semua pekerjaanmu sudah tersimpan.
        </p>

        <!-- Tombol Aksi: Batal & Ya, Keluar -->
        <div class="mt-6 flex items-center justify-center gap-3">
            <button
                type="button"
                @click="open = false"
                class="flex-1 rounded-full border border-stone-300 bg-white px-5 py-2.5 text-xs sm:text-sm font-bold text-stone-700 shadow-2xs hover:bg-stone-50 transition-colors cursor-pointer"
            >
                Batal
            </button>

            <!-- Form Logout Tersembunyi yang Mengirim POST ke route('logout') -->
            <form method="POST" action="{{ route('logout') }}" class="flex-1">
                @csrf
                <button
                    type="submit"
                    class="w-full rounded-full bg-[#13391b] hover:bg-[#0e2c14] px-5 py-2.5 text-xs sm:text-sm font-bold text-white shadow-xs transition-colors cursor-pointer"
                >
                    Ya, Keluar
                </button>
            </form>
        </div>
    </div>
</div>
