@php
    $names = $countries->mapWithKeys(fn ($c) => [$c->iso2 => $c->t('name')])->all();
    $svg = \App\Support\WorldMap::svg($names, ['land' => '#5A6B43', 'hi' => '#D7E07A', 'pin' => '#F4F8DC', 'ring' => '#D7E07A'], __(':count ülkeye ihracat haritası', ['count' => count($names)]));
@endphp
<div class="map-panel">
  <h2 class="h3 d" style="margin-bottom:20px">{{ __(':count ülkeye ihracat', ['count' => count($names)]) }}</h2>
  <div class="map-box">{!! $svg !!}</div>
  <ul class="country-list">
    @foreach ($names as $n)<li>{{ $n }}</li>@endforeach
  </ul>
</div>
