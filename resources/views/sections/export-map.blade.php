@php
    $names = $countries->mapWithKeys(fn ($c) => [$c->iso2 => $c->t('name')])->all();
    $svg = \App\Support\WorldMap::svg($names, ['land' => '#3A4628', 'hi' => '#C9A227', 'pin' => '#F0D78C', 'ring' => '#F0D78C'], __(':count ülkeye ihracat haritası', ['count' => count($names)]));
@endphp
<div class="map-panel">
  <h2 class="h3 d" style="margin-bottom:20px">{{ __(':count ülkeye ihracat', ['count' => count($names)]) }}</h2>
  <div class="map-box">{!! $svg !!}</div>
  <ul class="country-list">
    @foreach ($names as $n)<li>{{ $n }}</li>@endforeach
  </ul>
</div>
