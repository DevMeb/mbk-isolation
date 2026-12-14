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
    {{-- $meta : titre, description et adresse de référence de la page (App\Seo\Pages, partagés par le
         middleware MetaDePage), sinon valeurs par défaut du site. Rendus par le serveur : les robots
         des réseaux sociaux, de Bing et des IA n'exécutent pas toujours le JavaScript --}}
    @php
        $meta ??= \App\Seo\Pages::parDefaut(request());
        // Rendu serveur (SSR) réussi : Vue a déjà produit ces balises (PublicLayout, sorties par
        // @inertiaHead) ; les rendre ici aussi les doublerait. Sans SSR (service absent ou en
        // panne), le Blade les rend. dispatch() est mis en cache pour la requête : @inertia et
        // @inertiaHead réutilisent la même réponse.
        $ssr = isset($page) ? app(\Inertia\Ssr\SsrState::class)->setPage($page)->dispatch() : null;
    @endphp
    @unless ($ssr)
    <link data-inertia="canonical" rel="canonical" href="{{ $meta['url'] }}">
    <title inertia>{{ $meta['title'] }}</title>
    <meta data-inertia="description" name="description" content="{{ $meta['description'] }}">
    <meta data-inertia="og:title" property="og:title" content="{{ $meta['title'] }}">
    <meta data-inertia="og:description" property="og:description" content="{{ $meta['description'] }}">
    <meta data-inertia="og:url" property="og:url" content="{{ $meta['url'] }}">
    <meta data-inertia="og:type" property="og:type" content="website">
    <meta data-inertia="twitter:title" name="twitter:title" content="{{ $meta['title'] }}">
    <meta data-inertia="twitter:description" name="twitter:description" content="{{ $meta['description'] }}">
    @endunless
    <meta property="og:locale" content="fr_FR">
    <meta property="og:site_name" content="{{ config('company.name') }}">
    @if (! empty($jsonLd))
        <script type="application/ld+json">{!! $jsonLd !!}</script>
    @endif
    <meta property="og:image" content="{{ url('/images/og-default.png') }}?v=4">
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
