@php($legal = \App\Models\Page::where('is_active', true)->whereNotIn('slug', \App\Http\Controllers\SiteController::FIXED_PAGES)->orderBy('sort')->get())
<footer class="footer dark">
  <div class="wrap">
    <div class="cols">
      <div>
        <div class="brand-lockup">
          <img src="{{ asset('img/harot-logo.png') }}" alt="" width="48" height="48">
          <div class="d">Harot Kozmetik</div>
        </div>
        <p style="margin:10px 0 0">{{ __('1995\'ten beri dünyanın dört bir yanındaki markalar için kozmetik üretimi.') }}</p>
        @if ($social = array_filter((array) setting('social', [])))
        <div class="social">
          @foreach ($social as $net => $url)
            <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($net) }}">@include('partials.icon', ['name' => $net])</a>
          @endforeach
        </div>
        @endif
      </div>
      <div>
        <div class="t">{{ __('Fason üretim') }}</div>
        <ul>
          <li><a href="{{ lroute('production') }}">{{ __('Üretim süreci') }}</a></li>
          <li><a href="{{ lroute('groups') }}">{{ __('Ürün grupları') }}</a></li>
          <li><a href="{{ lroute('quality') }}">{{ __('Kalite ve belgeler') }}</a></li>
          <li><a href="{{ lroute('quote') }}">{{ __('Teklif al') }}</a></li>
        </ul>
      </div>
      <div>
        <div class="t">{{ __('Kurumsal') }}</div>
        <ul>
          <li><a href="{{ lroute('about') }}">{{ __('Hakkımızda') }}</a></li>
          <li><a href="{{ lroute('about') }}#tesis">{{ __('Üretim tesisimiz') }}</a></li>
          <li><a href="{{ lroute('about') }}#fuarlar">{{ __('Fuarlar') }}</a></li>
          <li><a href="{{ lroute('contact') }}">{{ __('İletişim') }}</a></li>
        </ul>
      </div>
      <div>
        <div class="t">{{ __('Adres') }}</div>
        <p style="margin:10px 0 0">{!! nl2br(e(setting('contact.address', "Topçular, Aspendos Blv. No:157\n07300 Muratpaşa / Antalya"))) !!}</p>
        <p style="margin:10px 0 0"><a href="mailto:{{ setting('contact.email', 'info@harotkozmetik.com') }}">{{ setting('contact.email', 'info@harotkozmetik.com') }}</a></p>
      </div>
    </div>
    <div class="bottom">
      <span>© {{ date('Y') }} Harot Kozmetik</span>
      @foreach ($legal as $p)<a href="{{ lroute('page', $p->slug) }}">{{ $p->t('title') }}</a>@endforeach
      <a href="https://haremskozmetik.com" rel="noopener">{{ __('Markamız: Harem\'s') }}</a>
    </div>
  </div>
</footer>
