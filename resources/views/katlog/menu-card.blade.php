@props(['item'])

@php
    $fallback = asset('galeri/mitetaki.png');
    $isAvailable = !empty($item['available']);
    $rawPrice = isset($item['price']) ? (int) $item['price'] : 0;
    $priceFormatted = $item['price_fmt'] ?? ('Rp ' . number_format($rawPrice, 0, ',', '.'));
    $imgSrc = !empty($item['img']) ? $item['img'] : $fallback;
@endphp

<article
    class="menu-card group flex flex-col justify-between overflow-hidden rounded-3xl border border-sand dark:border-coffee-darker bg-ivory dark:bg-coffee-dark shadow-sm transition-all duration-300 {{ $isAvailable ? 'hover:border-amber-500/50 hover:-translate-y-1 hover:shadow-lg' : 'opacity-80' }}"
    data-id="{{ $item['id'] ?? '' }}"
    data-name="{{ $item['name'] ?? 'Menu Mitetaki' }}"
    data-category="{{ $item['category'] ?? 'Kopi' }}"
    data-price="{{ $rawPrice }}"
    data-price-fmt="{{ $priceFormatted }}"
    data-desc="{{ $item['desc'] ?? '' }}"
    data-img="{{ $imgSrc }}"
    data-available="{{ $isAvailable ? '1' : '0' }}"
>
    <div>
        <div role="button" tabindex="0" class="open-menu-detail w-full text-left cursor-pointer focus:outline-none">
            <div class="relative aspect-[4/3] w-full overflow-hidden bg-coffee-darker">
                <img
                    src="{{ $imgSrc }}"
                    alt="{{ $item['name'] ?? 'Menu Mitetaki' }}"
                    data-fallback="{{ $fallback }}"
                    onerror="if(!this.dataset.fb){this.dataset.fb='1';this.src=this.dataset.fallback;}"
                    class="h-full w-full object-cover transition-transform duration-500 {{ $isAvailable ? 'group-hover:scale-105' : 'grayscale' }}"
                    loading="lazy"
                >
                <span class="absolute top-3 left-3 rounded-full bg-black/65 px-2.5 py-1 text-[11px] font-medium text-cream">
                    {{ $item['category'] ?? 'Kopi' }}
                </span>

                @if (! $isAvailable)
                    <span class="absolute top-3 right-3 rounded-full bg-rose-600 px-2.5 py-1 text-[11px] font-bold text-white">
                        Habis
                    </span>
                @elseif (! empty($item['badge']))
                    <span class="absolute top-3 right-3 rounded-full bg-amber-500 px-2.5 py-1 text-[11px] font-bold text-charcoal">
                        {{ $item['badge'] }}
                    </span>
                @endif
            </div>

            <div class="p-4 sm:p-5 pb-3">
                <h3 class="font-display text-base sm:text-lg font-bold leading-snug">
                    {{ $item['name'] ?? 'Menu Mitetaki' }}
                </h3>

                @if (! empty($item['desc']))
                    <p class="mt-1.5 text-xs text-coffee/65 dark:text-cream/65 line-clamp-2">
                        {{ $item['desc'] }}
                    </p>
                @endif

                <div class="mt-3 pt-2.5 border-t border-sand/60 dark:border-coffee-darker flex items-center justify-between">
                    <span class="font-bold text-sm sm:text-base text-amber-600 dark:text-amber-400">
                        {{ $priceFormatted }}
                    </span>
                    <span class="text-[11px] text-coffee/55 dark:text-cream/55">Detail</span>
                </div>
            </div>
        </div>
    </div>

    <div class="px-4 pb-4 sm:px-5 sm:pb-5 pt-1">
        @if ($isAvailable)
            <button type="button" class="add-estimate-btn w-full inline-flex items-center justify-center rounded-2xl bg-amber-500 hover:bg-amber-400 px-4 py-2.5 text-xs sm:text-sm font-bold text-charcoal transition-all">
                + Catat
            </button>
        @else
            <button type="button" disabled class="w-full inline-flex items-center justify-center rounded-2xl border border-sand dark:border-coffee-darker bg-sand/50 dark:bg-coffee-darker/60 px-4 py-2.5 text-xs sm:text-sm font-semibold text-coffee/45 dark:text-cream/40 cursor-not-allowed">
                Habis
            </button>
        @endif
    </div>
</article>