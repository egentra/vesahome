<!-- resources/views/layouts/main.blade.php -->

<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" @if(app()->getLocale() === 'ar') dir="rtl" @endif>

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="csrf-token" content="{{ csrf_token() }}">

{{-- =========================
TITLE
========================= --}}
<title>
{{ ($seo->seo_title ?? $product->name_translated ?? config('app.name')) }} | {{ config('app.name') }}
</title>

{{-- =========================
META DESCRIPTION
========================= --}}
<meta name="description"
content="{{ $seo->seo_description ?? 'VesaHome modern halı koleksiyonları ile yaşam alanlarınıza şıklık katıyor.' }}">

{{-- =========================
KEYWORDS
========================= --}}
@if(isset($seo->seo_keywords))
<meta name="keywords" content="{{ implode(',', $seo->seo_keywords) }}">
@endif

{{-- =========================
CANONICAL
========================= --}}
<link rel="canonical" href="{{ url()->current() }}">

{{-- =========================
ROBOTS
========================= --}}
<meta name="robots" content="index,follow">

{{-- =========================
OPEN GRAPH (Facebook / WhatsApp)
========================= --}}
<meta property="og:type" content="product">
<meta property="og:title" content="{{ $seo->seo_title ?? $product->name_translated ?? config('app.name') }}">
<meta property="og:description" content="{{ $seo->seo_description ?? '' }}">

@if(!empty($images[0]))
<meta property="og:image" content="{{ asset($images[0]) }}">
@endif

<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:site_name" content="{{ config('app.name') }}">

{{-- =========================
TWITTER CARD
========================= --}}
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $seo->seo_title ?? $product->name_translated ?? config('app.name') }}">
<meta name="twitter:description" content="{{ $seo->seo_description ?? '' }}">

@if(!empty($images[0]))
<meta name="twitter:image" content="{{ asset($images[0]) }}">
@endif

{{-- =========================
SCHEMA JSON (AI GENERATED)
========================= --}}

@stack('schema')

{{-- =========================
FAVICON
========================= --}}
<link rel="icon" href="{{ asset('assets/img/favicon.png') }}" type="image/png">

{{-- =========================
STYLES
========================= --}}
@vite(['resources/css/app.css','resources/js/app.js'])

<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

{{-- =========================
ICONS
========================= --}}
<link href="https://cdn.jsdelivr.net/npm/@mdi/font/css/materialdesignicons.min.css" rel="stylesheet">

</head>

<body class="dark:bg-title">

    <!-- Preloader Start-->
    <div id="preloader"
        class="preloader-wrapper w-full h-screen fixed bg-white dark:bg-title flex items-center justify-center z-[999999] top-0 left-0">
        <div class="flex flex-col items-center justify-center gap-4">
            <img src="{{ asset('assets/img/footer-logo.svg') }}"
                alt="VesaHome Logo"
                class="w-[190px] sm:w-[240px] animate-pulse">
            <span class="text-sm tracking-[0.2em] uppercase text-title/70 dark:text-white/70">
                Loading
            </span>
        </div>
    </div>
    <!-- Preloader Start-->

    @include('includes.navbar')

    <!-- Main Content -->
    <div class="content">
        @yield('content')
    </div>

    @include('includes.footer')

    <!-- Back to top -->
    <a href="#" onclick="topFunction()" id="back-to-top"
        class="back-to-top fixed hidden text-lg rectangle-full z-10 bottom-5 end-5 h-9 w-9 text-center bg-[#bb976d] text-white leading-9"><i
            class="mdi mdi-arrow-up"></i></a>
    <!-- Back to top -->

    <script>
        // Suppress noisy debug logs from vendor scripts.
        (function () {
            try {
                const original = console.log;
                console.log = function (...args) {
                    if (args && args[0] === 'update called') return;
                    return original.apply(console, args);
                };
            } catch (e) {
                // ignore
            }
        })();
    </script>
    <script src="{{ asset('assets/js/scripts.js') }}"></script>
    <script src="{{ asset('assets/js/base.js') }}"></script>
    @stack('scripts')

</body>

</html>
