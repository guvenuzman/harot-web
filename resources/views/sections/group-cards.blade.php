@php($bgs = ['#EAF2B8', '#E3EFD3', '#F6E3DC', '#F7EDC8', '#DDEDF0', '#EFE3EE'])
<div class="grid auto-340">
  @foreach ($groups as $i => $g)
    <a class="card" href="{{ lroute('group', $g) }}">
      <div class="ph" style="background:{{ $g->bg_color ?: $bgs[$i % count($bgs)] }}"><img src="{{ upload_url($g->image) }}" alt="{{ $g->t('name') }}" loading="lazy" width="400" height="300"></div>
      <div class="cb"><h3>{{ $g->t('name') }}</h3><p>{{ $g->t('summary') }}</p><span class="more">{{ __('Detaylı bilgi') }} <span class="arr" aria-hidden="true">→</span></span></div>
    </a>
  @endforeach
</div>
