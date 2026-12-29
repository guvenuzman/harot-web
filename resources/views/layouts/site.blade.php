@php
    $loc = app()->getLocale();
    $dir = config("site.locales.$loc.dir", 'ltr');
    $alts = alternate_urls();
    $pageTitle = trim(($title ?? '') !== '' ? $title.' · '.config('app.name') : (tsetting('seo.title', __('Harot Kozmetik · Fason kozmetik üretimi'))));
    $pageDesc = $description ?? tsetting('seo.description', __('1995\'ten beri cilt, saç, vücut bakımı ve sabun ürünlerinde fason üretim. Hazır formül ya da size özel formül, ambalajdan sevkiyata tek çatı altında.'));
    $ogImage = upload_url(setting('seo.og_image')) ?? asset('img/icon-512.png');
@endphp
<!doctype html>
<html lang="{{ $loc }}" dir="{{ $dir }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $pageTitle }}</title>
<meta name="description" content="{{ $pageDesc }}">
<link rel="canonical" href="{{ url()->current() }}">
@foreach ($alts as $code => $href)
<link rel="alternate" hreflang="{{ $code }}" href="{{ $href }}">
@endforeach
@isset($alts[config('site.default_locale')])
<link rel="alternate" hreflang="x-default" href="{{ $alts[config('site.default_locale')] }}">
@endisset
<meta property="og:type" content="website">
<meta property="og:site_name" content="{{ config('app.name') }}">
<meta property="og:title" content="{{ $pageTitle }}">
<meta property="og:description" content="{{ $pageDesc }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="{{ $ogImage }}">
<meta property="og:locale" content="{{ ['tr' => 'tr_TR', 'en' => 'en_US', 'ar' => 'ar_AR', 'ru' => 'ru_RU'][$loc] ?? $loc }}">
<meta name="theme-color" content="#18210F">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('img/icon-32.png') }}">
<link rel="apple-touch-icon" href="{{ asset('img/icon-180.png') }}">
@if ($loc === 'ar')
<link rel="preload" href="{{ asset('fonts/cairo-arabic.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="{{ asset('fonts/noto-naskh-arabic.woff2') }}" as="font" type="font/woff2" crossorigin>
@elseif ($loc === 'ru')
<link rel="preload" href="{{ asset('fonts/manrope-400-700-cyrillic.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="{{ asset('fonts/cormorant-garamond-cyrillic.woff2') }}" as="font" type="font/woff2" crossorigin>
@else
<link rel="preload" href="{{ asset('fonts/manrope-400-700-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="{{ asset('fonts/cormorant-garamond-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
@endif
<link rel="stylesheet" href="{{ asset('css/fonts.css') }}?v={{ filemtime(public_path('css/fonts.css')) }}">
<link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}">
@php
    $orgLd = [
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => 'Harot Kozmetik',
        'url' => url('/'),
        'logo' => asset('img/icon-512.png'),
        'foundingDate' => '1995',
        'email' => setting('contact.email', 'info@harotkozmetik.com'),
        'telephone' => setting('contact.phone', '+90 242 321 48 35'),
        'address' => ['@type' => 'PostalAddress', 'streetAddress' => 'Topçular, Aspendos Blv. No:157', 'postalCode' => '07300', 'addressLocality' => 'Muratpaşa', 'addressRegion' => 'Antalya', 'addressCountry' => 'TR'],
        'sameAs' => array_values(array_filter((array) setting('social', []))),
    ];
@endphp
<script type="application/ld+json">{!! json_encode($orgLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@stack('head')
</head>
<body class="theme-luxe">
<script>document.documentElement.classList.add('js');</script>
<a class="skip" href="#main">{{ __('İçeriğe geç') }}</a>
@include('partials.topbar')
<div class="site-header" id="site-header">
  @include('partials.header')
</div>
@yield('hero')
<main id="main">
@yield('content')
</main>
@include('partials.footer')
<a class="wa" href="{{ wa_link(__('Merhaba, fason üretim hakkında bilgi almak istiyorum.')) }}" target="_blank" rel="noopener" aria-label="{{ __('WhatsApp ile yazın') }}"><svg aria-hidden="true" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21l1.7-5A8.5 8.5 0 1 1 8 19.4L3 21z"/><path d="M9 9.5c0 3 2.5 5.5 5.5 5.5l1.2-1.2-1.7-1-1 .7c-1-.4-1.8-1.2-2.2-2.2l.7-1-1-1.7z" fill="#FFFFFF" stroke="none"/></svg></a>
<dialog class="lightbox" id="lightbox" aria-label="{{ __('Belge görseli') }}"><button class="close" type="button" aria-label="{{ __('Kapat') }}">×</button><img alt=""></dialog>
<script src="{{ asset('js/site.js') }}?v={{ filemtime(public_path('js/site.js')) }}" defer></script>
</body>
</html>
