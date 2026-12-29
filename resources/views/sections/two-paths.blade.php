<div class="grid g2">
  <div class="panel panel-lime">
    <p class="eyebrow">{{ __('Yol 1') }}</p>
    <h3 class="h3" style="margin-bottom:14px">{{ __('Hazır formülden üretim') }}</h3>
    <p style="margin:0 0 28px;color:var(--text-2)">{{ __('Denenmiş formüllerimizden seçin, ambalajı ve etiketi markanıza göre hazırlayalım. Pazara en hızlı giriş yolu.') }}</p>
    <a class="link" href="{{ lroute('groups') }}">{{ __('Ürün gruplarını inceleyin') }} <span class="arr" aria-hidden="true">→</span></a>
  </div>
  <div class="panel panel-dark dark">
    <p class="eyebrow">{{ __('Yol 2') }}</p>
    <h3 class="h3" style="margin-bottom:14px">{{ __('Size özel formül') }}</h3>
    <p class="muted" style="margin:0 0 28px">{{ __('AR-GE ekibimizle içerik, doku ve kokuyu birlikte belirleyelim. Numune onayınızdan sonra üretime geçilir.') }}</p>
    <a class="link" href="{{ lroute('production') }}">{{ __('Üretim sürecimiz') }} <span class="arr" aria-hidden="true">→</span></a>
  </div>
</div>
<p class="audience">{{ __('Kimler için üretiyoruz: kendi markasını kuran girişimciler · e-ticaret satıcıları · eczane ve kozmetik zincirleri · otel ve SPA\'lar · ihracatçılar') }}</p>
