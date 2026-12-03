@props(['type' => 'info'])

@php
    $styles = [
        'success' => ['bg-emerald-50/90 border-emerald-200 text-[#13391b]', 'text-emerald-700', 'check_circle', 'Pesan berhasil'],
        'error' => ['bg-red-50/90 border-red-200 text-red-900', 'text-red-600', 'error', 'Pesan kesalahan'],
        'warning' => ['bg-amber-50/90 border-amber-200 text-amber-950', 'text-amber-700', 'warning', 'Peringatan'],
        'info' => ['bg-sky-50/90 border-sky-200 text-sky-900', 'text-sky-600', 'info', 'Informasi'],
    ];
    [$box, $iconColor, $iconName, $ariaLabel] = $styles[$type] ?? $styles['info'];
@endphp

<div
    x-data="{ show: true }"
    x-show="show"
    role="{{ $type === 'error' ? 'alert' : 'status' }}"
    aria-label="{{ $ariaLabel }}"
    {{ $attributes->merge(['class' => "flex items-center gap-3 rounded-2xl border px-4 py-3 text-sm shadow-xs $box transition-all"]) }}
>
    <span class="material-symbols-outlined text-lg shrink-0 {{ $iconColor }}">{{ $iconName }}</span>
    <div class="flex-1 font-semibold leading-relaxed">{{ $slot }}</div>
    <button type="button" class="rounded-full p-1 opacity-60 transition hover:bg-black/5 hover:opacity-100 cursor-pointer" @click="show = false" aria-label="Tutup pesan">
        <span class="material-symbols-outlined text-base">close</span>
    </button>
</div>
