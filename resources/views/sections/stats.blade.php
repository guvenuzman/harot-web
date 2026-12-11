@php
    $items = collect((array) setting('stats.items', []))->map(fn ($i) => [$i['value'] ?? '', $i['label'][app()->getLocale()] ?? ($i['label'][config('site.default_locale')] ?? '')])->filter(fn ($i) => $i[0] !== '');
    if ($items->isEmpty()) {
        $items = collect([
            ['30+', __('yıllık üretim tecrübesi')],
            [(string) \App\Models\Country::visible()->count(), __('ihracat ülkesi')],
            ['GMP', __('ISO 22716 belgeli tesis')],
        ]);
    }
@endphp
<div class="stats">
  @foreach ($items as [$v, $l])
    <div class="stat"><div class="d">{{ $v }}</div><div>{{ $l }}</div></div>
  @endforeach
</div>
