@php
    $homestayData = $homestay ?? null;
@endphp

<div class="rounded-3xl bg-white p-6 sm:p-8 shadow-soft">
    <div class="flex items-start gap-3 mb-6">
        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-emerald-50 text-[#13391b]">
            <span class="material-symbols-outlined text-lg">account_balance_wallet</span>
        </span>
        <div>
            <h2 class="text-lg font-extrabold text-stone-900">Rekening & E-Wallet Penerima Pembayaran</h2>
            <p class="text-xs text-stone-500 mt-0.5">
                Opsional. Jika diisi, instruksi transfer pada halaman reservasi wisatawan akan langsung mengarah ke rekening homestay Anda. Jika kosong, sistem memakai rekening resmi Pokdarwis.
            </p>
        </div>
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <x-form.input
            name="nama_bank"
            label="Nama Bank"
            :value="$homestayData?->nama_bank"
            placeholder="Contoh: Bank BRI / Bank Jateng / Mandiri"
        />

        <x-form.input
            name="nomor_rekening"
            label="Nomor Rekening"
            :value="$homestayData?->nomor_rekening"
            placeholder="Contoh: 0077-01-023456-53-8"
        />

        <x-form.input
            name="atas_nama_rekening"
            label="Atas Nama Pemilik Rekening"
            :value="$homestayData?->atas_nama_rekening"
            placeholder="Contoh: Wayan Sutarja"
        />

        <x-form.input
            name="nomor_ewallet"
            label="Nomor E-Wallet / QRIS (DANA, OVO, GoPay)"
            :value="$homestayData?->nomor_ewallet"
            placeholder="Contoh: 0812-3456-7890 (DANA)"
        />
    </div>
</div>
