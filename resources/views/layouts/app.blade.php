<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
     @php
        $metaTitle = trim($__env->yieldContent('title', config('brand.name') . ' | ' . config('brand.descriptor')));
        $metaDescription = trim($__env->yieldContent(
            'description',
            config('brand.full_name') . ': explore our journals, discover recent research and find guidance for manuscript submissions.',
        ));
        $metaImage = trim($__env->yieldContent('meta_image', asset('assets/brand-share.png')));
        $metaType = trim($__env->yieldContent('meta_type', 'website'));
        $metaRobots = trim($__env->yieldContent('meta_robots', request()->is('search', 'author/*', 'payments', 'manuscript', 'join-editor', 'join-reviewer') ? 'noindex,follow' : 'index,follow'));
        $canonicalUrl = url()->current();
        if (request()->is('archives/*/*/*') && isset($volume, $issue)) {
            $canonicalUrl .= '?i=' . $issue->id . '&v=' . $volume->id;
        }
    @endphp

    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="robots" content="{{ $metaRobots }}">
    <meta name="author" content="{{ config('brand.full_name') }}">
    <meta name="theme-color" content="{{ config('brand.theme_color') }}">
    <meta name="msapplication-TileColor" content="{{ config('brand.theme_color') }}">
    <meta name="msapplication-TileImage" content="{{ asset('fav/favicon-128x128.png') }}">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="{{ $metaTitle }}">

    <link rel="canonical" href="{{ $canonicalUrl }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('fav/favicon.ico') }}">
    <link rel="shortcut icon" href="{{ asset('fav/favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('fav/favicon-16x16.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('fav/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="48x48" href="{{ asset('fav/favicon-48x48.png') }}">
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('fav/favicon-64x64.png') }}">
    <link rel="icon" type="image/png" sizes="128x128" href="{{ asset('fav/favicon-128x128.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('fav/favicon-192x192.png') }}">
    <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('fav/favicon-512x512.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('fav/favicon-180x180.png') }}">
    <link rel="manifest" href="{{ asset('fav/site.webmanifest') }}">

    <meta property="og:locale" content="en_US">
    <meta property="og:type" content="{{ $metaType }}">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:site_name" content="{{ config('brand.name') }}">
    <meta property="og:image" content="{{ $metaImage }}">
    <meta property="og:image:alt" content="{{ $metaTitle }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $metaTitle }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    <meta name="twitter:image" content="{{ $metaImage }}">



    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400..700&family=Source+Serif+4:ital,opsz,wght@0,8..60,300..600;1,8..60,300..600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    {{-- Utility classes used by page content written in the admin panel --}}
    <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/dam.css') }}?v={{ filemtime(public_path('assets/css/dam.css')) }}">

    @unless (request()->is('article/*'))
        @include('partials.site-schema')
    @endunless
    @yield('meta_tags')
</head>

<body class="dam-site">
    <a class="dam-skip" href="#main-content">Skip to content</a>

    @include('partials.header')

    <main id="main-content">
        @yield('content')
    </main>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
