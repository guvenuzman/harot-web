@extends('layouts.site', ['title' => __('Kalite ve belgeler'), 'description' => __('ISO 22716 GMP, ISO 9001, helal kozmetik ve diğer kalite belgelerimiz.')])

@section('hero')
@include('partials.page-head', ['eyebrow' => __('Kalite'), 'heading' => __('Kalite ve güven belgelerimiz'), 'intro' => __('Üretimimiz uluslararası standartlara göre belgelidir. Her partiden numune alınır, testleri yapılmadan sevkiyat yapılmaz.')])
@endsection

@section('content')
<section class="sec"><div class="wrap">@include('sections.certificates')</div></section>
<section class="sec dark">
  <div class="wrap grid g3">
    @foreach ([[__('Hammadde kontrolü'), __('Gelen her hammadde, üretime alınmadan önce belgesi ve analiziyle kontrol edilir.')], [__('Üretim içi kontrol'), __('Dolum ve etiketleme sırasında ağırlık, sızdırmazlık ve görünüm kontrolleri yapılır.')], [__('Parti numunesi'), __('Her partiden şahit numune saklanır; ürün izlenebilirliği parti numarasıyla sağlanır.')]] as [$t, $d])
      <div><h2 class="d" style="font-size:30px;line-height:34px;color:var(--arc);margin-bottom:10px">{{ $t }}</h2><p class="muted" style="margin:0">{{ $d }}</p></div>
    @endforeach
  </div>
</section>
@endsection
