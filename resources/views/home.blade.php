<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $KEDAI['nama'] ?? 'Mitetaki' }} — Kedai Kopi &amp; Ruang Cerita di Jantung Kota Ende</title>
    <meta name="description" content="Mitetaki adalah kedai kopi kecil di Jalan Masjid Raya, Ende, Flores. Tempat berkumpulnya anak muda, kopi Bajawa manual brew, dan malam-malam slow living dengan api unggun.">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;500;600;700;800;900&family=Caveat:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind Play CDN dengan custom config Mitetaki -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        // Light mode (Siang)
                        beige:    '#F5EFE6',
                        ivory:    '#FAF6F0',
                        coffee:   '#2A1F1A',
                        sand:     '#E8DFD3',
                        amber:    {
                            400: '#FBBF24',
                            500: '#F59E0B',
                            600: '#D97706',
                        },
                        // Dark mode (Malam)
                        charcoal: '#14100E',
                        'coffee-dark': '#1F1814',
                        'coffee-darker': '#2A201C',
                        cream:    '#F5EFE6',
                    },
                    fontFamily: {
                        sans:    ['Inter', 'system-ui', 'sans-serif'],
                        display: ['"Playfair Display"', 'Georgia', 'serif'],
                        script:  ['Caveat', 'cursive'],
                    },
                }
            }
        }
    </script>

    <!-- Custom Styles -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <style>
        html {
            scroll-behavior: smooth;
        }
        .carousel-slide {
            position: absolute;
            inset: 0;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            z-index: 1;
            transition: opacity 0.5s ease, visibility 0.5s ease;
        }
        .carousel-slide.active {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
            z-index: 5;
        }
        .text-warm-shadow {
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.55);
        }
        @keyframes scrollHint {
            0%, 100% { transform: scaleY(0.6); opacity: 0.4; }
            50% { transform: scaleY(1); opacity: 1; }
        }
        .scroll-hint {
            animation: scrollHint 1.8s ease-in-out infinite;
            transform-origin: top;
        }
    </style>

    <!-- Favicon (inline SVG) -->
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><circle cx='50' cy='50' r='45' fill='%23F59E0B'/><text x='50' y='68' font-size='50' text-anchor='middle' fill='%2314100E'>☕</text></svg>">
</head>
<body class="bg-beige dark:bg-charcoal text-coffee dark:text-cream transition-colors duration-300">

    <!-- ========== HEADER ========== -->
    <header id="site-header" class="fixed top-0 inset-x-0 z-50 bg-charcoal/85 backdrop-blur-md border-b border-white/10 transition-all duration-300">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 sm:h-20 items-center justify-between gap-4">
                <!-- Logo -->
                <a href="#beranda" class="flex items-center gap-3 shrink-0 group">
                    <img
                        src="{{ asset('mitetaki.jpg') }}"
                        alt="Logo Mitetaki"
                        class="h-10 w-10 sm:h-11 sm:w-11 rounded-full object-cover bg-charcoal ring-2 ring-amber-400/80 shadow-md transition-transform group-hover:scale-105"
                    >
                    <span class="flex flex-col leading-tight">
                        <span class="font-display text-xl sm:text-2xl font-bold tracking-tight text-white">Mitetaki</span>
                        <span class="font-script text-sm sm:text-base text-amber-400">{{ $KEDAI['tagline'] ?? 'ruang cerita' }}</span>
                    </span>
                </a>

                <!-- Desktop nav -->
                <nav class="hidden md:flex items-center gap-1">
                    @foreach ($NAV_ITEMS ?? [] as $href => $label)
                        <a href="{{ $href }}" class="px-3.5 py-2 text-sm font-medium text-cream/85 hover:text-amber-400 transition-colors rounded-full hover:bg-amber-500/10">{{ $label }}</a>
                    @endforeach
                </nav>

                <!-- Right actions -->
                <div class="flex items-center gap-2 shrink-0">
                    <button id="theme-toggle" type="button" class="theme-toggle flex h-10 w-10 items-center justify-center rounded-full text-cream hover:bg-amber-500/10 transition-colors" aria-label="Toggle theme">
                        <span id="icon-sun" class="theme-icon text-amber-400">{!! function_exists('icon') ? icon('sun', 'h-5 w-5') : '☀' !!}</span>
                        <span id="icon-moon" class="theme-icon hidden">{!! function_exists('icon') ? icon('moon', 'h-5 w-5') : '🌙' !!}</span>
                    </button>

                    <a href="#menu" class="hidden sm:inline-flex items-center rounded-full bg-amber-500 px-5 py-2.5 text-sm font-semibold text-charcoal shadow-md hover:bg-amber-400 transition-all">Lihat Menu</a>

                    <button id="mobile-menu-btn" type="button" class="md:hidden flex h-10 w-10 items-center justify-center rounded-full text-cream hover:bg-amber-500/10" aria-label="Buka menu navigasi" aria-expanded="false">
                        <span id="mobile-menu-open">{!! function_exists('icon') ? icon('menu', 'h-5 w-5') : '☰' !!}</span>
                        <span id="mobile-menu-close" class="hidden">{!! function_exists('icon') ? icon('x', 'h-5 w-5') : '✕' !!}</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile dropdown -->
        <div id="mobile-menu" class="hidden md:hidden border-t border-coffee/10 dark:border-cream/10 bg-beige/95 dark:bg-charcoal/95 backdrop-blur-md">
            <nav class="mx-auto max-w-7xl px-4 py-4 flex flex-col gap-1">
                @foreach ($NAV_ITEMS ?? [] as $href => $label)
                    <a href="{{ $href }}" class="mobile-nav-link px-4 py-3 text-base font-medium hover:text-amber-600 dark:hover:text-amber-400 hover:bg-amber-500/10 rounded-xl transition-colors">{{ $label }}</a>
                @endforeach
                <a href="#menu" class="mt-2 inline-flex items-center justify-center rounded-xl bg-amber-500 px-5 py-3 text-base font-semibold text-charcoal">Lihat Menu Hari Ini</a>
            </nav>
        </div>
    </header>

    <!-- ========== HERO CAROUSEL ========== -->
    <section id="beranda" class="relative min-h-[100svh] w-full overflow-hidden grain-overlay flex flex-col justify-between pt-20 sm:pt-24 pb-6">
        @foreach ($HERO_SLIDES ?? [] as $i => $slide)
            <div class="carousel-slide {{ $i === 0 ? 'active' : '' }}"
                 data-slide="{{ $i }}"
                 data-caption="{{ $slide['caption'] }}"
                 data-sub="{{ $slide['subcaption'] }}"
                 aria-hidden="{{ $i === 0 ? 'false' : 'true' }}">
                <img src="{{ $slide['img'] }}" alt="{{ $slide['alt'] }}"
                     class="h-full w-full object-cover" loading="{{ $i === 0 ? 'eager' : 'lazy' }}">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-black/50"></div>
                <div class="absolute inset-0 bg-gradient-to-r from-black/60 via-transparent to-transparent"></div>
            </div>
        @endforeach

        <!-- Content -->
        <div class="relative z-20 mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8 my-auto py-6">
            <div class="max-w-3xl">
                <div class="inline-flex items-center gap-2 rounded-full border border-white/25 bg-black/35 backdrop-blur-sm px-4 py-1.5 mb-4">
                    {!! function_exists('icon') ? icon('coffee', 'h-4 w-4 text-amber-400 shrink-0') : '' !!}
                    <span class="text-xs sm:text-sm font-medium text-white/95 tracking-wide">Sejak hari pertama di Ende — Kopi Bajawa &amp; Ruang Cerita</span>
                </div>

                <h1 id="hero-caption" class="hero-headline font-display text-5xl sm:text-7xl lg:text-8xl font-bold text-white text-warm-shadow leading-[0.95]">
                    {{ $HERO_SLIDES[0]['caption'] ?? 'Duduk & Bercerita' }}
                </h1>

                <p id="hero-subcaption" class="mt-4 max-w-xl text-lg sm:text-2xl text-cream text-warm-shadow font-light" style="color:#F5EFE6">
                    {{ $HERO_SLIDES[0]['subcaption'] ?? 'Kopi Bajawa manual brew dan ruang hangat di Jalan Masjid Raya, Ende.' }}
                </p>

                <p class="mt-3 font-script text-3xl sm:text-4xl text-amber-400 text-warm-shadow">&ldquo;{{ $KEDAI['slogan'] ?? '' }}&rdquo;</p>

                <div class="mt-7 flex flex-col sm:flex-row gap-3 sm:gap-4">
                    <a href="#menu" class="inline-flex items-center justify-center gap-2 rounded-full bg-amber-500 px-7 py-3.5 text-sm sm:text-base font-semibold text-charcoal shadow-lg shadow-amber-500/30 hover:bg-amber-400 hover:scale-105 transition-all">
                        {!! function_exists('icon') ? icon('coffee', 'h-5 w-5') : '' !!} Lihat Menu Hari Ini
                    </a>
                    <a href="{{ $KEDAI['maps_link'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 rounded-full border border-white/40 bg-white/10 backdrop-blur-sm px-7 py-3.5 text-sm sm:text-base font-semibold text-white hover:bg-white/20 transition-all">
                        {!! function_exists('icon') ? icon('map-pin', 'h-5 w-5') : '' !!} Petunjuk Arah
                    </a>
                </div>
            </div>
        </div>

        <!-- Bottom control bar -->
        <div class="relative z-20 mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between gap-4">
                <div class="flex items-center gap-2.5">
                    @foreach ($HERO_SLIDES ?? [] as $i => $s)
                        <button type="button" data-dot="{{ $i }}" aria-label="Pergi ke slide {{ $i + 1 }}"
                            class="h-1.5 rounded-full transition-all duration-300 {{ $i === 0 ? 'w-10 bg-amber-400' : 'w-5 bg-white/40 hover:bg-white/70' }}"></button>
                    @endforeach
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" data-go="-1" aria-label="Slide sebelumnya" class="flex h-11 w-11 items-center justify-center rounded-full border border-white/30 bg-white/10 backdrop-blur-sm text-white hover:bg-white/25 transition-all">
                        {!! function_exists('icon') ? icon('chevron-left', 'h-5 w-5') : '‹' !!}
                    </button>
                    <button type="button" data-go="1" aria-label="Slide berikutnya" class="flex h-11 w-11 items-center justify-center rounded-full border border-white/30 bg-white/10 backdrop-blur-sm text-white hover:bg-white/25 transition-all">
                        {!! function_exists('icon') ? icon('chevron-right', 'h-5 w-5') : '›' !!}
                    </button>
                </div>
            </div>
            <div id="hero-counter" class="mt-2 font-mono text-xs text-white/60 tracking-widest">01 / {{ str_pad(count($HERO_SLIDES ?? []), 2, '0', STR_PAD_LEFT) }} — Mitetaki Ende</div>
        </div>

        <div class="absolute bottom-3 left-1/2 -translate-x-1/2 z-20 hidden lg:flex flex-col items-center gap-1 text-white/50">
            <span class="text-[10px] tracking-[0.3em] uppercase">Scroll</span>
            <span class="scroll-hint h-7 w-px bg-gradient-to-b from-white/50 to-transparent"></span>
        </div>
    </section>

    <!-- ========== CERITA KAMI ========== -->
    <section id="cerita" class="relative min-h-[100svh] w-full flex items-center py-20 sm:py-24 grain-overlay">
        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-10 lg:gap-14 items-center">
                <!-- Image -->
                <div class="relative order-2 lg:order-1">
                    <div class="relative aspect-[4/5] sm:aspect-[5/6] w-full overflow-hidden rounded-3xl shadow-2xl bg-coffee-dark border border-sand/30 dark:border-coffee-darker">
                        <img
                            src="{{ asset('mitetaki.jpg') }}"
                            alt="Barista Mitetaki sedang menyeduh kopi manual brew"
                            class="block h-full w-full object-cover"
                            loading="lazy"
                        >
                        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/35 via-transparent to-transparent"></div>
                    </div>

                    <div class="absolute -bottom-5 -right-2 sm:-right-5 z-20 max-w-[15rem] rounded-2xl bg-ivory dark:bg-coffee-dark border border-sand dark:border-coffee-darker shadow-xl p-4">
                        <p class="font-script text-2xl text-amber-600 dark:text-amber-400 leading-tight">&ldquo;{{ $KEDAI['semboyan'] ?? '' }}&rdquo;</p>
                        <p class="mt-1 text-xs text-coffee/60 dark:text-cream/60">— semboyan Mitetaki</p>
                    </div>

                    <div class="pointer-events-none absolute -top-4 -left-4 h-20 w-20 rounded-full border-4 border-amber-500/30"></div>
                </div>

                <!-- Text -->
                <div class="order-1 lg:order-2">
                    <p class="font-script text-2xl sm:text-3xl text-amber-600 dark:text-amber-400 mb-1">Cerita Kami</p>
                    <h2 class="font-display text-3xl sm:text-5xl font-bold leading-tight tracking-tight">
                        Kenapa kami menamai ini <span class="text-amber-600 dark:text-amber-400">Mitetaki</span>?
                    </h2>

                    <div class="mt-4 space-y-3 text-base text-coffee/70 dark:text-cream/70 leading-relaxed">
                        <p><strong class="text-coffee dark:text-cream">Mitetaki</strong> dalam bahasa Ende berarti &ldquo;duduklah&rdquo; atau &ldquo;tempat duduk&rdquo;. Nama itu kami pilih bukan kebetulan — kedai kecil di Jalan Masjid Raya ini memang dirancang sebagai tempat untuk duduk, bukan sekadar mampir.</p>
                        <p>Berawal dari satu mesin kopi sederhana dan beberapa kursi bekas pada tahun {{ $KEDAI['sejak'] ?? '2022' }}, Mitetaki tumbuh menjadi wadah berkumpulnya anak muda Ende. Tempat di mana tugas kuliah dikerjakan, bisnis kecil direncanakan, lagu diasah, dan persahabatan ditenun — semua ditemani secangkir kopi Bajawa.</p>
                        <p>Kami percaya kedai kopi bukan cuma tentang kualitas biji (meski itu penting), tapi tentang ruang. Maka konsep kedai kami sengaja dibuat intim, hangat, dan tidak terburu-buru. Karena di Ende, yang paling berharga adalah waktu untuk saling mendengar.</p>
                    </div>

                    <div class="mt-6 grid sm:grid-cols-3 gap-3.5">
                        @foreach ($NILAI ?? [] as $n)
                            <div class="rounded-2xl border border-sand dark:border-coffee-darker bg-ivory dark:bg-coffee-dark p-4 hover:border-amber-500/40 hover:shadow-md transition-all">
                                <div class="text-amber-600 dark:text-amber-400 mb-1.5">{!! function_exists('icon') ? icon($n['icon'], 'h-5 w-5') : '' !!}</div>
                                <h3 class="font-display font-semibold text-sm">{{ $n['title'] }}</h3>
                                <p class="mt-1 text-xs text-coffee/60 dark:text-cream/60 leading-relaxed">{{ $n['desc'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== OWNER & TIM ========== -->
    <section id="tim" class="relative min-h-[100svh] w-full flex items-center py-20 sm:py-24 bg-sand/25 dark:bg-coffee-darker/25 grain-overlay">
        <div class="mx-auto w-full max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-7 sm:mb-8">
                <p class="font-script text-2xl sm:text-3xl text-amber-600 dark:text-amber-400 mb-1">Orang-Orang di Balik Mitetaki</p>
                <h2 class="font-display text-3xl sm:text-5xl font-bold tracking-tight">Owner &amp; Tim Mitetaki</h2>
                <p class="mt-2 text-coffee/70 dark:text-cream/70 text-sm sm:text-base">
                    Sosok anggota tim yang menjaga hangatnya seduhan serta ruang cerita di Mitetaki.
                </p>
            </div>

            <!-- Baris 1: 1 Owner tetap di tengah -->
            @if (! empty($OWNER_MITETAKI))
                <div class="max-w-sm mx-auto">
                    <article class="flex flex-col overflow-hidden rounded-3xl border border-amber-500/45 bg-ivory dark:bg-coffee-dark shadow-lg hover:border-amber-400 hover:-translate-y-0.5 transition-all duration-300">
                        <div class="h-40 sm:h-44 w-full overflow-hidden bg-coffee-darker">
                            <img
                                src="{{ $OWNER_MITETAKI['img'] }}"
                                alt="{{ $OWNER_MITETAKI['alt'] }}"
                                class="h-full w-full object-cover object-top"
                                loading="lazy"
                            >
                        </div>
                        <div class="p-4 sm:p-5 text-center">
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-500/20 text-amber-700 dark:text-amber-400 px-3 py-0.5 text-xs font-semibold">
                                {!! function_exists('icon') ? icon('heart', 'h-3.5 w-3.5') : '' !!}
                                {{ $OWNER_MITETAKI['role'] }}
                            </span>
                            <h3 class="mt-1.5 font-display text-lg sm:text-xl font-bold">
                                {{ $OWNER_MITETAKI['name'] }}
                            </h3>
                            <p class="mt-1 font-script text-base sm:text-lg text-coffee/80 dark:text-cream/80 leading-snug line-clamp-2">
                                &ldquo;{{ $OWNER_MITETAKI['quote'] }}&rdquo;
                            </p>
                        </div>
                    </article>
                </div>
            @endif

            <!-- Pemisah -->
            <div class="my-6 sm:my-7 flex items-center gap-4 max-w-4xl mx-auto">
                <div class="h-px flex-1 bg-sand dark:bg-coffee-darker"></div>
                <span class="font-script text-xl sm:text-2xl text-coffee/65 dark:text-cream/65">Tim Karyawan ({{ count($KARYAWAN_MITETAKI ?? []) }} Orang)</span>
                <div class="h-px flex-1 bg-sand dark:bg-coffee-darker"></div>
            </div>

            <!-- Baris 2: Slide Karyawan bisa digeser-geser -->
            <div class="relative max-w-5xl mx-auto">
                <div class="flex items-center justify-between gap-3 mb-3">
                    <span id="staff-slide-info" class="font-mono text-xs text-coffee/65 dark:text-cream/65 tracking-wider">
                        KARYAWAN 1 – {{ min(3, count($KARYAWAN_MITETAKI ?? [])) }} DARI {{ count($KARYAWAN_MITETAKI ?? []) }}
                    </span>
                    <div class="flex items-center gap-2">
                        <button type="button" data-staff-go="-1" aria-label="Geser karyawan ke kiri"
                            class="flex h-10 w-10 items-center justify-center rounded-full border border-sand dark:border-coffee-darker bg-ivory dark:bg-coffee-dark text-coffee dark:text-cream hover:border-amber-500 hover:text-amber-500 transition-all shadow-sm">
                            {!! function_exists('icon') ? icon('chevron-left', 'h-5 w-5') : '‹' !!}
                        </button>
                        <button type="button" data-staff-go="1" aria-label="Geser karyawan ke kanan"
                            class="flex h-10 w-10 items-center justify-center rounded-full border border-sand dark:border-coffee-darker bg-ivory dark:bg-coffee-dark text-coffee dark:text-cream hover:border-amber-500 hover:text-amber-500 transition-all shadow-sm">
                            {!! function_exists('icon') ? icon('chevron-right', 'h-5 w-5') : '›' !!}
                        </button>
                    </div>
                </div>

                <div id="staff-viewport" class="overflow-hidden select-none cursor-grab active:cursor-grabbing">
                    <div id="staff-track" class="flex transition-transform duration-500 ease-out">
                        @foreach ($KARYAWAN_MITETAKI ?? [] as $staff)
                            <div class="staff-slide w-full sm:w-1/2 lg:w-1/3 shrink-0 px-2">
                                <article class="flex flex-col h-full overflow-hidden rounded-2xl border border-sand dark:border-coffee-darker bg-ivory dark:bg-coffee-dark shadow-sm hover:border-amber-500/45 transition-all duration-300">
                                    <div class="h-40 sm:h-44 w-full overflow-hidden bg-coffee-darker">
                                        <img
                                            src="{{ $staff['img'] }}"
                                            alt="{{ $staff['alt'] }}"
                                            class="h-full w-full object-cover object-top pointer-events-none"
                                            loading="lazy"
                                        >
                                    </div>
                                    <div class="p-4 sm:p-5 text-center flex-1 flex flex-col justify-between">
                                        <div>
                                            <h3 class="font-display text-base sm:text-lg font-bold leading-tight">
                                                {{ $staff['name'] }}
                                            </h3>
                                            <p class="mt-0.5 text-xs sm:text-sm font-medium text-amber-600 dark:text-amber-400">
                                                {{ $staff['role'] }}
                                            </p>
                                        </div>
                                        <p class="mt-2 font-script text-base sm:text-lg text-coffee/75 dark:text-cream/75 leading-snug line-clamp-2">
                                            &ldquo;{{ $staff['quote'] }}&rdquo;
                                        </p>
                                    </div>
                                </article>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Indikator dot slide karyawan -->
                <div id="staff-dots" class="mt-4 flex items-center justify-center gap-2"></div>
            </div>
        </div>
    </section>

   <!-- ========== KATALOG MENU ========== -->
    <section id="menu" class="relative min-h-[100svh] w-full py-20 sm:py-24 grain-overlay">
        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <p class="font-script text-2xl sm:text-3xl text-amber-600 dark:text-amber-400 mb-1">Pilihan Seduhan &amp; Hidangan</p>
                <h2 class="font-display text-3xl sm:text-5xl font-bold tracking-tight">Menu Mitetaki</h2>
                <p class="mt-2 text-sm sm:text-base text-coffee/70 dark:text-cream/70">
                    Kopi Bajawa, minuman hangat maupun dingin, serta teman cerita di Ende.
                </p>
            </div>

            <!-- Kategori (Terpisah dari Menu) -->
            @if (! empty($MENU_CATEGORIES))
                <div class="mb-12">
                    <h3 class="font-display text-xl sm:text-2xl font-bold mb-4">Kategori</h3>
                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach ($MENU_CATEGORIES as $cat)
                            <div class="rounded-2xl border border-sand dark:border-coffee-darker bg-ivory dark:bg-coffee-dark p-4">
                                <h4 class="font-display font-bold text-base">{{ $cat['label'] ?? 'Kategori' }}</h4>
                                @if (! empty($cat['note']))
                                    <p class="mt-1 text-xs text-coffee/65 dark:text-cream/65">{{ $cat['note'] }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Best Seller -->
            <div class="mb-12">
                <h3 class="font-display text-2xl font-bold mb-5">Best Seller</h3>
                @if (! empty($BESTSELLER_MENU))
                    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($BESTSELLER_MENU as $item)
                            @include('katlog.menu-card', ['item' => $item, 'featured' => true])
                        @endforeach
                    </div>
                @else
                    <div class="rounded-2xl border border-sand dark:border-coffee-darker bg-ivory dark:bg-coffee-dark p-5 text-sm text-coffee/70 dark:text-cream/70">
                        Belum ada menu best seller.
                    </div>
                @endif
            </div>

            <!-- Semua Menu -->
            <div>
                <h3 class="font-display text-2xl font-bold mb-5">Semua Menu</h3>
                @if (! empty($SEMUA_MENU))
                    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($SEMUA_MENU as $item)
                            @include('katlog.menu-card', ['item' => $item, 'featured' => false])
                        @endforeach
                    </div>
                @else
                    <div class="rounded-2xl border border-sand dark:border-coffee-darker bg-ivory dark:bg-coffee-dark p-6 text-sm text-coffee/70 dark:text-cream/70">
                        Belum ada data menu di tabel <code class="font-mono">menus</code>.
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- ========== KONTAK & LOKASI ========== -->
    <section id="kontak" class="relative min-h-[100svh] w-full flex items-center py-20 sm:py-24 grain-overlay">
        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-10 sm:mb-12">
                <p class="font-script text-2xl sm:text-3xl text-amber-600 dark:text-amber-400 mb-2">Mampir Yuk</p>
                <h2 class="font-display text-4xl sm:text-5xl font-bold tracking-tight">Kontak &amp; Lokasi</h2>
                <p class="mt-4 text-coffee/70 dark:text-cream/70 text-base sm:text-lg">
                    Kami berada di Jalan Masjid Raya, Ende — dekat pusat kota, mudah dicari. Datang, atau hubungi kami terlebih dahulu.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-5 gap-6 lg:gap-8 items-stretch">
                <!-- Map -->
                <div class="lg:col-span-3 relative overflow-hidden rounded-3xl border border-sand dark:border-coffee-darker bg-ivory dark:bg-coffee-dark shadow-lg min-h-[360px] sm:min-h-[450px]">
                    <iframe
                        title="Lokasi Mitetaki di Jalan Masjid Raya, Ende"
                        src="{{ $maps_embed ?? '' }}"
                        class="absolute inset-0 h-full w-full"
                        style="border:0;filter:grayscale(0.2) contrast(1.05)"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen
                    ></iframe>

                    <div class="relative z-10 mt-auto flex flex-col justify-end h-full p-4 pointer-events-none">
                        <div class="pointer-events-auto max-w-xs sm:max-w-sm rounded-2xl bg-ivory/95 dark:bg-coffee-dark/95 backdrop-blur-md border border-sand dark:border-coffee-darker shadow-xl p-4 sm:p-5">
                            <div class="flex items-start gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-500/15 text-amber-600 dark:text-amber-400">
                                    {!! function_exists('icon') ? icon('map-pin', 'h-5 w-5') : '' !!}
                                </span>
                                <div class="min-w-0">
                                    <h3 class="font-display font-bold text-base sm:text-lg">{{ $KEDAI['nama'] ?? 'Mitetaki' }}</h3>
                                    <p class="mt-0.5 text-xs sm:text-sm text-coffee/70 dark:text-cream/70 leading-snug whitespace-pre-line">{{ $KEDAI['alamat_full'] ?? '' }}</p>
                                </div>
                            </div>

                            <div class="mt-3.5 pt-3 border-t border-sand/80 dark:border-coffee-darker flex flex-wrap items-center gap-3">
                                <a
                                    href="{{ $KEDAI['maps_link'] ?? '#' }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-amber-600 dark:text-amber-400 hover:underline"
                                >
                                    {!! function_exists('icon') ? icon('navigation', 'h-4 w-4') : '' !!} Buka di Google Maps
                                </a>
                                <button
                                    type="button"
                                    id="copy-address-btn"
                                    data-address="{{ $KEDAI['alamat'] ?? '' }}"
                                    class="ml-auto inline-flex items-center gap-1 rounded-full border border-sand dark:border-coffee-darker bg-beige/80 dark:bg-coffee-darker/80 px-3 py-1 text-xs font-medium text-coffee/80 dark:text-cream/80 hover:border-amber-500/50 hover:text-amber-600 dark:hover:text-amber-400 transition-colors"
                                >
                                    <span id="copy-address-label">Salin Alamat</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Info -->
                <div class="lg:col-span-2 flex flex-col justify-between gap-5">
                    <!-- Jam Buka -->
                    <div class="rounded-3xl border border-sand dark:border-coffee-darker bg-ivory dark:bg-coffee-dark p-5 sm:p-6 shadow-sm hover:border-amber-500/35 transition-all">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-500/15 text-amber-600 dark:text-amber-400">
                                {!! function_exists('icon') ? icon('clock', 'h-5 w-5') : '' !!}
                            </span>
                            <h3 class="font-display text-xl font-bold">Jam Buka</h3>
                        </div>

                        <ul class="space-y-3">
                            @foreach ($KEDAI['jam_operasional'] ?? [] as $h)
                                <li class="flex items-center justify-between gap-3 text-sm">
                                    <span class="text-coffee/65 dark:text-cream/65">{{ $h[0] }}</span>
                                    <span class="font-semibold text-right">{{ $h[1] }}</span>
                                </li>
                            @endforeach
                        </ul>

                        <p class="mt-4 pt-4 border-t border-sand dark:border-coffee-darker text-xs text-coffee/65 dark:text-cream/65 leading-relaxed">
                            {{ $KEDAI['catatan_jam'] ?? '' }}
                        </p>
                    </div>

                    <!-- Hubungi Kami -->
                    <div class="rounded-3xl border border-sand dark:border-coffee-darker bg-ivory dark:bg-coffee-dark p-5 sm:p-6 shadow-sm hover:border-amber-500/35 transition-all">
                        <h3 class="font-display text-xl font-bold mb-4">Hubungi Kami</h3>

                        <div class="flex flex-col gap-3">
                            <a
                                href="{{ $wa_link ?? '#' }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="group flex items-center gap-3 rounded-2xl bg-emerald-500/10 hover:bg-emerald-500/20 border border-emerald-500/25 p-4 transition-all"
                            >
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-500 text-white shadow-sm group-hover:scale-105 transition-transform">
                                    {!! function_exists('icon') ? icon('message', 'h-5 w-5') : '' !!}
                                </span>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-bold">WhatsApp</p>
                                    <p class="text-xs text-coffee/65 dark:text-cream/65 truncate">Booking tempat / tanya menu</p>
                                </div>
                                {!! function_exists('icon') ? icon('phone', 'h-4 w-4 shrink-0 text-coffee/45 dark:text-cream/45 group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors') : '' !!}
                            </a>

                            <a
                                href="{{ $KEDAI['instagram'] ?? '#' }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="group flex items-center gap-3 rounded-2xl bg-gradient-to-br from-pink-500/10 to-amber-500/10 hover:from-pink-500/20 hover:to-amber-500/20 border border-sand dark:border-coffee-darker p-4 transition-all"
                            >
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-pink-500 via-rose-500 to-amber-500 text-white shadow-sm group-hover:scale-105 transition-transform">
                                    {!! function_exists('icon') ? icon('instagram', 'h-5 w-5') : '' !!}
                                </span>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-bold">Instagram</p>
                                    <p class="text-xs text-coffee/65 dark:text-cream/65 truncate">{{ $KEDAI['ig_handle'] ?? '@mitetaki.ende' }} · DM terbuka</p>
                                </div>
                                {!! function_exists('icon') ? icon('external', 'h-4 w-4 shrink-0 text-coffee/45 dark:text-cream/45 group-hover:text-amber-500 transition-colors') : '' !!}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        (function () {
            const htmlEl = document.documentElement;
            const themeBtn = document.getElementById('theme-toggle');
            const sunIcon = document.getElementById('icon-sun');
            const moonIcon = document.getElementById('icon-moon');

            function syncThemeIcons() {
                const isDark = htmlEl.classList.contains('dark');
                if (sunIcon && moonIcon) {
                    sunIcon.classList.toggle('hidden', !isDark);
                    moonIcon.classList.toggle('hidden', isDark);
                }
            }

            syncThemeIcons();

            if (themeBtn) {
                themeBtn.addEventListener('click', function () {
                    htmlEl.classList.toggle('dark');
                    syncThemeIcons();
                });
            }

            // Mobile menu
            const mobileBtn = document.getElementById('mobile-menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');
            const mobileOpen = document.getElementById('mobile-menu-open');
            const mobileClose = document.getElementById('mobile-menu-close');

            if (mobileBtn && mobileMenu) {
                mobileBtn.addEventListener('click', function () {
                    const expanded = mobileBtn.getAttribute('aria-expanded') === 'true';
                    mobileBtn.setAttribute('aria-expanded', String(!expanded));
                    mobileMenu.classList.toggle('hidden', expanded);
                    if (mobileOpen) mobileOpen.classList.toggle('hidden', !expanded);
                    if (mobileClose) mobileClose.classList.toggle('hidden', expanded);
                });

                document.querySelectorAll('.mobile-nav-link').forEach(function (link) {
                    link.addEventListener('click', function () {
                        mobileMenu.classList.add('hidden');
                        mobileBtn.setAttribute('aria-expanded', 'false');
                        if (mobileOpen) mobileOpen.classList.remove('hidden');
                        if (mobileClose) mobileClose.classList.add('hidden');
                    });
                });
            }

            // Hero carousel
            const slides = Array.from(document.querySelectorAll('.carousel-slide'));
            const dots = Array.from(document.querySelectorAll('[data-dot]'));
            const captionEl = document.getElementById('hero-caption');
            const subcaptionEl = document.getElementById('hero-subcaption');
            const counterEl = document.getElementById('hero-counter');
            let currentSlide = 0;

            function showSlide(index) {
                if (!slides.length) return;
                currentSlide = (index + slides.length) % slides.length;

                slides.forEach(function (slide, idx) {
                    const active = idx === currentSlide;
                    slide.classList.toggle('active', active);
                    slide.setAttribute('aria-hidden', String(!active));
                });

                dots.forEach(function (dot, idx) {
                    const active = idx === currentSlide;
                    dot.classList.toggle('w-10', active);
                    dot.classList.toggle('bg-amber-400', active);
                    dot.classList.toggle('w-5', !active);
                    dot.classList.toggle('bg-white/40', !active);
                });

                const activeSlide = slides[currentSlide];
                if (captionEl && activeSlide.dataset.caption) {
                    captionEl.textContent = activeSlide.dataset.caption;
                }
                if (subcaptionEl && activeSlide.dataset.sub) {
                    subcaptionEl.textContent = activeSlide.dataset.sub;
                }
                if (counterEl) {
                    const num = String(currentSlide + 1).padStart(2, '0');
                    const total = String(slides.length).padStart(2, '0');
                    counterEl.textContent = `${num} / ${total} — Mitetaki Ende`;
                }
            }

            document.querySelectorAll('[data-go]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const step = Number(btn.dataset.go || 1);
                    showSlide(currentSlide + step);
                });
            });

            dots.forEach(function (dot) {
                dot.addEventListener('click', function () {
                    showSlide(Number(dot.dataset.dot || 0));
                });
            });

            if (slides.length > 1) {
                setInterval(function () {
                    showSlide(currentSlide + 1);
                }, 6000);
            }

            // Staff slider
            const staffTrack = document.getElementById('staff-track');
            const staffSlides = Array.from(document.querySelectorAll('.staff-slide'));
            const staffInfo = document.getElementById('staff-slide-info');
            const staffDots = document.getElementById('staff-dots');
            let staffIndex = 0;

            function getVisibleStaffCount() {
                if (window.innerWidth >= 1024) return 3;
                if (window.innerWidth >= 640) return 2;
                return 1;
            }

            function renderStaffSlider() {
                if (!staffTrack || !staffSlides.length) return;
                const perView = getVisibleStaffCount();
                const maxIndex = Math.max(0, staffSlides.length - perView);
                if (staffIndex > maxIndex) staffIndex = 0;
                if (staffIndex < 0) staffIndex = maxIndex;

                const shiftPercent = (100 / perView) * staffIndex;
                staffTrack.style.transform = `translateX(-${shiftPercent}%)`;

                if (staffInfo) {
                    const start = staffIndex + 1;
                    const end = Math.min(staffSlides.length, staffIndex + perView);
                    staffInfo.textContent = `KARYAWAN ${start} – ${end} DARI ${staffSlides.length}`;
                }

                if (staffDots) {
                    staffDots.innerHTML = '';
                    for (let i = 0; i <= maxIndex; i++) {
                        const dot = document.createElement('button');
                        dot.type = 'button';
                        dot.setAttribute('aria-label', `Slide karyawan ${i + 1}`);
                        dot.className = 'h-2 rounded-full transition-all ' + (i === staffIndex ? 'w-6 bg-amber-500' : 'w-2 bg-sand dark:bg-coffee-darker');
                        dot.addEventListener('click', function () {
                            staffIndex = i;
                            renderStaffSlider();
                        });
                        staffDots.appendChild(dot);
                    }
                }
            }

            document.querySelectorAll('[data-staff-go]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    staffIndex += Number(btn.dataset.staffGo || 1);
                    renderStaffSlider();
                });
            });

            window.addEventListener('resize', renderStaffSlider);
            renderStaffSlider();

            // Copy address
            const copyBtn = document.getElementById('copy-address-btn');
            const copyLabel = document.getElementById('copy-address-label');
            if (copyBtn && copyLabel) {
                copyBtn.addEventListener('click', function () {
                    const addr = copyBtn.dataset.address || '';
                    if (!addr || !navigator.clipboard) return;
                    navigator.clipboard.writeText(addr).then(function () {
                        const prev = copyLabel.textContent;
                        copyLabel.textContent = 'Tersalin!';
                        setTimeout(function () {
                            copyLabel.textContent = prev;
                        }, 2000);
                    });
                });
            }
        })();
    </script>
</body>
</html>