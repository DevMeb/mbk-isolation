<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#001E36">
    {{-- ?v=N : à incrémenter à chaque changement de logo (fichiers servis en cache 1 an) --}}
    <link rel="icon" href="/favicon.svg?v=2" type="image/svg+xml">
    <link rel="icon" href="/favicon.ico?v=2" sizes="32x32">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png?v=2">
    {{-- Adresse de référence sans paramètres (ex. /devis?service=… → /devis) --}}
    <link rel="canonical" href="{{ url()->current() }}">
    <title inertia>MBK ISOLATION — Calorifuge aéraulique</title>
    <meta data-inertia="description" name="description" content="MBK ISOLATION réalise l'isolation thermique, acoustique et la protection incendie de vos réseaux aérauliques. Basés en Île-de-France, nous intervenons dans toute l'Europe.">
    <meta data-inertia="og:title" property="og:title" content="MBK ISOLATION — Calorifuge aéraulique">
    <meta data-inertia="og:description" property="og:description" content="MBK ISOLATION réalise l'isolation thermique, acoustique et la protection incendie de vos réseaux aérauliques. Basés en Île-de-France, nous intervenons dans toute l'Europe.">
    <meta data-inertia="og:type" property="og:type" content="website">
    <meta data-inertia="og:locale" property="og:locale" content="fr_FR">
    <meta data-inertia="og:site_name" property="og:site_name" content="MBK ISOLATION">
    <meta property="og:image" content="{{ url('/images/og-default.png') }}?v=3">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:card" content="summary_large_image">
    {{-- Mesure d'audience sans cookie, uniquement sur le site public et sur son vrai domaine.
         data-host-url : le script est servi depuis /assets/, sans cela il enverrait vers /assets/api/… --}}
    @if (filled(config('analytics.script_url')) && filled(config('analytics.site_id')) && ! request()->is('login', 'admin', 'admin/*'))
        <script defer src="{{ config('analytics.script_url') }}" data-website-id="{{ config('analytics.site_id') }}" data-host-url="{{ parse_url(config('analytics.script_url'), PHP_URL_SCHEME).'://'.parse_url(config('analytics.script_url'), PHP_URL_HOST) }}" data-domains="{{ parse_url(config('app.url'), PHP_URL_HOST) }}"></script>
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @inertiaHead
</head>
<body class="antialiased">
    @inertia
</body>
</html>
