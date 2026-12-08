@extends('layouts.app')

@section('title', 'Mitetaki — Kedai Kopi & Ruang Cerita')

@section('content')
@php
    $assetDir = public_path('images/mitetaki');
    $diskFiles = [];
    if (is_dir($assetDir)) {
        $files = scandir($assetDir);
        if ($files !== false) {
            foreach ($files as $f) {
                if ($f !== '.' && $f !== '..' && is_file($assetDir . DIRECTORY_SEPARATOR . $f)) {
                    $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
                    if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                        $diskFiles[] = 'images/mitetaki/' . $f;
                    }
                }
            }
        }
    }

    $pickImg = function (int $index, array $hints = []) use ($diskFiles) {
        foreach ($hints as $hint) {
            foreach ($diskFiles as $file) {
                if (stripos($file, $hint) !== false) {
                    return asset($file);
                }
            }
        }
        if (count($diskFiles) > 0) {
            return asset($diskFiles[$index % count($diskFiles)]);
        }
        if (file_exists(public_path('mitetaki.jpeg'))) {
            return asset('mitetaki.jpeg');
        }
        if (file_exists(public_path('mitetaki.jpg'))) {
            return asset('mitetaki.jpg');
        }
        return null;
    };

    $heroSlides = [
        [
            'badge' => 'Sejak hari pertama di Ende — Kopi Bajawa & Ruang Cerita',
            'title' => 'Mitetaki',
            'desc' => 'Kopi Bajawa manual brew dan ruang hangat di Jalan Masjid Raya, Ende.',
            'quote' => '“Kedai kuliner dan kopi dengan pendekatan suasana “Rumah Tempat Berkumpul” yang hangat dan nyaman bagi para pengunjung”',
            'counter' => '01 / 04 — Mitetaki Ende',
            'img' => $pickImg(0, ['hero', 'kedai', 'kopi', 'jumat']),
        ],
        [
            'badge' => 'Ruang Cerita & Komunitas — Ende, Flores',
            'title' => 'Rumah Tempat Berkumpul',
            'desc' => 'Ruang hangat untuk ngobrol santai, berbagi cerita, dan menikmati seduhan kopi Bajawa setiap hari.',
            'quote' => '“Tempat kembali melepas penat dengan secangkir kopi dan obrolan yang akrab bagi semua.”',
            'counter' => '02 / 04 — Mitetaki Ende',
            'img' => $pickImg(1, ['suasana', 'ruang', 'jammin']),
        ],
        [
            'badge' => 'Jammin Session & Slow Living — Jl. Masjid Raya',
            'title' => 'Musik, Kopi & Malam Ende',
            'desc' => 'Menghadirkan sesi musik, jamming, dan suasana santai di jantung Kota Ende.',
            'quote' => '“Ruang yang hidup dengan cerita, musik, dan kehangatan bersama komunitas lokal.”',
            'counter' => '03 / 04 — Mitetaki Ende',
            'img' => $pickImg(2, ['jammin', 'slow', 'party']),
        ],
        [
            'badge' => 'Buka Setiap Hari — Jl. Masjid Raya, Ende',
            'title' => 'Sajian Pagi Hingga Malam',
            'desc' => 'Kopi pilihan, minuman segar, hidangan utama, dan camilan hangat teman berkumpul.',
            'quote' => '“Hangat sejak pagi, akrab sampai malam di Jalan Masjid Raya, Ende.”',
            'counter' => '04 / 04 — Mitetaki Ende',
            'img' => $pickImg(3, ['bersua', 'menu', 'kedai']),
        ],
    ];

    $teamCards = [
        ['role' => 'Tim', 'name' => 'Tim Barista 1', 'desc' => 'Barista & Manual Brew', 'img' => $pickImg(4, ['jammin', 'kids', 'barista'])],
        ['role' => 'Tim', 'name' => 'Tim Barista 2', 'desc' => 'Espresso & Beverage', 'img' => $pickImg(5, ['opening', 'slow', 'taki'])],
        ['role' => 'Tim', 'name' => 'Tim Kitchen 1', 'desc' => 'Hidangan & Camilan', 'img' => $pickImg(6, ['duabelas', 'dj', 'kitchen'])],
    ];

    $fallbackMenus = [
        ['id' => 1, 'name' => 'Es Kopi Mitetaki', 'category' => 'Kopi', 'badge' => 'Signature', 'badge_style' => 'bg-[#f59e0b] text-[#120e0b]', 'price' => 18000, 'desc' => 'Minuman signature andalan Mitetaki yang segar dan pas.', 'img' => $pickImg(0, ['jumat', 'kopi', 'es-kopi'])],
        ['id' => 2, 'name' => 'Aneka Kopi & Non-Kopi', 'category' => 'Non-Kopi', 'badge' => null, 'badge_style' => '', 'price' => 18000, 'desc' => 'Pilihan kopi dan non-kopi untuk menemani waktu santai.', 'img' => $pickImg(1, ['jammin', 'boombox', 'non-kopi'])],
        ['id' => 3, 'name' => 'Nasi Goreng', 'category' => 'Makanan Berat', 'badge' => 'Favorit', 'badge_style' => 'bg-[#f59e0b] text-[#120e0b]', 'price' => 22000, 'desc' => 'Nasi goreng gurih khas dapur Mitetaki.', 'img' => $pickImg(2, ['gramophone', 'nasi', 'makanan'])],
        ['id' => 4, 'name' => 'Nasi Telur Cabe Garam', 'category' => 'Makanan Berat', 'badge' => 'Terlaris', 'badge_style' => 'bg-[#f59e0b] text-[#120e0b]', 'price' => 20000, 'desc' => 'Nasi hangat dengan telur bumbu cabe garam pedas gurih.', 'img' => $pickImg(3, ['bersua', 'ende', 'telur'])],
        ['id' => 5, 'name' => 'Nasi Goreng Lada Hitam', 'category' => 'Makanan Berat', 'badge' => null, 'badge_style' => '', 'price' => 24000, 'desc' => 'Nasi goreng dengan sentuhan bumbu lada hitam hangat.', 'img' => $pickImg(4, ['kids', 'jammin', 'lada'])],
        ['id' => 6, 'name' => 'Camilan Kedai', 'category' => 'Camilan', 'badge' => null, 'badge_style' => '', 'price' => 15000, 'desc' => 'Sajian ringan teman ngobrol di meja kedai.', 'img' => $pickImg(5, ['opening', 'taki', 'camilan'])],
        ['id' => 7, 'name' => 'Paket BBQ Kumpul', 'category' => 'Paket BBQ', 'badge' => 'Habis', 'badge_style' => 'bg-red-600/90 text-white', 'price' => 0, 'desc' => 'Paket bakaran untuk momen berkumpul ramai.', 'img' => $pickImg(6, ['duabelas', 'bbq', 'disco'])],
    ];

    $menuItems = $fallbackMenus;
    if (isset($menus) && count($menus) > 0) {
        $mappedMenus = [];
        foreach ($menus as $idx => $m) {
            $catName = is_object($m)
                ? (optional($m->category)->name ?? ($m->category ?? 'Kopi'))
                : ($m['category'] ?? 'Kopi');
            $priceVal = is_object($m) ? (int) ($m->price ?? 0) : (int) ($m['price'] ?? 0);
            $isAvailable = is_object($m) ? ($m->is_available ?? true) : ($m['is_available'] ?? true);
            $badgeText = !$isAvailable || $priceVal <= 0 ? 'Habis' : (is_object($m) ? ($m->badge ?? null) : ($m['badge'] ?? null));
            $badgeClass = $badgeText === 'Habis' ? 'bg-red-600/90 text-white' : 'bg-[#f59e0b] text-[#120e0b]';
            $rawImg = is_object($m) ? ($m->image ?? null) : ($m['img'] ?? null);
            $resolvedImg = $rawImg
                ? (str_starts_with($rawImg, 'http') ? $rawImg : asset(ltrim($rawImg, '/')))
                : $pickImg($idx, [strtolower($catName), 'kopi', 'kedai']);

            $mappedMenus[] = [
                'id' => is_object($m) ? $m->id : ($m['id'] ?? ($idx + 1)),
                'name' => is_object($m) ? $m->name : $m['name'],
                'category' => $catName,
                'badge' => $badgeText,
                'badge_style' => $badgeText ? $badgeClass : '',
                'price' => $priceVal,
                'desc' => is_object($m) ? ($m->description ?? 'Sajian khas kedai Mitetaki Ende.') : ($m['desc'] ?? ''),
                'img' => $resolvedImg,
            ];
        }
        if (count($mappedMenus) > 0) {
            $menuItems = $mappedMenus;
        }
    }

    $galleryPosters = [
        ['label' => 'Jumat Berkah — Bayar Seikhlasnya', 'img' => $pickImg(0, ['jumat', 'berkah'])],
        ['label' => 'Mitetaki Jammin Session — Live Music', 'img' => $pickImg(1, ['jammin', 'session'])],
        ['label' => 'Jamming Session — Jl. Masjid Raya Ende', 'img' => $pickImg(2, ['jamming', 'gramophone'])],
        ['label' => 'Bersua di Kota Ende — Kedai Mitetaki', 'img' => $pickImg(3, ['bersua', 'ende'])],
        ['label' => 'Jammin Session — Komunitas Ende', 'img' => $pickImg(4, ['kids', 'jammin'])],
        ['label' => 'Opening Slow Party — Jl. Masjid Raya', 'img' => $pickImg(5, ['opening', 'party'])],
        ['label' => 'Duabelaspass — Set Playlist & Good Drink', 'img' => $pickImg(6, ['duabelas', 'pass'])],
        ['label' => 'Mitetaki Slow Living — DJ Perform', 'img' => $pickImg(7, ['slow', 'living'])],
        ['label' => 'Mitetaki Kedai — Buka Pagi 07.00 – 23.30', 'img' => $pickImg(8, ['kedai', 'pagi'])],
    ];

    $ownerImg = $pickImg(3, ['bersua', 'owner', 'ende']);
    $storyImg = $pickImg(0, ['logo', 'cerita', 'botanical']);
@endphp

<div class="min-h-screen flex flex-col bg-[#120e0b] text-[#f5efe6]">
    <header class="sticky top-0 z-40 border-b border-amber-500/15 bg-[#16120e]/95 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-2.5 sm:px-8">
            <a href="#home" class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-full border border-[#f59e0b]/60 bg-[#231b14] text-xs font-bold text-[#fbbf24]">MT</div>
                <div>
                    <div class="font-editorial text-lg font-bold leading-none text-[#fef3c7]">Mitetaki</div>
                    <div class="font-script text-xs leading-tight text-[#d6c7b2]">Kedai Kopi &amp; Ruang Cerita</div>
                </div>
            </a>
            <nav class="hidden items-center gap-7 text-xs font-medium text-[#e7dccb] md:flex">
                <a href="#home" class="transition hover:text-[#fbbf24]">Home</a>
                <a href="#cerita" class="transition hover:text-[#fbbf24]">Cerita</a>
                <a href="#tim" class="transition hover:text-[#fbbf24]">Tim</a>
                <a href="#menu" class="transition hover:text-[#fbbf24]">Menu</a>
                <a href="#galeri" class="transition hover:text-[#fbbf24]">Galeri</a>
                <a href="#kontak" class="transition hover:text-[#fbbf24]">Kontak</a>
            </nav>
            <div class="flex items-center gap-3">
                <button type="button" id="theme-toggle" title="Aksen Cahaya" class="text-xs text-[#fbbf24] hover:opacity-80">☀</button>
                <a href="#menu" class="rounded-full bg-[#f59e0b] px-4 py-1.5 text-xs font-bold text-[#14100d] transition hover:bg-[#fbbf24]">Lihat Menu</a>
            </div>
        </div>
    </header>

    <main class="flex-1">
        <section id="home" class="relative flex min-h-[86vh] flex-col justify-between overflow-hidden border-b border-stone-800/80">
            <img id="hero-bg-img" src="{{ $heroSlides[0]['img'] ?? '' }}" alt="Mitetaki Ende" class="absolute inset-0 h-full w-full object-cover opacity-60 transition-opacity duration-500 {{ empty($heroSlides[0]['img']) ? 'hidden' : '' }}">
            <div class="absolute inset-0 bg-gradient-to-r from-[#120e0b]/95 via-[#120e0b]/75 to-[#120e0b]/45"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#120e0b] via-transparent to-[#120e0b]/50"></div>
            @if (empty($heroSlides[0]['img']))
                <div class="pointer-events-none absolute inset-0 flex items-center justify-center opacity-[0.07] select-none">
                    <span class="font-editorial text-[10rem] font-bold tracking-widest text-amber-200 sm:text-[15rem]">Mitetaki</span>
                </div>
            @endif
            <div class="relative z-10 mx-auto flex w-full max-w-6xl flex-1 flex-col justify-center px-5 py-16 sm:px-8">
                <div class="max-w-xl">
                    <div id="hero-badge" class="inline-flex items-center gap-2 rounded-full border border-stone-600/70 bg-[#1b1511]/85 px-3.5 py-1.5 text-[11px] text-[#f5efe6] backdrop-blur">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#f59e0b]"></span>
                        <span id="hero-badge-text">{{ $heroSlides[0]['badge'] }}</span>
                    </div>
                    <h1 id="hero-title" class="mt-4 font-editorial text-5xl font-bold tracking-tight text-white sm:text-7xl">{{ $heroSlides[0]['title'] }}</h1>
                    <p id="hero-desc" class="mt-3 max-w-md text-sm leading-relaxed text-[#e7dccb] sm:text-base">{{ $heroSlides[0]['desc'] }}</p>
                    <blockquote id="hero-quote" class="font-script mt-4 max-w-lg text-lg leading-snug text-[#fde68a] sm:text-xl">{{ $heroSlides[0]['quote'] }}</blockquote>
                    <div class="mt-7 flex flex-wrap items-center gap-3">
                        <a href="#menu" class="inline-flex items-center gap-2 rounded-full bg-[#f59e0b] px-5 py-2.5 text-xs font-bold text-[#14100d] transition hover:bg-[#fbbf24]">
                            <span class="h-2 w-2 rounded-full bg-[#14100d]"></span>Lihat Menu Hari Ini
                        </a>
                        <a href="#kontak" class="inline-flex items-center gap-2 rounded-full border border-stone-500/70 bg-[#1a1410]/80 px-5 py-2.5 text-xs font-medium text-[#f5efe6] backdrop-blur transition hover:border-[#f59e0b] hover:text-[#fbbf24]">
                            <span class="text-[#f59e0b]">⌖</span>Petunjuk Arah
                        </a>
                    </div>
                </div>
            </div>
            <div class="relative z-10 mx-auto flex w-full max-w-6xl items-center justify-between px-5 pb-6 pt-3 text-[11px] text-stone-300 sm:px-8">
                <div class="flex items-center gap-3">
                    <div id="hero-dots" class="flex items-center gap-1.5">
                        @foreach ($heroSlides as $i => $slide)
                            <span class="h-1 rounded-full transition-all {{ $i === 0 ? 'w-6 bg-[#f59e0b]' : 'w-2 bg-stone-600' }}"></span>
                        @endforeach
                    </div>
                    <span id="hero-counter" class="text-stone-300">{{ $heroSlides[0]['counter'] }}</span>
                </div>
                <a href="#cerita" class="hidden flex-col items-center gap-1 text-[10px] tracking-[0.25em] text-stone-300 hover:text-[#fbbf24] sm:flex">
                    <span>SCROLL</span><span class="h-5 w-px bg-stone-500"></span>
                </a>
                <div class="flex items-center gap-2">
                    <button type="button" id="hero-prev" aria-label="Slide sebelumnya" class="flex h-8 w-8 items-center justify-center rounded-full border border-stone-600/80 bg-[#19130f]/80 text-stone-200 transition hover:border-[#f59e0b] hover:text-[#fbbf24]">&lsaquo;</button>
                    <button type="button" id="hero-next" aria-label="Slide berikutnya" class="flex h-8 w-8 items-center justify-center rounded-full border border-stone-600/80 bg-[#19130f]/80 text-stone-200 transition hover:border-[#f59e0b] hover:text-[#fbbf24]">&rsaquo;</button>
                </div>
            </div>
        </section>

        <section id="cerita" class="border-b border-stone-800/80 bg-[#14100d] py-20 sm:py-24">
            <div class="mx-auto grid max-w-6xl items-center gap-12 px-5 sm:px-8 lg:grid-cols-12">
                <div class="relative lg:col-span-5">
                    <div class="overflow-hidden rounded-3xl border border-amber-500/20 bg-[#231911] shadow-2xl">
                        @if (!empty($storyImg))
                            <img src="{{ $storyImg }}" alt="Logo & Suasana Mitetaki" class="aspect-[4/4.4] w-full object-cover">
                        @else
                            <div class="flex aspect-[4/4.4] flex-col items-center justify-center bg-gradient-to-b from-[#2b1f15] to-[#19120c] p-8 text-center">
                                <svg viewBox="0 0 120 120" class="h-36 w-36 text-[#e2b98a]" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <circle cx="60" cy="60" r="46" stroke-dasharray="3 3" opacity="0.6" />
                                    <path d="M60 96 C60 72, 56 50, 60 24" stroke-linecap="round" />
                                    <path d="M60 74 C44 70, 34 58, 36 44 C48 46, 56 56, 60 74 Z" />
                                    <path d="M60 66 C76 62, 86 50, 84 36 C72 38, 64 48, 60 66 Z" />
                                    <path d="M60 48 C48 42, 42 30, 46 20 C55 24, 59 34, 60 48 Z" />
                                    <path d="M60 42 C72 36, 78 24, 74 14 C65 18, 61 28, 60 42 Z" />
                                </svg>
                                <div class="mt-4 font-editorial text-4xl font-semibold text-[#e2b98a]">Mitetaki</div>
                            </div>
                        @endif
                    </div>
                    <div class="mt-4 rounded-2xl border border-amber-500/25 bg-[#1e1711]/95 p-5 shadow-xl sm:w-72 sm:-translate-y-10 sm:translate-x-10">
                        <p class="font-script text-sm leading-relaxed text-[#f59e0b]">“Kedai kuliner dan kopi dengan pendekatan suasana “Rumah Tempat Berkumpul” yang hangat dan nyaman bagi para pengunjung”</p>
                        <p class="mt-2 text-[11px] text-stone-400">— Mitetaki</p>
                    </div>
                </div>
                <div class="lg:col-span-7">
                    <p class="font-script text-xl text-[#f59e0b]">Cerita Kami</p>
                    <h2 class="mt-1 font-editorial text-4xl font-bold leading-tight text-white sm:text-5xl">Rumah tempat berkumpul di <span class="text-[#f59e0b]">Mitetaki</span></h2>
                    <div class="mt-5 space-y-4 text-sm leading-relaxed text-[#d6c7b2] sm:text-base">
                        <p>Berdiri sejak tahun 2022 dan mengalami pembaruan tempat pada tahun 2025, Mitetaki menghadirkan suasana hangat untuk berkumpul dan berbagi cerita di Ende.</p>
                        <p>Logo asli tetap dipertahankan agar identitas kedai tetap akrab bagi pelanggan lama maupun pengunjung baru.</p>
                    </div>
                    <div class="mt-8 grid gap-4 sm:grid-cols-3">
                        <div class="rounded-2xl border border-stone-800 bg-[#1c1510] p-4">
                            <div class="text-xs text-[#f59e0b]">☕</div>
                            <h3 class="mt-2 text-sm font-bold text-white">Kopi Lokal</h3>
                            <p class="mt-1 text-xs leading-relaxed text-stone-400">Mengangkat cita rasa kopi Flores yang diseduh fresh setiap hari.</p>
                        </div>
                        <div class="rounded-2xl border border-stone-800 bg-[#1c1510] p-4">
                            <div class="text-xs text-[#f59e0b]">♡</div>
                            <h3 class="mt-2 text-sm font-bold text-white">Ruang Hangat</h3>
                            <p class="mt-1 text-xs leading-relaxed text-stone-400">Tempat duduk nyaman untuk ngobrol, kerja, dan saling menguatkan.</p>
                        </div>
                        <div class="rounded-2xl border border-stone-800 bg-[#1c1510] p-4">
                            <div class="text-xs text-[#f59e0b]">◔</div>
                            <h3 class="mt-2 text-sm font-bold text-white">Slow Living</h3>
                            <p class="mt-1 text-xs leading-relaxed text-stone-400">Menikmati waktu pelan-pelan tanpa terburu-buru di tengah kota.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="tim" class="border-b border-stone-800/80 bg-[#17120e] py-20">
            <div class="mx-auto max-w-6xl px-5 sm:px-8">
                <div class="text-center">
                    <p class="font-script text-lg text-[#f59e0b]">Orang di Balik Kedai</p>
                    <h2 class="mt-1 font-editorial text-4xl font-bold text-white sm:text-5xl">Owner &amp; Tim</h2>
                </div>
                <div class="mx-auto mt-10 max-w-md overflow-hidden rounded-3xl border border-amber-500/20 bg-[#201913] shadow-xl">
                    <div class="aspect-square w-full bg-[#2a2017]">
                        @if (!empty($ownerImg))
                            <img src="{{ $ownerImg }}" alt="Owner Mitetaki" class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full w-full items-center justify-center font-editorial text-3xl font-bold text-[#fbbf24]">BERSUA DI KOTA ENDE</div>
                        @endif
                    </div>
                    <div class="p-6 text-center">
                        <h3 class="text-base font-bold text-white">Owner Mitetaki</h3>
                        <p class="text-xs font-medium text-[#f59e0b]">Owner Mitetaki</p>
                        <p class="font-script mt-2 text-xs text-stone-300">“Kedai ini hadir supaya siapa saja punya ruang untuk duduk dan didengar.”</p>
                    </div>
                </div>
                <div class="mt-8 grid gap-6 sm:grid-cols-3">
                    @foreach ($teamCards as $team)
                        <div class="overflow-hidden rounded-2xl border border-stone-800 bg-[#201913]">
                            <div class="aspect-[4/3] w-full bg-[#261d16]">
                                @if (!empty($team['img']))
                                    <img src="{{ $team['img'] }}" alt="{{ $team['name'] }}" class="h-full w-full object-cover">
                                @else
                                    <div class="flex h-full w-full items-center justify-center font-editorial text-xl font-bold text-[#fde68a]">{{ $team['name'] }}</div>
                                @endif
                            </div>
                            <div class="p-4">
                                <span class="text-[11px] font-semibold text-[#f59e0b]">{{ $team['role'] }}</span>
                                <h3 class="mt-0.5 text-sm font-bold text-white">{{ $team['name'] }}</h3>
                                <p class="text-xs text-stone-400">{{ $team['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="menu" class="border-b border-stone-800/80 bg-[#14100d] py-20">
            <div class="mx-auto max-w-6xl px-5 sm:px-8">
                <div class="flex flex-col justify-between gap-4 rounded-2xl border border-stone-800/90 bg-[#1c1611] p-4 lg:flex-row lg:items-center">
                    <div class="relative w-full lg:w-64">
                        <input type="text" id="menu-search" placeholder="Cari menu real-time..." class="w-full rounded-xl border border-stone-700/80 bg-[#15100c] px-3.5 py-2 text-xs text-stone-100 placeholder-stone-500 focus:border-[#f59e0b] focus:outline-none">
                    </div>
                    <div id="category-filters" class="flex flex-wrap items-center gap-2">
                        @foreach (['Semua', 'Kopi', 'Non-Kopi', 'Makanan Berat', 'Camilan', 'Paket BBQ'] as $cat)
                            <button type="button" data-category="{{ $cat }}" class="cat-btn rounded-full px-3.5 py-1.5 text-xs font-medium transition {{ $cat === 'Semua' ? 'bg-[#f59e0b] font-bold text-[#14100d]' : 'bg-[#261e17] text-stone-300 hover:text-[#fbbf24]' }}">{{ $cat }}</button>
                        @endforeach
                    </div>
                </div>

                <div class="mt-8 grid gap-8 lg:grid-cols-12">
                    <div id="menu-grid" class="grid gap-6 sm:grid-cols-2 lg:col-span-8">
                        @foreach ($menuItems as $item)
                            @php $isSoldOut = $item['price'] <= 0 || $item['badge'] === 'Habis'; @endphp
                            <article class="menu-card flex flex-col justify-between overflow-hidden rounded-2xl border border-stone-800 bg-[#1e1712]" data-name="{{ strtolower($item['name']) }}" data-category="{{ $item['category'] }}">
                                <div>
                                    <div class="relative aspect-[16/10] w-full overflow-hidden bg-[#292018]">
                                        @if (!empty($item['img']))
                                            <img src="{{ $item['img'] }}" alt="{{ $item['name'] }}" class="h-full w-full object-cover {{ $isSoldOut ? 'grayscale opacity-75' : '' }}">
                                        @else
                                            <div class="flex h-full w-full items-center justify-center font-editorial text-2xl font-bold text-[#fde68a]">{{ $item['name'] }}</div>
                                        @endif
                                        <span class="absolute left-3 top-3 rounded-full bg-[#14100d]/85 px-2.5 py-0.5 text-[10px] font-medium text-stone-200 backdrop-blur">{{ $item['category'] }}</span>
                                        @if ($item['badge'])
                                            <span class="absolute right-3 top-3 rounded-full px-2.5 py-0.5 text-[10px] font-bold {{ $item['badge_style'] }}">{{ $item['badge'] }}</span>
                                        @endif
                                    </div>
                                    <div class="p-4">
                                        <h3 class="text-sm font-bold text-white">{{ $item['name'] }}</h3>
                                        <p class="mt-1 text-xs leading-relaxed text-stone-400">{{ $item['desc'] }}</p>
                                    </div>
                                </div>
                                <div class="px-4 pb-4">
                                    <div class="flex items-center justify-between text-xs">
                                        <span class="font-bold text-[#fbbf24]">{{ $isSoldOut ? 'Stok Habis' : 'Rp ' . number_format($item['price'], 0, ',', '.') }}</span>
                                        <button type="button" data-detail="{{ $item['name'] }} — {{ $item['desc'] }}" class="detail-btn text-[11px] text-stone-400 hover:text-[#fbbf24]">Detail</button>
                                    </div>
                                    <button type="button"
                                        @if (!$isSoldOut)
                                            data-id="{{ $item['id'] }}"
                                            data-name="{{ $item['name'] }}"
                                            data-price="{{ $item['price'] }}"
                                            class="add-estimate-btn mt-3 w-full rounded-xl bg-[#f59e0b] py-2 text-xs font-bold text-[#14100d] transition hover:bg-[#fbbf24]"
                                        @else
                                            disabled
                                            class="mt-3 w-full cursor-not-allowed rounded-xl bg-stone-800 py-2 text-xs font-bold text-stone-500"
                                        @endif
                                    >
                                        {{ $isSoldOut ? 'Tidak Tersedia' : '+ Catat' }}
                                    </button>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <aside class="lg:col-span-4">
                        <div class="sticky top-20 rounded-2xl border border-stone-800 bg-[#1d1611] p-6">
                            <p class="font-script text-sm text-[#f59e0b]">Kalkulasi</p>
                            <h3 class="font-editorial text-2xl font-bold text-white">Estimasi Belanja</h3>
                            <div id="estimate-list" class="mt-5 border-y border-stone-800 py-6 text-center text-xs text-stone-400">
                                Belum ada menu dicatat.<br>Tekan + Catat pada menu yang tersedia untuk menghitung estimasi belanja.
                            </div>
                            <div class="mt-5 space-y-2 text-xs">
                                <div class="flex items-center justify-between text-stone-400">
                                    <span>Jumlah Item</span>
                                    <span id="estimate-count" class="font-semibold text-white">0 porsi</span>
                                </div>
                                <div class="flex items-center justify-between pt-2 text-sm font-bold">
                                    <span class="text-white">Total Estimasi</span>
                                    <span id="estimate-total" class="text-lg text-[#fbbf24]">Rp 0</span>
                                </div>
                            </div>
                            <button type="button" id="clear-estimate" class="mt-5 hidden w-full rounded-xl border border-stone-700 py-2 text-xs font-medium text-stone-300 transition hover:border-amber-500/50 hover:text-white">Reset Catatan</button>
                        </div>
                    </aside>
                </div>
            </div>
        </section>

        <section id="galeri" class="border-b border-stone-800/80 bg-[#17120e] py-20">
            <div class="mx-auto max-w-6xl px-5 sm:px-8">
                <div class="text-center">
                    <p class="font-script text-lg text-[#f59e0b]">Galeri Mitetaki</p>
                    <h2 class="mt-1 font-editorial text-4xl font-bold text-white sm:text-5xl">Suasana &amp; Sajian</h2>
                </div>
                <div class="mt-10 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($galleryPosters as $poster)
                        <div class="group aspect-square overflow-hidden rounded-2xl border border-stone-800 bg-[#221a14] shadow-md">
                            @if (!empty($poster['img']))
                                <img src="{{ $poster['img'] }}" alt="{{ $poster['label'] }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                            @else
                                <div class="flex h-full w-full flex-col justify-between bg-gradient-to-br from-[#2b2017] to-[#15100c] p-6">
                                    <span class="w-fit rounded-full bg-[#f59e0b]/20 px-3 py-1 text-[10px] font-bold text-[#fbbf24]">MITETAKI</span>
                                    <div>
                                        <p class="font-editorial text-xl font-bold text-white">{{ $poster['label'] }}</p>
                                        <p class="mt-1 text-[11px] text-stone-400">Simpan gambar di public/images/mitetaki/</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
                <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                    <a href="https://instagram.com/mitetaki.ende" target="_blank" rel="noopener" class="rounded-full border border-stone-700 bg-[#1e1712] px-4 py-2 text-xs font-medium text-stone-200 transition hover:border-[#f59e0b] hover:text-[#fbbf24]">@mitetaki.ende Instagram</a>
                    <a href="https://tiktok.com/@Mitetaki" target="_blank" rel="noopener" class="rounded-full border border-stone-700 bg-[#1e1712] px-4 py-2 text-xs font-medium text-stone-200 transition hover:border-[#f59e0b] hover:text-[#fbbf24]">@Mitetaki TikTok</a>
                </div>
            </div>
        </section>

        <section id="kontak" class="bg-[#14100d] py-20">
            <div class="mx-auto max-w-6xl px-5 sm:px-8">
                <div class="text-center">
                    <p class="font-script text-lg text-[#f59e0b]">Kunjungi Kedai</p>
                    <h2 class="mt-1 font-editorial text-4xl font-bold text-white sm:text-5xl">Kontak &amp; Lokasi</h2>
                </div>
                <div class="mt-10 grid gap-8 lg:grid-cols-12">
                    <div class="overflow-hidden rounded-3xl border border-stone-800 bg-[#1d1611] lg:col-span-7">
                        <iframe title="Lokasi Jalan Masjid Raya Ende" src="https://www.openstreetmap.org/export/embed.html?bbox=121.6450%2C-8.8550%2C121.6720%2C-8.8380&amp;layer=mapnik&amp;marker=-8.8465%2C121.6585" class="h-80 w-full border-0 sm:h-96" loading="lazy"></iframe>
                    </div>
                    <div class="flex flex-col justify-between rounded-3xl border border-stone-800 bg-[#1d1611] p-6 sm:p-8 lg:col-span-5">
                        <div class="space-y-6">
                            <div>
                                <div class="text-[11px] font-bold uppercase tracking-wider text-[#f59e0b]">⌖ Alamat</div>
                                <p id="alamat-teks" class="mt-1.5 text-sm font-semibold leading-relaxed text-white">Jl. Masjid Raya, Ende, Kabupaten Ende, Nusa Tenggara Timur</p>
                                <div class="mt-3 flex flex-wrap gap-2.5">
                                    <button type="button" id="copy-alamat" class="rounded-lg border border-stone-700 bg-[#261e17] px-3.5 py-1.5 text-xs font-medium text-stone-200 transition hover:border-[#f59e0b] hover:text-[#fbbf24]">Salin Alamat</button>
                                    <a href="https://maps.google.com/?q=Jl.+Masjid+Raya,+Ende,+NTT" target="_blank" rel="noopener" class="rounded-lg border border-amber-500/40 bg-[#2a1f14] px-3.5 py-1.5 text-xs font-semibold text-[#fbbf24] transition hover:bg-[#352719]">Buka Maps ↗</a>
                                </div>
                            </div>
                            <div class="border-t border-stone-800 pt-5">
                                <div class="text-[11px] font-bold uppercase tracking-wider text-[#f59e0b]">Jam Operasional</div>
                                <p class="mt-1.5 text-xs leading-relaxed text-stone-300">Sen–Kam 13.00–00.00 · Jum 14.00–00.00 · Min 16.00–00.00 WITA<br>(Libur rutin tiap 2 minggu)</p>
                            </div>
                            <div class="border-t border-stone-800 pt-5">
                                <div class="text-[11px] font-bold uppercase tracking-wider text-[#f59e0b]">Kontak</div>
                                <p class="mt-1.5 text-sm font-bold text-white">081-338-719-808</p>
                                <a href="https://wa.me/6281338719808" target="_blank" rel="noopener" class="mt-3 inline-flex items-center gap-2 rounded-xl bg-[#f59e0b] px-4 py-2 text-xs font-bold text-[#14100d] transition hover:bg-[#fbbf24]">WhatsApp</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t border-stone-800/90 bg-[#100c09] py-5 text-center text-xs text-stone-400">
        © 2026 Mitetaki — Kedai Kopi &amp; Ruang Cerita di Jantung Kota Ende.
    </footer>
</div>

@extends('layouts.app')

@section('title', 'Mitetaki — Kedai Kopi & Ruang Cerita')

@section('content')
@php
    $assetDir = public_path('images/mitetaki');
    $diskFiles = [];
    if (is_dir($assetDir)) {
        $files = scandir($assetDir);
        if ($files !== false) {
            foreach ($files as $f) {
                if ($f !== '.' && $f !== '..' && is_file($assetDir . DIRECTORY_SEPARATOR . $f)) {
                    $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
                    if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                        $diskFiles[] = 'images/mitetaki/' . $f;
                    }
                }
            }
        }
    }

    $pickImg = function (int $index, array $hints = []) use ($diskFiles) {
        foreach ($hints as $hint) {
            foreach ($diskFiles as $file) {
                if (stripos($file, $hint) !== false) {
                    return asset($file);
                }
            }
        }
        if (count($diskFiles) > 0) {
            return asset($diskFiles[$index % count($diskFiles)]);
        }
        if (file_exists(public_path('mitetaki.jpeg'))) {
            return asset('mitetaki.jpeg');
        }
        if (file_exists(public_path('mitetaki.jpg'))) {
            return asset('mitetaki.jpg');
        }
        return null;
    };

    $heroSlides = [
        [
            'badge' => 'Sejak hari pertama di Ende — Kopi Bajawa & Ruang Cerita',
            'title' => 'Mitetaki',
            'desc' => 'Kopi Bajawa manual brew dan ruang hangat di Jalan Masjid Raya, Ende.',
            'quote' => '“Kedai kuliner dan kopi dengan pendekatan suasana “Rumah Tempat Berkumpul” yang hangat dan nyaman bagi para pengunjung”',
            'counter' => '01 / 04 — Mitetaki Ende',
            'img' => $pickImg(0, ['hero', 'kedai', 'kopi', 'jumat']),
        ],
        [
            'badge' => 'Ruang Cerita & Komunitas — Ende, Flores',
            'title' => 'Rumah Tempat Berkumpul',
            'desc' => 'Ruang hangat untuk ngobrol santai, berbagi cerita, dan menikmati seduhan kopi Bajawa setiap hari.',
            'quote' => '“Tempat kembali melepas penat dengan secangkir kopi dan obrolan yang akrab bagi semua.”',
            'counter' => '02 / 04 — Mitetaki Ende',
            'img' => $pickImg(1, ['suasana', 'ruang', 'jammin']),
        ],
        [
            'badge' => 'Jammin Session & Slow Living — Jl. Masjid Raya',
            'title' => 'Musik, Kopi & Malam Ende',
            'desc' => 'Menghadirkan sesi musik, jamming, dan suasana santai di jantung Kota Ende.',
            'quote' => '“Ruang yang hidup dengan cerita, musik, dan kehangatan bersama komunitas lokal.”',
            'counter' => '03 / 04 — Mitetaki Ende',
            'img' => $pickImg(2, ['jammin', 'slow', 'party']),
        ],
        [
            'badge' => 'Buka Setiap Hari — Jl. Masjid Raya, Ende',
            'title' => 'Sajian Pagi Hingga Malam',
            'desc' => 'Kopi pilihan, minuman segar, hidangan utama, dan camilan hangat teman berkumpul.',
            'quote' => '“Hangat sejak pagi, akrab sampai malam di Jalan Masjid Raya, Ende.”',
            'counter' => '04 / 04 — Mitetaki Ende',
            'img' => $pickImg(3, ['bersua', 'menu', 'kedai']),
        ],
    ];

    $teamCards = [
        ['role' => 'Tim', 'name' => 'Tim Barista 1', 'desc' => 'Barista & Manual Brew', 'img' => $pickImg(4, ['jammin', 'kids', 'barista'])],
        ['role' => 'Tim', 'name' => 'Tim Barista 2', 'desc' => 'Espresso & Beverage', 'img' => $pickImg(5, ['opening', 'slow', 'taki'])],
        ['role' => 'Tim', 'name' => 'Tim Kitchen 1', 'desc' => 'Hidangan & Camilan', 'img' => $pickImg(6, ['duabelas', 'dj', 'kitchen'])],
    ];

    $menuItems = [
        ['id' => 1, 'name' => 'Es Kopi Mitetaki', 'category' => 'Kopi', 'badge' => 'Signature', 'badge_style' => 'bg-[#f59e0b] text-[#120e0b]', 'price' => 18000, 'desc' => 'Minuman signature andalan Mitetaki yang segar dan pas.', 'img' => $pickImg(0, ['jumat', 'kopi', 'es-kopi'])],
        ['id' => 2, 'name' => 'Aneka Kopi & Non-Kopi', 'category' => 'Non-Kopi', 'badge' => null, 'badge_style' => '', 'price' => 18000, 'desc' => 'Pilihan kopi dan non-kopi untuk menemani waktu santai.', 'img' => $pickImg(1, ['jammin', 'boombox', 'non-kopi'])],
        ['id' => 3, 'name' => 'Nasi Goreng', 'category' => 'Makanan Berat', 'badge' => 'Favorit', 'badge_style' => 'bg-[#f59e0b] text-[#120e0b]', 'price' => 22000, 'desc' => 'Nasi goreng gurih khas dapur Mitetaki.', 'img' => $pickImg(2, ['gramophone', 'nasi', 'makanan'])],
        ['id' => 4, 'name' => 'Nasi Telur Cabe Garam', 'category' => 'Makanan Berat', 'badge' => 'Terlaris', 'badge_style' => 'bg-[#f59e0b] text-[#120e0b]', 'price' => 20000, 'desc' => 'Nasi hangat dengan telur bumbu cabe garam pedas gurih.', 'img' => $pickImg(3, ['bersua', 'ende', 'telur'])],
        ['id' => 5, 'name' => 'Nasi Goreng Lada Hitam', 'category' => 'Makanan Berat', 'badge' => null, 'badge_style' => '', 'price' => 24000, 'desc' => 'Nasi goreng dengan sentuhan bumbu lada hitam hangat.', 'img' => $pickImg(4, ['kids', 'jammin', 'lada'])],
        ['id' => 6, 'name' => 'Camilan Kedai', 'category' => 'Camilan', 'badge' => null, 'badge_style' => '', 'price' => 15000, 'desc' => 'Sajian ringan teman ngobrol di meja kedai.', 'img' => $pickImg(5, ['opening', 'taki', 'camilan'])],
        ['id' => 7, 'name' => 'Paket BBQ Kumpul', 'category' => 'Paket BBQ', 'badge' => 'Habis', 'badge_style' => 'bg-red-600/90 text-white', 'price' => 0, 'desc' => 'Paket bakaran untuk momen berkumpul ramai.', 'img' => $pickImg(6, ['duabelas', 'bbq', 'disco'])],
    ];

    $galleryPosters = [
        ['label' => 'Jumat Berkah — Bayar Seikhlasnya', 'img' => $pickImg(0, ['jumat', 'berkah'])],
        ['label' => 'Mitetaki Jammin Session — Live Music', 'img' => $pickImg(1, ['jammin', 'session'])],
        ['label' => 'Jamming Session — Jl. Masjid Raya Ende', 'img' => $pickImg(2, ['jamming', 'gramophone'])],
        ['label' => 'Bersua di Kota Ende — Kedai Mitetaki', 'img' => $pickImg(3, ['bersua', 'ende'])],
        ['label' => 'Jammin Session — Komunitas Ende', 'img' => $pickImg(4, ['kids', 'jammin'])],
        ['label' => 'Opening Slow Party — Jl. Masjid Raya', 'img' => $pickImg(5, ['opening', 'party'])],
        ['label' => 'Duabelaspass — Set Playlist & Good Drink', 'img' => $pickImg(6, ['duabelas', 'pass'])],
        ['label' => 'Mitetaki Slow Living — DJ Perform', 'img' => $pickImg(7, ['slow', 'living'])],
        ['label' => 'Mitetaki Kedai — Buka Pagi 07.00 – 23.30', 'img' => $pickImg(8, ['kedai', 'pagi'])],
    ];

    $ownerImg = $pickImg(3, ['bersua', 'owner', 'ende']);
    $storyImg = $pickImg(0, ['logo', 'cerita', 'botanical']);
@endphp

<div class="min-h-screen flex flex-col bg-[#120e0b] text-[#f5efe6]">
    <header class="sticky top-0 z-40 border-b border-amber-500/15 bg-[#16120e]/95 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-2.5 sm:px-8">
            <a href="#home" class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-full border border-[#f59e0b]/60 bg-[#231b14] text-xs font-bold text-[#fbbf24]">MT</div>
                <div>
                    <div class="font-editorial text-lg font-bold leading-none text-[#fef3c7]">Mitetaki</div>
                    <div class="font-script text-xs leading-tight text-[#d6c7b2]">Kedai Kopi &amp; Ruang Cerita</div>
                </div>
            </a>
            <nav class="hidden items-center gap-7 text-xs font-medium text-[#e7dccb] md:flex">
                <a href="#home" class="transition hover:text-[#fbbf24]">Home</a>
                <a href="#cerita" class="transition hover:text-[#fbbf24]">Cerita</a>
                <a href="#tim" class="transition hover:text-[#fbbf24]">Tim</a>
                <a href="#menu" class="transition hover:text-[#fbbf24]">Menu</a>
                <a href="#galeri" class="transition hover:text-[#fbbf24]">Galeri</a>
                <a href="#kontak" class="transition hover:text-[#fbbf24]">Kontak</a>
            </nav>
            <div class="flex items-center gap-3">
                <button type="button" id="theme-toggle" title="Aksen Cahaya" class="text-xs text-[#fbbf24] hover:opacity-80">☀</button>
                <a href="#menu" class="rounded-full bg-[#f59e0b] px-4 py-1.5 text-xs font-bold text-[#14100d] transition hover:bg-[#fbbf24]">Lihat Menu</a>
            </div>
        </div>
    </header>

    <main class="flex-1">
        <section id="home" class="relative flex min-h-[86vh] flex-col justify-between overflow-hidden border-b border-stone-800/80">
            <img id="hero-bg-img" src="{{ $heroSlides[0]['img'] ?? '' }}" alt="Mitetaki Ende" class="absolute inset-0 h-full w-full object-cover opacity-60 transition-opacity duration-500 {{ empty($heroSlides[0]['img']) ? 'hidden' : '' }}">
            <div class="absolute inset-0 bg-gradient-to-r from-[#120e0b]/95 via-[#120e0b]/75 to-[#120e0b]/45"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#120e0b] via-transparent to-[#120e0b]/50"></div>
            @if (empty($heroSlides[0]['img']))
                <div class="pointer-events-none absolute inset-0 flex items-center justify-center opacity-[0.07] select-none">
                    <span class="font-editorial text-[10rem] font-bold tracking-widest text-amber-200 sm:text-[15rem]">Mitetaki</span>
                </div>
            @endif
            <div class="relative z-10 mx-auto flex w-full max-w-6xl flex-1 flex-col justify-center px-5 py-16 sm:px-8">
                <div class="max-w-xl">
                    <div id="hero-badge" class="inline-flex items-center gap-2 rounded-full border border-stone-600/70 bg-[#1b1511]/85 px-3.5 py-1.5 text-[11px] text-[#f5efe6] backdrop-blur">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#f59e0b]"></span>
                        <span id="hero-badge-text">{{ $heroSlides[0]['badge'] }}</span>
                    </div>
                    <h1 id="hero-title" class="mt-4 font-editorial text-5xl font-bold tracking-tight text-white sm:text-7xl">{{ $heroSlides[0]['title'] }}</h1>
                    <p id="hero-desc" class="mt-3 max-w-md text-sm leading-relaxed text-[#e7dccb] sm:text-base">{{ $heroSlides[0]['desc'] }}</p>
                    <blockquote id="hero-quote" class="font-script mt-4 max-w-lg text-lg leading-snug text-[#fde68a] sm:text-xl">{{ $heroSlides[0]['quote'] }}</blockquote>
                    <div class="mt-7 flex flex-wrap items-center gap-3">
                        <a href="#menu" class="inline-flex items-center gap-2 rounded-full bg-[#f59e0b] px-5 py-2.5 text-xs font-bold text-[#14100d] transition hover:bg-[#fbbf24]">
                            <span class="h-2 w-2 rounded-full bg-[#14100d]"></span>Lihat Menu Hari Ini
                        </a>
                        <a href="#kontak" class="inline-flex items-center gap-2 rounded-full border border-stone-500/70 bg-[#1a1410]/80 px-5 py-2.5 text-xs font-medium text-[#f5efe6] backdrop-blur transition hover:border-[#f59e0b] hover:text-[#fbbf24]">
                            <span class="text-[#f59e0b]">⌖</span>Petunjuk Arah
                        </a>
                    </div>
                </div>
            </div>
            <div class="relative z-10 mx-auto flex w-full max-w-6xl items-center justify-between px-5 pb-6 pt-3 text-[11px] text-stone-300 sm:px-8">
                <div class="flex items-center gap-3">
                    <div id="hero-dots" class="flex items-center gap-1.5">
                        @foreach ($heroSlides as $i => $slide)
                            <span class="h-1 rounded-full transition-all {{ $i === 0 ? 'w-6 bg-[#f59e0b]' : 'w-2 bg-stone-600' }}"></span>
                        @endforeach
                    </div>
                    <span id="hero-counter" class="text-stone-300">{{ $heroSlides[0]['counter'] }}</span>
                </div>
                <a href="#cerita" class="hidden flex-col items-center gap-1 text-[10px] tracking-[0.25em] text-stone-300 hover:text-[#fbbf24] sm:flex">
                    <span>SCROLL</span><span class="h-5 w-px bg-stone-500"></span>
                </a>
                <div class="flex items-center gap-2">
                    <button type="button" id="hero-prev" class="flex h-8 w-8 items-center justify-center rounded-full border border-stone-600/80 bg-[#19130f]/80 text-stone-200 transition hover:border-[#f59e0b] hover:text-[#fbbf24]">&lsaquo;</button>
                    <button type="button" id="hero-next" class="flex h-8 w-8 items-center justify-center rounded-full border border-stone-600/80 bg-[#19130f]/80 text-stone-200 transition hover:border-[#f59e0b] hover:text-[#fbbf24]">&rsaquo;</button>
                </div>
            </div>
        </section>

        <section id="cerita" class="border-b border-stone-800/80 bg-[#14100d] py-20 sm:py-24">
            <div class="mx-auto grid max-w-6xl items-center gap-12 px-5 sm:px-8 lg:grid-cols-12">
                <div class="relative lg:col-span-5">
                    <div class="overflow-hidden rounded-3xl border border-amber-500/20 bg-[#231911] shadow-2xl">
                        @if (!empty($storyImg))
                            <img src="{{ $storyImg }}" alt="Logo & Suasana Mitetaki" class="aspect-[4/4.4] w-full object-cover">
                        @else
                            <div class="flex aspect-[4/4.4] flex-col items-center justify-center bg-gradient-to-b from-[#2b1f15] to-[#19120c] p-8 text-center">
                                <svg viewBox="0 0 120 120" class="h-36 w-36 text-[#e2b98a]" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <circle cx="60" cy="60" r="46" stroke-dasharray="3 3" opacity="0.6" />
                                    <path d="M60 96 C60 72, 56 50, 60 24" stroke-linecap="round" />
                                    <path d="M60 74 C44 70, 34 58, 36 44 C48 46, 56 56, 60 74 Z" />
                                    <path d="M60 66 C76 62, 86 50, 84 36 C72 38, 64 48, 60 66 Z" />
                                    <path d="M60 48 C48 42, 42 30, 46 20 C55 24, 59 34, 60 48 Z" />
                                    <path d="M60 42 C72 36, 78 24, 74 14 C65 18, 61 28, 60 42 Z" />
                                </svg>
                                <div class="mt-4 font-editorial text-4xl font-semibold text-[#e2b98a]">Mitetaki</div>
                            </div>
                        @endif
                    </div>
                    <div class="mt-4 rounded-2xl border border-amber-500/25 bg-[#1e1711]/95 p-5 shadow-xl sm:w-72 sm:-translate-y-10 sm:translate-x-10">
                        <p class="font-script text-sm leading-relaxed text-[#f59e0b]">“Kedai kuliner dan kopi dengan pendekatan suasana “Rumah Tempat Berkumpul” yang hangat dan nyaman bagi para pengunjung”</p>
                        <p class="mt-2 text-[11px] text-stone-400">— Mitetaki</p>
                    </div>
                </div>
                <div class="lg:col-span-7">
                    <p class="font-script text-xl text-[#f59e0b]">Cerita Kami</p>
                    <h2 class="mt-1 font-editorial text-4xl font-bold leading-tight text-white sm:text-5xl">Rumah tempat berkumpul di <span class="text-[#f59e0b]">Mitetaki</span></h2>
                    <div class="mt-5 space-y-4 text-sm leading-relaxed text-[#d6c7b2] sm:text-base">
                        <p>Berdiri sejak tahun 2022 dan mengalami pembaruan tempat pada tahun 2025, Mitetaki menghadirkan suasana hangat untuk berkumpul dan berbagi cerita di Ende.</p>
                        <p>Logo asli tetap dipertahankan agar identitas kedai tetap akrab bagi pelanggan lama maupun pengunjung baru.</p>
                    </div>
                    <div class="mt-8 grid gap-4 sm:grid-cols-3">
                        <div class="rounded-2xl border border-stone-800 bg-[#1c1510] p-4">
                            <div class="text-xs text-[#f59e0b]">☕</div>
                            <h3 class="mt-2 text-sm font-bold text-white">Kopi Lokal</h3>
                            <p class="mt-1 text-xs leading-relaxed text-stone-400">Mengangkat cita rasa kopi Flores yang diseduh fresh setiap hari.</p>
                        </div>
                        <div class="rounded-2xl border border-stone-800 bg-[#1c1510] p-4">
                            <div class="text-xs text-[#f59e0b]">♡</div>
                            <h3 class="mt-2 text-sm font-bold text-white">Ruang Hangat</h3>
                            <p class="mt-1 text-xs leading-relaxed text-stone-400">Tempat duduk nyaman untuk ngobrol, kerja, dan saling menguatkan.</p>
                        </div>
                        <div class="rounded-2xl border border-stone-800 bg-[#1c1510] p-4">
                            <div class="text-xs text-[#f59e0b]">◔</div>
                            <h3 class="mt-2 text-sm font-bold text-white">Slow Living</h3>
                            <p class="mt-1 text-xs leading-relaxed text-stone-400">Menikmati waktu pelan-pelan tanpa terburu-buru di tengah kota.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="tim" class="border-b border-stone-800/80 bg-[#17120e] py-20">
            <div class="mx-auto max-w-6xl px-5 sm:px-8">
                <div class="text-center">
                    <p class="font-script text-lg text-[#f59e0b]">Orang di Balik Kedai</p>
                    <h2 class="mt-1 font-editorial text-4xl font-bold text-white sm:text-5xl">Owner &amp; Tim</h2>
                </div>
                <div class="mx-auto mt-10 max-w-md overflow-hidden rounded-3xl border border-amber-500/20 bg-[#201913] shadow-xl">
                    <div class="aspect-square w-full bg-[#2a2017]">
                        @if (!empty($ownerImg))
                            <img src="{{ $ownerImg }}" alt="Owner Mitetaki" class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full w-full items-center justify-center font-editorial text-3xl font-bold text-[#fbbf24]">BERSUA DI KOTA ENDE</div>
                        @endif
                    </div>
                    <div class="p-6 text-center">
                        <h3 class="text-base font-bold text-white">Owner Mitetaki</h3>
                        <p class="text-xs font-medium text-[#f59e0b]">Owner Mitetaki</p>
                        <p class="font-script mt-2 text-xs text-stone-300">“Kedai ini hadir supaya siapa saja punya ruang untuk duduk dan didengar.”</p>
                    </div>
                </div>
                <div class="mt-8 grid gap-6 sm:grid-cols-3">
                    @foreach ($teamCards as $team)
                        <div class="overflow-hidden rounded-2xl border border-stone-800 bg-[#201913]">
                            <div class="aspect-[4/3] w-full bg-[#261d16]">
                                @if (!empty($team['img']))
                                    <img src="{{ $team['img'] }}" alt="{{ $team['name'] }}" class="h-full w-full object-cover">
                                @else
                                    <div class="flex h-full w-full items-center justify-center font-editorial text-xl font-bold text-[#fde68a]">{{ $team['name'] }}</div>
                                @endif
                            </div>
                            <div class="p-4">
                                <span class="text-[11px] font-semibold text-[#f59e0b]">{{ $team['role'] }}</span>
                                <h3 class="mt-0.5 text-sm font-bold text-white">{{ $team['name'] }}</h3>
                                <p class="text-xs text-stone-400">{{ $team['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="menu" class="border-b border-stone-800/80 bg-[#14100d] py-20">
            <div class="mx-auto max-w-6xl px-5 sm:px-8">
                <div class="flex flex-col justify-between gap-4 rounded-2xl border border-stone-800/90 bg-[#1c1611] p-4 lg:flex-row lg:items-center">
                    <div class="relative w-full lg:w-64">
                        <input type="text" id="menu-search" placeholder="Cari menu real-time..." class="w-full rounded-xl border border-stone-700/80 bg-[#15100c] px-3.5 py-2 text-xs text-stone-100 placeholder-stone-500 focus:border-[#f59e0b] focus:outline-none">
                    </div>
                    <div id="category-filters" class="flex flex-wrap items-center gap-2">
                        @foreach (['Semua', 'Kopi', 'Non-Kopi', 'Makanan Berat', 'Camilan', 'Paket BBQ'] as $cat)
                            <button type="button" data-category="{{ $cat }}" class="cat-btn rounded-full px-3.5 py-1.5 text-xs font-medium transition {{ $cat === 'Semua' ? 'bg-[#f59e0b] font-bold text-[#14100d]' : 'bg-[#261e17] text-stone-300 hover:text-[#fbbf24]' }}">{{ $cat }}</button>
                        @endforeach
                    </div>
                </div>

                <div class="mt-8 grid gap-8 lg:grid-cols-12">
                    <div id="menu-grid" class="grid gap-6 sm:grid-cols-2 lg:col-span-8">
                        @foreach ($menuItems as $item)
                            @php $isSoldOut = $item['price'] <= 0 || $item['badge'] === 'Habis'; @endphp
                            <article class="menu-card flex flex-col justify-between overflow-hidden rounded-2xl border border-stone-800 bg-[#1e1712]" data-name="{{ strtolower($item['name']) }}" data-category="{{ $item['category'] }}">
                                <div>
                                    <div class="relative aspect-[16/10] w-full overflow-hidden bg-[#292018]">
                                        @if (!empty($item['img']))
                                            <img src="{{ $item['img'] }}" alt="{{ $item['name'] }}" class="h-full w-full object-cover {{ $isSoldOut ? 'grayscale opacity-75' : '' }}">
                                        @else
                                            <div class="flex h-full w-full items-center justify-center font-editorial text-2xl font-bold text-[#fde68a]">{{ $item['name'] }}</div>
                                        @endif
                                        <span class="absolute left-3 top-3 rounded-full bg-[#14100d]/85 px-2.5 py-0.5 text-[10px] font-medium text-stone-200 backdrop-blur">{{ $item['category'] }}</span>
                                        @if ($item['badge'])
                                            <span class="absolute right-3 top-3 rounded-full px-2.5 py-0.5 text-[10px] font-bold {{ $item['badge_style'] }}">{{ $item['badge'] }}</span>
                                        @endif
                                    </div>
                                    <div class="p-4">
                                        <h3 class="text-sm font-bold text-white">{{ $item['name'] }}</h3>
                                        <p class="mt-1 text-xs leading-relaxed text-stone-400">{{ $item['desc'] }}</p>
                                    </div>
                                </div>
                                <div class="px-4 pb-4">
                                    <div class="flex items-center justify-between text-xs">
                                        <span class="font-bold text-[#fbbf24]">{{ $isSoldOut ? 'Stok Habis' : 'Rp ' . number_format($item['price'], 0, ',', '.') }}</span>
                                        <button type="button" data-detail="{{ $item['name'] }} — {{ $item['desc'] }}" class="detail-btn text-[11px] text-stone-400 hover:text-[#fbbf24]">Detail</button>
                                    </div>
                                    <button type="button"
                                        @if (!$isSoldOut)
                                            data-id="{{ $item['id'] }}"
                                            data-name="{{ $item['name'] }}"
                                            data-price="{{ $item['price'] }}"
                                            class="add-estimate-btn mt-3 w-full rounded-xl bg-[#f59e0b] py-2 text-xs font-bold text-[#14100d] transition hover:bg-[#fbbf24]"
                                        @else
                                            disabled
                                            class="mt-3 w-full cursor-not-allowed rounded-xl bg-stone-800 py-2 text-xs font-bold text-stone-500"
                                        @endif
                                    >
                                        {{ $isSoldOut ? 'Tidak Tersedia' : '+ Catat' }}
                                    </button>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <aside class="lg:col-span-4">
                        <div class="sticky top-20 rounded-2xl border border-stone-800 bg-[#1d1611] p-6">
                            <p class="font-script text-sm text-[#f59e0b]">Kalkulasi</p>
                            <h3 class="font-editorial text-2xl font-bold text-white">Estimasi Belanja</h3>
                            <div id="estimate-list" class="mt-5 border-y border-stone-800 py-6 text-center text-xs text-stone-400">
                                Belum ada menu dicatat.<br>Tekan + Catat pada menu yang tersedia untuk menghitung estimasi belanja.
                            </div>
                            <div class="mt-5 space-y-2 text-xs">
                                <div class="flex items-center justify-between text-stone-400">
                                    <span>Jumlah Item</span>
                                    <span id="estimate-count" class="font-semibold text-white">0 porsi</span>
                                </div>
                                <div class="flex items-center justify-between pt-2 text-sm font-bold">
                                    <span class="text-white">Total Estimasi</span>
                                    <span id="estimate-total" class="text-lg text-[#fbbf24]">Rp 0</span>
                                </div>
                            </div>
                            <button type="button" id="clear-estimate" class="mt-5 hidden w-full rounded-xl border border-stone-700 py-2 text-xs font-medium text-stone-300 transition hover:border-amber-500/50 hover:text-white">Reset Catatan</button>
                        </div>
                    </aside>
                </div>
            </div>
        </section>

        <section id="galeri" class="border-b border-stone-800/80 bg-[#17120e] py-20">
            <div class="mx-auto max-w-6xl px-5 sm:px-8">
                <div class="text-center">
                    <p class="font-script text-lg text-[#f59e0b]">Galeri Mitetaki</p>
                    <h2 class="mt-1 font-editorial text-4xl font-bold text-white sm:text-5xl">Suasana &amp; Sajian</h2>
                </div>
                <div class="mt-10 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($galleryPosters as $poster)
                        <div class="group aspect-square overflow-hidden rounded-2xl border border-stone-800 bg-[#221a14] shadow-md">
                            @if (!empty($poster['img']))
                                <img src="{{ $poster['img'] }}" alt="{{ $poster['label'] }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                            @else
                                <div class="flex h-full w-full flex-col justify-between bg-gradient-to-br from-[#2b2017] to-[#15100c] p-6">
                                    <span class="w-fit rounded-full bg-[#f59e0b]/20 px-3 py-1 text-[10px] font-bold text-[#fbbf24]">MITETAKI</span>
                                    <div>
                                        <p class="font-editorial text-xl font-bold text-white">{{ $poster['label'] }}</p>
                                        <p class="mt-1 text-[11px] text-stone-400">Simpan gambar di public/images/mitetaki/</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
                <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                    <a href="https://instagram.com/mitetaki.ende" target="_blank" rel="noopener" class="rounded-full border border-stone-700 bg-[#1e1712] px-4 py-2 text-xs font-medium text-stone-200 transition hover:border-[#f59e0b] hover:text-[#fbbf24]">@mitetaki.ende Instagram</a>
                    <a href="https://tiktok.com/@Mitetaki" target="_blank" rel="noopener" class="rounded-full border border-stone-700 bg-[#1e1712] px-4 py-2 text-xs font-medium text-stone-200 transition hover:border-[#f59e0b] hover:text-[#fbbf24]">@Mitetaki TikTok</a>
                </div>
            </div>
        </section>

        <section id="kontak" class="bg-[#14100d] py-20">
            <div class="mx-auto max-w-6xl px-5 sm:px-8">
                <div class="text-center">
                    <p class="font-script text-lg text-[#f59e0b]">Kunjungi Kedai</p>
                    <h2 class="mt-1 font-editorial text-4xl font-bold text-white sm:text-5xl">Kontak &amp; Lokasi</h2>
                </div>
                <div class="mt-10 grid gap-8 lg:grid-cols-12">
                    <div class="overflow-hidden rounded-3xl border border-stone-800 bg-[#1d1611] lg:col-span-7">
                        <iframe title="Lokasi Jalan Masjid Raya Ende" src="https://www.openstreetmap.org/export/embed.html?bbox=121.6450%2C-8.8550%2C121.6720%2C-8.8380&amp;layer=mapnik&amp;marker=-8.8465%2C121.6585" class="h-80 w-full border-0 sm:h-96" loading="lazy"></iframe>
                    </div>
                    <div class="flex flex-col justify-between rounded-3xl border border-stone-800 bg-[#1d1611] p-6 sm:p-8 lg:col-span-5">
                        <div class="space-y-6">
                            <div>
                                <div class="text-[11px] font-bold uppercase tracking-wider text-[#f59e0b]">⌖ Alamat</div>
                                <p id="alamat-teks" class="mt-1.5 text-sm font-semibold leading-relaxed text-white">Jl. Masjid Raya, Ende, Kabupaten Ende, Nusa Tenggara Timur</p>
                                <div class="mt-3 flex flex-wrap gap-2.5">
                                    <button type="button" id="copy-alamat" class="rounded-lg border border-stone-700 bg-[#261e17] px-3.5 py-1.5 text-xs font-medium text-stone-200 transition hover:border-[#f59e0b] hover:text-[#fbbf24]">Salin Alamat</button>
                                    <a href="https://maps.google.com/?q=Jl.+Masjid+Raya,+Ende,+NTT" target="_blank" rel="noopener" class="rounded-lg border border-amber-500/40 bg-[#2a1f14] px-3.5 py-1.5 text-xs font-semibold text-[#fbbf24] transition hover:bg-[#352719]">Buka Maps ↗</a>
                                </div>
                            </div>
                            <div class="border-t border-stone-800 pt-5">
                                <div class="text-[11px] font-bold uppercase tracking-wider text-[#f59e0b]">Jam Operasional</div>
                                <p class="mt-1.5 text-xs leading-relaxed text-stone-300">Sen–Kam 13.00–00.00 · Jum 14.00–00.00 · Min 16.00–00.00 WITA<br>(Libur rutin tiap 2 minggu)</p>
                            </div>
                            <div class="border-t border-stone-800 pt-5">
                                <div class="text-[11px] font-bold uppercase tracking-wider text-[#f59e0b]">Kontak</div>
                                <p class="mt-1.5 text-sm font-bold text-white">081-338-719-808</p>
                                <a href="https://wa.me/6281338719808" target="_blank" rel="noopener" class="mt-3 inline-flex items-center gap-2 rounded-xl bg-[#f59e0b] px-4 py-2 text-xs font-bold text-[#14100d] transition hover:bg-[#fbbf24]">WhatsApp</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t border-stone-800/90 bg-[#100c09] py-5 text-center text-xs text-stone-400">
        © 2026 Mitetaki — Kedai Kopi &amp; Ruang Cerita di Jantung Kota Ende.
    </footer>
</div>

<script>
(() => {
    const heroSection = document.getElementById('home');
    let slides = [];
    try {
        slides = JSON.parse(heroSection?.dataset?.slides || '[]');
    } catch (_) {
        slides = [];
    }

    let slideIdx = 0;
    const bgImg = document.getElementById('hero-bg-img');
    const badgeEl = document.getElementById('hero-badge-text') || document.getElementById('hero-badge');
    const titleEl = document.getElementById('hero-title');
    const descEl = document.getElementById('hero-desc');
    const quoteEl = document.getElementById('hero-quote');
    const counterEl = document.getElementById('hero-counter');
    const dotsEl = document.getElementById('hero-dots');

    const renderSlide = (idx) => {
        if (!slides.length) return;
        slideIdx = (idx + slides.length) % slides.length;
        const s = slides[slideIdx];
        if (badgeEl) badgeEl.textContent = s.badge || '';
        if (titleEl) titleEl.textContent = s.title || '';
        if (descEl) descEl.textContent = s.desc || '';
        if (quoteEl) quoteEl.textContent = s.quote || '';
        if (counterEl) counterEl.textContent = s.counter || '';
        if (bgImg) {
            if (s.img) {
                bgImg.src = s.img;
                bgImg.classList.remove('hidden');
            } else {
                bgImg.removeAttribute('src');
                bgImg.classList.add('hidden');
            }
        }
        if (dotsEl) {
            dotsEl.innerHTML = slides
                .map((_, i) => i === slideIdx
                    ? '<span class="h-1 w-6 rounded-full bg-[#f59e0b]"></span>'
                    : '<span class="h-1 w-2 rounded-full bg-stone-600"></span>')
                .join('');
        }
    };

    document.getElementById('hero-prev')?.addEventListener('click', () => renderSlide(slideIdx - 1));
    document.getElementById('hero-next')?.addEventListener('click', () => renderSlide(slideIdx + 1));
})();
</script>