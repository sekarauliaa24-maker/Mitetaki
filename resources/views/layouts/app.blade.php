<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mitetaki — Kedai Kopi & Ruang Cerita')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;500;600;700;800;900&family=Caveat:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        beige: '#F5EFE6',
                        ivory: '#FAF6F0',
                        coffee: '#2A1F1A',
                        sand: '#E8DFD3',
                        amber: { 400: '#FBBF24', 500: '#F59E0B', 600: '#D97706' },
                        charcoal: '#14100E',
                        'coffee-dark': '#1F1814',
                        'coffee-darker': '#2A201C',
                        cream: '#F5EFE6',
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                        display: ['"Playfair Display"', 'Georgia', 'serif'],
                        script: ['Caveat', 'cursive'],
                    },
                },
            },
        };
    </script>
</head>
<body class="bg-beige dark:bg-charcoal text-coffee dark:text-cream transition-colors duration-300">
    <x-navbar />

    <main>
        @yield('content')
    </main>

    <x-footer />

    @stack('scripts')
</body>
</html>