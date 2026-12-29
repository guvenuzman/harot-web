@extends('layouts.site', ['title' => __('Fason üretim'), 'description' => $page?->t('seo_description') ?: __('Hazır formülden ya da size özel formülle fason kozmetik üretimi: numune, ambalaj, dolum, kalite kontrol ve sevkiyat.')])

@section('hero')
@include('partials.page-head', ['eyebrow' => __('Fason üretim'), 'heading' => $page?->t('title') ?: __('Formülden kolilemeye tek çatı altında'), 'intro' => $page?->t('excerpt') ?: __('Markanızın ürününü hazır formüllerimizden ya da size özel geliştirdiğimiz formülle üretiyoruz. Ambalaj tedariki, etiket, dolum ve sevkiyat dahil.')])
@endsection

@section('content')
<section class="sec">
  <div class="wrap grid g-hero">
    <div>
      @if ($page?->t('body'))
        <div class="prose">{!! $page->t('body') !!}</div>
      @else
        <div class="prose">
          <p>{{ __('1995\'ten bu yana kozmetik üretiyoruz. Bugün cilt bakımından sabuna, güneş koruyucudan saç bakımına geniş bir yelpazede kendi markasını kurmak isteyen firmalara fason üretim hizmeti veriyoruz.') }}</p>
          <p>{{ __('Üretimin her adımında yanınızdayız: formülün seçilmesi ya da geliştirilmesi, numune, ambalaj ve etiket, yasal dosyalar, dolum, kalite kontrol ve sevkiyat.') }}</p>
        </div>
      @endif
      <div class="actions" style="display:flex;flex-wrap:wrap;gap:14px;margin-top:28px">
        <a class="btn btn-primary" href="{{ lroute('quote') }}">{{ __('Üretim teklifi alın') }}</a>
        <a class="btn btn-ghost" href="{{ lroute('groups') }}">{{ __('Ürün grupları') }}</a>
      </div>
    </div>
    <div class="hero-media">@include('sections.production-video')</div>
  </div>
</section>

<section class="sec-tight"><div class="wrap">@include('sections.two-paths')</div></section>

<section class="sec bg-lime">
  <div class="wrap">
    <h2 class="h2 d" style="text-align:center;margin-bottom:56px">{{ __('6 adımda markanızın ürünü') }}</h2>
    @include('sections.steps')
  </div>
</section>

<section class="sec dark">
  <div class="wrap">
    <div class="grid g3">
      @foreach ([['otomatik-dolum-v2', __('Otomatik dolum'), __('Serum, krem ve şampuan hatları')], ['kalite-kontrol-v2', __('Kalite kontrol'), __('Her partide numune ve test')], ['paketleme', __('Paketleme'), __('Kutulama, kolileme, paletleme')]] as [$img, $t, $d])
        <figure class="shot"><img src="{{ asset("img/$img.webp") }}" alt="" loading="lazy" width="400" height="440"><figcaption><div class="d">{{ $t }}</div><span>{{ $d }}</span></figcaption></figure>
      @endforeach
    </div>
    @include('sections.stats')
  </div>
</section>

@if ($faqs->count())
<section class="sec" id="sss">
  <div class="wrap grid g-side">
    <h2 class="h2 d">{{ __('Sık sorulan sorular') }}</h2>
    @include('sections.faq')
  </div>
</section>
@endif

<section class="sec bg-lime" id="teklif">
  <div class="wrap grid g-form">
    @include('sections.quote-intro')
    @include('sections.quote-form', ['groups' => $groups])
  </div>
</section>
@endsection
