{{--
    Usage: <x-site.section-title eyebrow="…" title="…" subtitle="…" align="center|left" />
--}}
@props([
    'eyebrow'  => null,
    'title'    => '',
    'subtitle' => null,
    'align'    => 'center',
])

@php
    $alignClass = match($align) {
        'left'  => 'text-left',
        'right' => 'text-right',
        default => 'text-center mx-auto',
    };
@endphp

<div class="max-w-2xl {{ $alignClass }} mb-10">
    @if($eyebrow)
        <p class="inline-block text-xs font-semibold tracking-[0.18em] uppercase text-gold-700 mb-3">
            {{ $eyebrow }}
        </p>
    @endif
    <h2 class="font-editorial text-3xl md:text-4xl font-bold text-navy-900 leading-tight">
        {!! $title !!}
    </h2>
    @if($subtitle)
        <p class="mt-4 text-site-body text-base md:text-lg leading-relaxed">
            {{ $subtitle }}
        </p>
    @endif
</div>
