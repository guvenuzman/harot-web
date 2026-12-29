@php($r = request()->route()?->getName() ?? '')
<header class="wrap header">
  <a class="brand" href="{{ lroute('home') }}">
    <img src="{{ asset('img/harot-logo.png') }}" alt="" width="52" height="52">
    <span class="d">Harot<small>{{ __('Kozmetik') }}</small></span>
    <span class="sr-only">{{ __('Ana sayfa') }}</span>
  </a>
  <nav class="nav" id="main-nav" aria-label="{{ __('Ana menü') }}">
    @foreach (['production' => __('Fason üretim'), 'groups' => __('Ürün grupları'), 'quality' => __('Kalite'), 'about' => __('Kurumsal'), 'contact' => __('İletişim')] as $name => $label)
      <a href="{{ lroute($name) }}" @if (str_ends_with($r, '.'.$name) || ($name === 'groups' && str_ends_with($r, '.group'))) aria-current="page" @endif>{{ $label }}</a>
    @endforeach
    <div class="nav-langs">@include('partials.langs')</div>
  </nav>
  <div class="header-langs">@include('partials.langs')</div>
  <button class="menu-btn" type="button" aria-expanded="false" aria-controls="main-nav">{{ __('Menü') }}</button>
  <a class="btn btn-gold" href="{{ lroute('quote') }}">{{ __('Teklif al') }}</a>
</header>
