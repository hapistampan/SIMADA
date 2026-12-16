{{--
    Usage: <x-site.page-header title="…" subtitle="…" :breadcrumbs="[['label'=>'Home','url'=>'/'],…]" />
--}}
@props([
    'title'       => '',
    'subtitle'    => null,
    'breadcrumbs' => [],
    'dark'        => true,
])

<section class="{{ $dark ? 'bg-navy-900' : 'bg-ivory-200' }} pt-32 pb-14">
    <div class="container mx-auto max-w-6xl px-4 md:px-8">
        {{-- Breadcrumbs --}}
        @if(count($breadcrumbs))
            <nav class="mb-4 flex flex-wrap items-center gap-1.5 text-xs {{ $dark ? 'text-navy-700/70' : 'text-site-muted' }}"
                 aria-label="Breadcrumb">
                @foreach($breadcrumbs as $i => $crumb)
                    @if(!$loop->last)
                        <a href="{{ $crumb['url'] ?? '#' }}"
                           class="{{ $dark ? 'text-gold-600 hover:text-gold-700' : 'text-site-body hover:text-navy-900' }} transition-colors">
                            {{ $crumb['label'] }}
                        </a>
                        <span class="{{ $dark ? 'text-navy-700/40' : 'text-site-muted/60' }}">›</span>
                    @else
                        <span class="{{ $dark ? 'text-ivory-100' : 'text-site-text' }} font-medium">{{ $crumb['label'] }}</span>
                    @endif
                @endforeach
            </nav>
        @endif

        <h1 class="font-editorial text-3xl md:text-5xl font-bold {{ $dark ? 'text-white' : 'text-navy-900' }} leading-tight">
            {{ $title }}
        </h1>
        @if($subtitle)
            <p class="mt-4 max-w-2xl text-base md:text-lg {{ $dark ? 'text-ivory-200/80' : 'text-site-body' }} leading-relaxed">
                {{ $subtitle }}
            </p>
        @endif
    </div>
</section>
