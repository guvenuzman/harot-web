{{-- İç sayfa başlığı: $heading, isteğe bağlı $intro, $eyebrow, $crumbs (ad => adres) --}}
<section class="page-head">
  <svg class="hero-arc" aria-hidden="true" viewBox="0 0 1440 500" preserveAspectRatio="none"><path d="M900 620 C 760 380, 920 120, 1180 90 S 1560 240, 1400 520" fill="none" stroke="#D7E07A" stroke-width="44" stroke-linecap="round" opacity=".6"/></svg>
  @include('partials.header')
  <div class="wrap">
    <div class="title">
      <nav class="crumbs" aria-label="{{ __('Konum') }}"><a href="{{ lroute('home') }}">{{ __('Ana sayfa') }}</a>@foreach ($crumbs ?? [] as $label => $href) / <a href="{{ $href }}">{{ $label }}</a>@endforeach</nav>
      @isset($eyebrow)<p class="eyebrow">{{ $eyebrow }}</p>@endisset
      <h1 class="h1 d">{{ $heading }}</h1>
      @isset($intro)<p class="lead">{{ $intro }}</p>@endisset
    </div>
  </div>
</section>
