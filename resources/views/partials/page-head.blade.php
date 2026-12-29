{{-- İç sayfa başlığı: $heading, isteğe bağlı $intro, $eyebrow, $crumbs (ad => adres) --}}
<section class="page-head">
  <div class="wrap">
    <div class="title reveal">
      <nav class="crumbs" aria-label="{{ __('Konum') }}"><a href="{{ lroute('home') }}">{{ __('Ana sayfa') }}</a>@foreach ($crumbs ?? [] as $label => $href) / <a href="{{ $href }}">{{ $label }}</a>@endforeach</nav>
      @isset($eyebrow)<p class="eyebrow">{{ $eyebrow }}</p>@endisset
      <h1 class="h1">{{ $heading }}</h1>
      @isset($intro)<p class="lead">{{ $intro }}</p>@endisset
    </div>
  </div>
</section>
