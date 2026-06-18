{{-- resources/views/layouts/public.blade.php
  Master layout — faithful conversion of the reference design.
  Slots: $title, $description, $seo (from Phase 1 SeoService), $slot
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? ($seo->title ?? 'ToolNester — One Stop Tool Platform') }}</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('images/logo/logo.png') }}">
    <meta name="description"
        content="{{ $description ?? ($seo->description ?? 'Free online tools for developers, designers, and creators.') }}">

    {{-- Phase 1 SEO partial (canonical, OG, Twitter, JSON-LD) --}}
    @includeWhen(View::exists('partials.seo-meta'), 'partials.seo-meta')

    {{-- Design system (CDN per user choice) --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#7c3aed',
                        'primary-dark': '#6d28d9'
                    },
                    fontFamily: {
                        inter: ['Inter', 'sans-serif']
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="{{ asset('css/toolnester.css') }}">

    {{-- Livewire 4 --}}
    @livewireStyles
</head>

<body class="light bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-200">

    @include('partials.header')
    @include('partials.mobile-menu')
    @include('partials.mobile-sidebar')
    <div id="mobileSidebarOverlay" class="mobile-sidebar-overlay" data-action="close-sidebar"></div>

    {{ $slot ?? '' }}
    @yield('content')

    @include('partials.footer')

    {{-- Scroll to top --}}
    <div id="scrollToTop" class="scroll-to-top" data-action="scroll-top" aria-label="Scroll to top">
        <i class="fas fa-chevron-up"></i>
    </div>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="{{ asset('js/toolnester.js') }}" defer></script>
    @livewireScripts
    @stack('scripts')
</body>

</html>
