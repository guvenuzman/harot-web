@extends('layouts.site', ['title' => __('İletişim')])

@section('hero')
@include('partials.page-head', ['eyebrow' => __('İletişim'), 'heading' => __('Bize ulaşın'), 'intro' => __('Fason üretim, numune ve ihracat için ekibimizle doğrudan görüşebilirsiniz.')])
@endsection

@section('content')
<section class="sec">
  <div class="wrap grid g2">
    <div class="panel panel-lime">
      <h2 class="h3 d" style="margin-bottom:20px">Harot Kozmetik</h2>
      @include('sections.contact-lines')
      <p style="margin:24px 0 0">{!! nl2br(e(setting('contact.address', "Topçular, Aspendos Blv. No:157\n07300 Muratpaşa / Antalya"))) !!}</p>
      <p class="muted" style="margin:8px 0 0">{{ tsetting('contact.hours', __('Pzt–Cuma 09:00–17:00')) }}</p>
      <div style="display:flex;flex-wrap:wrap;gap:14px;margin-top:28px">
        <a class="btn btn-primary" href="{{ lroute('quote') }}">{{ __('Üretim teklifi alın') }}</a>
        <a class="btn btn-ghost" href="{{ setting('contact.maps_url', 'https://www.google.com/maps/search/?api=1&query='.rawurlencode('Topçular, Aspendos Blv. No:157, 07300 Muratpaşa/Antalya')) }}" target="_blank" rel="noopener">{{ __('Yol tarifi al') }}</a>
      </div>
    </div>
    <div class="panel panel-dark dark" style="display:flex;flex-direction:column;justify-content:center">
      <p class="eyebrow">{{ __('Markamız') }}</p>
      <h2 class="h3 d" style="margin-bottom:14px">Harem's Ottoman</h2>
      <p class="muted" style="margin:0 0 24px">{{ __('Bayilik ve distribütörlük başvuruları için Harem\'s Kozmetik sitesini ziyaret edin.') }}</p>
      <a class="link" style="color:var(--arc)" href="https://haremskozmetik.com" rel="noopener">haremskozmetik.com →</a>
    </div>
  </div>
</section>
@endsection
