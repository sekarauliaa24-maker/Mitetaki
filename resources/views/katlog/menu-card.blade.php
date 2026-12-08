@props(['item', 'featured' => false])

@php
    $img       = $item['img'] ?? asset('mitetaki.jpg');
    $name      = $item['name'] ?? 'Menu Mitetaki';
    $category  = $item['category'] ?? 'Kopi';
    $priceFmt  = $item['price_fmt'] ?? ('Rp ' . number_format((int) ($item['price'] ?? 0), 0, ',', '.'));
    $badge     = trim((string) ($item['badge'] ?? ''));
    $desc      = trim((string) ($item['desc'] ?? ''));
    $available = array_key_exists('available', $item) ? (bool) $item['available'] : true;
@endphp

<article class="group flex flex-col overflow-hidden rounded-3xl border {{ $featured ? 'border-amber-500/45 shadow-lg' : 'border-sand dark:border-coffee-darker hover:border-amber-500/40' }} bg-ivory dark:bg-coffee-dark transition-all duration-300 hover:-translate-y-0.5 {{ $available ? '' : 'opacity-80' }}">
    <!-- Gambar Menu -->
    <div class="relative aspect-[4/3] w-full overflow-hidden bg-coffee-darker">
        <img
            src="{{ $img }}"
            alt="{{ $name }}"
            class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105 {{ $available ? '' : 'grayscale' }}"
            loading="lazy"
        >
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/55 via-transparent to-transparent"></div>

        <!-- Badge atas kiri & status ketersediaan atas kanan -->
        <div class="absolute top-3 inset-x-3 flex items-center justify-between gap-2">
            @if ($badge !== '')
                <span class="inline-flex items-center rounded-full bg-amber-500 px-3 py-1 text-xs font-semibold text-charcoal shadow">
                    {{ $badge }}
                </span>
            @else
                <span class="inline-flex items-center rounded-full bg-black/55 backdrop-blur-sm px-3 py-1 text-xs font-medium text-cream">
                    {{ $category }}
                </span>
            @endif

            @if (! $available)
                <span class="inline-flex items-center rounded-full bg-red-600/90 px-3 py-1 text-xs font-semibold text-white">
                    Habis
                </span>
            @endif
        </div>
    </div>

    <!-- Detail Menu -->
    <div class="flex flex-1 flex-col justify-between p-5">
        <div>
            <div class="flex items-start justify-between gap-3">
                <h4 class="font-display text-lg font-bold leading-snug text-coffee dark:text-cream">
                    {{ $name }}
                </h4>
                <span class="shrink-0 font-semibold text-sm sm:text-base text-amber-600 dark:text-amber-400">
                    {{ $priceFmt }}
                </span>
            </div>

            @if ($desc !== '')
                <p class="mt-2 text-sm text-coffee/70 dark:text-cream/70 leading-relaxed line-clamp-3">
                    {{ $desc }}
                </p>
            @else
                <p class="mt-2 text-sm italic text-coffee/50 dark:text-cream/50">
                    Disajikan segar di Kedai Mitetaki Ende.
                </p>
            @endif
        </div>

        <div class="mt-4 pt-3 border-t border-sand/70 dark:border-coffee-darker flex items-center justify-between text-xs">
            <span class="text-coffee/60 dark:text-cream/60">{{ $category }}</span>
            @if ($available)
                <span class="font-medium text-emerald-700 dark:text-emerald-400">Tersedia</span>
            @else
                <span class="font-medium text-red-600 dark:text-red-400">Sedang Kosong</span>
            @endif
        </div>
    </div>
</article>