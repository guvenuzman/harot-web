@extends('layouts.site', ['title' => __('Kurumsal'), 'description' => $page?->t('seo_description') ?: __('1995\'ten bu yana kozmetik üreten Harot Kozmetik: üretim tesisimiz, ihracat ülkelerimiz ve fuarlarımız.')])

@section('hero')
@include('partials.page-head', ['eyebrow' => __('1995\'ten bu yana'), 'heading' => $page?->t('title') ?: __('Hakkımızda'), 'intro' => $page?->t('excerpt') ?: __('Otuz yılı aşkın üretim tecrübemizle, dünyanın dört bir yanındaki markalar için kozmetik üretiyoruz.')])
@endsection

@section('content')
<section class="sec">
  <div class="wrap grid g-hero" style="align-items:start">
    <div class="prose">
      {!! $page?->t('body') ?: '<p>'.e(__('Harot Kozmetik 1995 yılında kuruldu. Cilt bakımı, saç bakımı, sabun ve vücut bakım ürünlerinde kendi markalarımızın yanı sıra yurt içi ve yurt dışındaki pek çok firmaya fason üretim yapıyoruz.')).'</p>' !!}
    </div>
    @include('sections.stats-light')
  </div>
</section>

<section class="sec dark" id="tesis">
  <div class="wrap grid g-hero">
    <div>
      <p class="eyebrow">{{ __('Üretim tesisimiz') }}</p>
      <h2 class="h2 d" style="margin-bottom:20px">{{ $facility?->t('title') ?: __('Güvenli, hijyenik ve yüksek teknolojili üretim') }}</h2>
      <div class="prose muted">{!! $facility?->t('body') ?: '<p>'.e(__('Tesisimizde otomatik dolum hatları, kalite kontrol laboratuvarı ve paketleme birimi bulunur. Üretim, ISO 22716 iyi üretim uygulamalarına göre yapılır.')).'</p>' !!}</div>
    </div>
    <div class="hero-media">@include('sections.production-video')</div>
  </div>
</section>

<section class="sec">
  <div class="wrap grid g-map">
    @include('sections.export-map')
    <div class="panel panel-lime" id="fuarlar">
      <p class="eyebrow">{{ __('Fuarlar') }}</p>
      <h2 class="h3 d" style="margin-bottom:14px">{{ __('Beauty Istanbul\'da buluşalım') }}</h2>
      <p style="margin:0 0 20px;color:var(--text-2)">{{ __('Beauty Istanbul fuarlarının neredeyse hepsinde stant açtık. Bir sonraki fuarda standımıza bekleriz.') }}</p>
      @foreach ($fairs as $f)
        <div style="border-top:1px solid var(--arc);padding-top:14px;margin-top:14px">
          <b>{{ $f->t('title') }}</b>@if ($f->date) · {{ $f->date->translatedFormat('F Y') }}@endif
          @if (! empty($f->images))<div class="grid" style="grid-template-columns:repeat(3,1fr);gap:8px;margin-top:10px">@foreach (array_slice($f->images, 0, 3) as $img)<a href="{{ upload_url($img) }}" data-lightbox><img src="{{ upload_url($img) }}" alt="{{ $f->t('title') }}" loading="lazy" style="aspect-ratio:1;object-fit:cover;border-radius:10px"></a>@endforeach</div>@endif
        </div>
      @endforeach
    </div>
  </div>
</section>

@if ($references->count())
<section class="sec bg-lime">
  <div class="wrap">
    <h2 class="h2 d" style="margin-bottom:40px">{{ __('Referanslarımız') }}</h2>
    <div class="grid auto-170" style="align-items:center">
      @foreach ($references as $r)<div style="background:#fff;border-radius:var(--r-md);padding:20px">@if ($r->logo)<img src="{{ upload_url($r->logo) }}" alt="{{ $r->name }}" loading="lazy" style="max-height:60px;margin:auto">@else<b>{{ $r->name }}</b>@endif</div>@endforeach
    </div>
  </div>
</section>
@endif
@endsection
