@php
    $navLinks = $navLinks ?? [
        '#beranda' => 'Home',
        '#cerita'  => 'Cerita',
        '#tim'     => 'Tim',
        '#menu'    => 'Menu',
        '#galeri'  => 'Galeri',
        '#kontak'  => 'Kontak',
    ];
    $tagline = $tagline ?? 'Kedai Kopi & Ruang Cerita';
@endphp

<header id="site-header" class="fixed top-0 inset-x-0 z-50 bg-charcoal/85 backdrop-blur-md border-b border-white/10 transition-all duration-300">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 sm:h-20 items-center justify-between gap-4">
            <!-- Kiri: Logo Mitetaki -->
            <a href="#beranda" class="flex items-center gap-3 shrink-0 group">
                <img
                    src="{{ asset('logo-mitetaki.jpg') }}"
                    alt="Logo Mitetaki"
                    data-fallback="{{ asset('galeri/mitetaki.png') }}"
                    onerror="if(!this.dataset.fb){this.dataset.fb='1';this.src=this.dataset.fallback;}"
                    class="h-10 w-10 sm:h-11 sm:w-11 rounded-full object-cover bg-charcoal ring-2 ring-amber-400/80 shadow-md transition-transform group-hover:scale-105"
                >
                <span class="flex flex-col leading-tight">
                    <span class="font-display text-xl sm:text-2xl font-bold tracking-tight text-white">Mitetaki</span>
                    <span class="font-script text-sm sm:text-base text-amber-400">{{ $tagline }}</span>
                </span>
            </a>

            <!-- Tengah: Link navigasi (tampil di layar sedang/besar) -->
            <nav class="hidden md:flex items-center gap-1">
                @foreach ($navLinks as $href => $label)
                    <a href="{{ $href }}" class="px-3.5 py-2 text-sm font-medium text-cream/85 hover:text-amber-400 transition-colors rounded-full hover:bg-amber-500/10">
                        {{ $label }}
                    </a>
                @endforeach
            </nav>

            <!-- Kanan: Tombol tema, Lihat Menu, dan tombol menu HP -->
            <div class="flex items-center gap-2 shrink-0">
                <button id="theme-toggle" type="button" class="flex h-10 w-10 items-center justify-center rounded-full text-cream hover:bg-amber-500/10 transition-colors" aria-label="Ganti tema terang atau gelap">
                    <span id="icon-sun" class="text-amber-400">☀</span>
                    <span id="icon-moon" class="hidden">🌙</span>
                </button>

                <a href="#menu" class="hidden sm:inline-flex items-center rounded-full bg-amber-500 px-5 py-2.5 text-sm font-semibold text-charcoal shadow-md hover:bg-amber-400 transition-all">
                    Lihat Menu
                </a>

                <button id="mobile-menu-btn" type="button" class="md:hidden flex h-10 w-10 items-center justify-center rounded-full text-cream hover:bg-amber-500/10" aria-label="Buka menu navigasi" aria-expanded="false">
                    <span id="mobile-menu-open">☰</span>
                    <span id="mobile-menu-close" class="hidden">✕</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Dropdown menu untuk layar HP -->
    <div id="mobile-menu" class="hidden md:hidden border-t border-coffee/10 dark:border-cream/10 bg-beige/95 dark:bg-charcoal/95 backdrop-blur-md">
        <nav class="mx-auto max-w-7xl px-4 py-4 flex flex-col gap-1">
            @foreach ($navLinks as $href => $label)
                <a href="{{ $href }}" class="mobile-nav-link px-4 py-3 text-base font-medium hover:text-amber-600 dark:hover:text-amber-400 hover:bg-amber-500/10 rounded-xl transition-colors">
                    {{ $label }}
                </a>
            @endforeach
            <a href="#menu" class="mt-2 inline-flex items-center justify-center rounded-xl bg-amber-500 px-5 py-3 text-base font-semibold text-charcoal">
                Lihat Menu Hari Ini
            </a>
        </nav>
    </div>
</header>