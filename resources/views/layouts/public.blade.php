<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- SEO --}}
    <title>@yield('title', 'SMK Darul Amal Babelan Bekasi')</title>
    <meta name="description" content="@yield('meta_description', 'SMK Darul Amal Babelan Bekasi – sekolah kejuruan terakreditasi A.')">
    <meta property="og:title"       content="@yield('title', 'SMK Darul Amal')">
    <meta property="og:description" content="@yield('meta_description', '')">
    <meta property="og:image"       content="@yield('og_image', asset('images/hero/hero-banner-smk-darul-amal-2025.webp'))">
    <meta property="og:type"        content="website">
    <meta name="theme-color"        content="#0B1F3A">
    <link rel="icon" type="image/png" href="{{ asset('images/branding/favicon-smk-darul-amal.webp') }}">

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600;1,700&family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">

    {{-- Tailwind CSS CDN with Custom Institutional Theme --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        navy: {
                            950: '#060F1F',
                            900: '#0B1F3A',
                            800: '#132F56',
                            700: '#1B3D6E',
                            600: '#1E4D8C',
                        },
                        gold: {
                            900: '#7A5410',
                            800: '#A1761E',
                            700: '#C89B3C',
                            600: '#D4AA52',
                            100: '#FBF6E8',
                            50:  '#FDFAF2',
                        },
                        ivory: {
                            100: '#FAF8F3',
                            200: '#F3EFE6',
                            300: '#E5E0D5',
                        },
                        site: {
                            bg: '#FAF8F3',
                            text: '#0F172A',
                            body: '#334155',
                            muted: '#64748B',
                            border: '#E5E0D5',
                            success: '#15803D',
                            warning: '#B45309',
                            danger: '#B91C1C',
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        editorial: ['"Playfair Display"', 'Georgia', 'serif'],
                    }
                }
            }
        }
    </script>

    {{-- Alpine.js --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @stack('head')
</head>
<body class="bg-ivory-100 text-site-text font-sans antialiased selection:bg-gold-700 selection:text-white">

    {{-- Skip to main content (accessibility) --}}
    <a href="#main-content"
       class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:px-4 focus:py-2 focus:bg-gold-700 focus:text-navy-950 focus:rounded-md focus:text-sm focus:font-semibold">
        Langsung ke konten utama
    </a>

    {{-- Navbar --}}
    <x-site.navbar />

    {{-- Page Content --}}
    <main id="main-content">
        @yield('content')
    </main>

    {{-- Footer --}}
    <x-site.footer />

    @stack('scripts')
</body>
</html>
