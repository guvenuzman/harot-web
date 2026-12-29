@extends('layouts.site', ['title' => $group->t('name'), 'description' => $group->t('summary')])

@section('hero')
@include('partials.page-head', ['eyebrow' => __('Ürün grupları'), 'heading' => $group->t('name'), 'intro' => $group->t('summary'), 'crumbs' => [__('Ürün grupları') => lroute('groups')]])
@endsection

@section('content')
<section class="sec reveal">
  <div class="wrap grid g-hero" style="align-items:start">
    <div class="prose">
      {!! $group->t('body') ?: '<p>'.e(__('Bu grupta hazır formüllerimiz ve size özel formül seçeneğimiz var. Ayrıntılar için teklif formunu doldurun.')).'</p>' !!}
      <p class="group-cta"><a class="btn btn-primary" href="{{ lroute('quote', ['urun' => $group->slug]) }}">{{ __('Bu grup için teklif alın') }}</a></p>
    </div>
    <div class="group-visual" style="background:{{ $group->bg_color ?: '#EAF2B8' }}">
      <img src="{{ upload_url($group->image) }}" alt="{{ $group->t('name') }}" width="600" height="450">
    </div>
  </div>
</section>
@if ($others->count())
<section class="sec bg-lime reveal">
  <div class="wrap">
    <h2 class="h2" style="margin-bottom:36px">{{ __('Diğer ürün grupları') }}</h2>
    @include('sections.group-cards', ['groups' => $others])
  </div>
</section>
@endif
@endsection
