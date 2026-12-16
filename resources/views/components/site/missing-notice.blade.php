{{--
    Usage: <x-site.missing-notice type="photo" label="Foto Fasilitas" reason="…" />
    type: photo | content | data
--}}
@props([
    'type'   => 'photo',
    'label'  => 'Konten',
    'reason' => null,
])

@php
    $icon = match($type) {
        'photo'   => 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z',
        'data'    => 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
        default   => 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
    };
@endphp

<div class="flex flex-col items-center justify-center gap-2 rounded-lg border border-dashed border-amber-300 bg-amber-50 p-5 text-center text-sm text-amber-700">
    <svg class="h-7 w-7 text-amber-400 shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}" />
    </svg>
    <span class="font-semibold">{{ $label }}</span>
    @if($reason)
        <span class="text-xs text-amber-600">{{ $reason }}</span>
    @else
        <span class="text-xs text-amber-600">Foto/konten belum tersedia dari sumber resmi.</span>
    @endif
</div>
