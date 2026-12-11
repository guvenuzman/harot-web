@extends('layouts.site', ['title' => __('Teklif al'), 'description' => __('Fason kozmetik üretimi için teklif formu. Ürün tipi ve adedi seçin, ekibimiz size dönsün.')])

@section('hero')
@include('partials.page-head', ['eyebrow' => __('Teklif al'), 'heading' => __('Üretim teklifi alın'), 'intro' => __('Formu doldurun, ekibimiz en kısa sürede size dönsün.')])
@endsection

@section('content')
<section class="sec">
  <div class="wrap grid g-form">
    <div>
      <h2 class="h3 d" style="margin-bottom:16px">{{ __('Sonrasında ne olur?') }}</h2>
      <ol class="muted" style="margin:0 0 28px;padding-inline-start:20px;display:grid;gap:8px">
        <li>{{ __('Talebinizi inceler, ürün ve adet için sizi ararız.') }}</li>
        <li>{{ __('Hazır formül ya da özel formül için numune hazırlarız.') }}</li>
        <li>{{ __('Numune onayından sonra ambalaj, fiyat ve termin netleşir.') }}</li>
      </ol>
      @include('sections.contact-lines')
    </div>
    @include('sections.quote-form', ['groups' => $groups])
  </div>
</section>
@endsection
