@extends('layouts.site')

@section('hero')
<section class="hero">
  <svg class="hero-arc" aria-hidden="true" viewBox="0 0 1440 900" preserveAspectRatio="none"><path d="M760 980 C 520 620, 700 180, 1080 120 S 1560 380, 1300 760" fill="none" stroke="#D7E07A" stroke-width="54" stroke-linecap="round" opacity=".7"/></svg>
  @include('partials.header')
  <div class="wrap hero-body grid g-hero">
    <div>
      <p class="eyebrow">{{ tsetting('home.eyebrow', __('1995\'ten bu yana')) }}</p>
      <h1 class="h1 d">{{ tsetting('home.title', __('Markanız için profesyonel kozmetik üretimi')) }}</h1>
      <p class="lead">{{ tsetting('home.lead', __('Cilt, saç, vücut bakımı ve hamam ürünlerinde fason üretim. Hazır formüllerimizden seçin ya da size özel formülü birlikte geliştirelim. Formülden kolilemeye kadar tek çatı altında.')) }}</p>
      <div class="actions">
        <a class="btn btn-primary" href="{{ lroute('quote') }}">{{ tsetting('home.cta', __('Üretim teklifi alın')) }}</a>
        <a class="btn btn-ghost" href="{{ wa_link(__('Merhaba, fason üretim hakkında bilgi almak istiyorum.')) }}" target="_blank" rel="noopener">{{ __('WhatsApp ile yazın') }}</a>
      </div>
      <div class="chips">
        @foreach ($certificates->take(3) as $c)<span class="chip">{{ $c->t('name') }}</span>@endforeach
        @if ($countries->count())<span class="chip">{{ __(':count ülkeye ihracat', ['count' => $countries->count()]) }}</span>@endif
      </div>
    </div>
    <div class="hero-media">
      @include('sections.production-video')
      <div class="float-card">
        <img src="{{ asset('img/kavanoz.webp') }}" alt="" width="200" height="150" loading="lazy">
        <b>{{ __('Kavanoz, tüp, damlalık, şişe') }}</b><span>{{ __('Ambalaj tedariki dahil') }}</span>
      </div>
    </div>
  </div>
</section>
@endsection

@section('content')
<section class="sec dark">
  <div class="wrap">
    <p class="d quote-big">“{{ __('Yenilikçi üretim merkezi: güvenli, hijyenik ve yüksek teknolojili kozmetik fabrikası') }}”</p>
    <div class="grid g3">
      @foreach ([['dolum', __('Otomatik dolum'), __('Serum, krem ve şampuan hatları')], ['kalite-kontrol', __('Kalite kontrol'), __('Her partide numune ve test')], ['paketleme', __('Paketleme'), __('Kutulama, kolileme, paletleme')]] as [$img, $t, $d])
        <figure class="shot"><img src="{{ asset("img/$img.webp") }}" alt="" loading="lazy" width="400" height="440"><figcaption><div class="d">{{ $t }}</div><span>{{ $d }}</span></figcaption></figure>
      @endforeach
    </div>
    @include('sections.stats')
  </div>
</section>

<section class="sec">
  <div class="wrap">
    <div class="grid g-head">
      <h2 class="h2 d">{{ __('Üretebildiğimiz ürün grupları') }}</h2>
      <p class="muted" style="margin:0;max-width:460px">{{ __('Her gruptan hazır formüllerimiz var. Markanıza özel içerik, doku ve koku da geliştiriyoruz.') }}</p>
    </div>
    @include('sections.group-cards', ['groups' => $groups])
  </div>
</section>

<section class="sec-tight">
  <div class="wrap">
    @include('sections.two-paths')
  </div>
</section>

<section class="sec bg-lime">
  <div class="wrap">
    <h2 class="h2 d" style="text-align:center;margin-bottom:56px">{{ __('6 adımda markanızın ürünü') }}</h2>
    @include('sections.steps')
  </div>
</section>

@if ($certificates->count())
<section class="sec">
  <div class="wrap">
    <div class="grid g-head" style="margin-bottom:44px">
      <h2 class="h2 d">{{ __('Kalite ve güven belgelerimiz') }}</h2>
      <p class="muted" style="margin:0">{{ __('Üretimimiz uluslararası standartlara göre belgelidir. Belgeye tıklayınca büyük hali açılır.') }}</p>
    </div>
    @include('sections.certificates')
  </div>
</section>
@endif

<section class="sec-tight">
  <div class="wrap grid g-map">
    @include('sections.export-map')
    <div class="panel panel-lime" style="display:flex;flex-direction:column">
      <p class="eyebrow">{{ __('Fuarlar') }}</p>
      <h2 class="h3 d" style="margin-bottom:14px">{{ $fair?->t('title') ?: __('Beauty Istanbul\'da buluşalım') }}</h2>
      <p style="margin:0 0 20px;color:var(--text-2)">{{ $fair ? strip_tags($fair->t('body')) : __('Beauty Istanbul fuarlarının neredeyse hepsinde stant açtık. Bir sonraki fuarda standımıza bekleriz.') }}</p>
      @if ($fair && ! empty($fair->images))
        <img class="fair-ph" src="{{ upload_url($fair->images[0]) }}" alt="{{ $fair->t('title') }}" loading="lazy">
      @endif
      <a class="link" href="{{ lroute('about') }}#fuarlar" style="margin-top:20px">{{ __('Fuarlarımız') }} →</a>
    </div>
  </div>
</section>

@if ($faqs->count())
<section class="sec bg-lime" style="margin-top:var(--sec)">
  <div class="wrap grid g-side">
    <div>
      <h2 class="h2 d">{{ __('Sık sorulan sorular') }}</h2>
      <p style="margin-top:20px"><a class="link" href="{{ lroute('production') }}#sss">{{ __('Tüm sorular') }} →</a></p>
    </div>
    @include('sections.faq')
  </div>
</section>
@endif

<section class="sec" id="teklif">
  <div class="wrap grid g-form">
    @include('sections.quote-intro')
    @include('sections.quote-form', ['groups' => $groups])
  </div>
</section>
@endsection
