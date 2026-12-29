{{-- Fason teklif formu. $groups: ürün grupları --}}
<form class="form" id="form" method="post" action="{{ lroute('quote.store') }}" novalidate>
  @csrf
  @if (session('form_sent'))
    <div class="alert alert-ok" role="status" tabindex="-1" data-focus>{{ tsetting('forms.thanks', __('Teşekkürler, talebiniz bize ulaştı. Ekibimiz en kısa sürede size dönecek.')) }}</div>
  @elseif ($errors->any())
    <div class="alert alert-err" role="alert" tabindex="-1" data-focus>{{ __('Lütfen işaretli alanları kontrol edin.') }}</div>
  @endif
  <div class="hp" aria-hidden="true"><label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
  @foreach ([
      ['name', __('Ad soyad'), 'text', 'name', true],
      ['company', __('Firma'), 'text', 'organization', true],
      ['email', __('E-posta'), 'email', 'email', true],
      ['phone', __('Telefon'), 'tel', 'tel', true],
      ['country', __('Ülke'), 'text', 'country-name', false],
  ] as [$f, $label, $type, $ac, $req])
    <label class="field">
      <span>{{ $label }} @if ($req)<span class="req" aria-hidden="true">*</span>@endif</span>
      <input type="{{ $type }}" name="{{ $f }}" value="{{ old($f) }}" autocomplete="{{ $ac }}" @if ($req) required @endif @error($f) aria-invalid="true" aria-describedby="e-{{ $f }}" @enderror>
      @error($f)<span class="err" id="e-{{ $f }}">{{ $message }}</span>@enderror
    </label>
  @endforeach
  <label class="field">
    <span>{{ __('Ürün tipi') }} <span class="req" aria-hidden="true">*</span></span>
    <select name="product_type" required @error('product_type') aria-invalid="true" @enderror>
      <option value="">{{ __('Seçin') }}</option>
      @foreach ($groups as $g)<option value="{{ $g->slug }}" @selected(old('product_type', request('urun')) === $g->slug)>{{ $g->t('name') }}</option>@endforeach
      <option value="other" @selected(old('product_type') === 'other')>{{ __('Diğer / birden fazla') }}</option>
    </select>
    @error('product_type')<span class="err">{{ $message }}</span>@enderror
  </label>
  <label class="field">
    <span>{{ __('Tahmini adet') }} <span class="req" aria-hidden="true">*</span></span>
    <select name="quantity" required @error('quantity') aria-invalid="true" @enderror>
      <option value="">{{ __('Seçin') }}</option>
      @foreach (['1000-5000' => '1.000 – 5.000', '5000-20000' => '5.000 – 20.000', '20000+' => '20.000+', 'unknown' => __('Henüz bilmiyorum')] as $v => $l)
        <option value="{{ $v }}" @selected(old('quantity') === $v)>{{ $l }}</option>
      @endforeach
    </select>
    @error('quantity')<span class="err">{{ $message }}</span>@enderror
  </label>
  <label class="field">
    <span>{{ __('Formül') }}</span>
    <select name="has_formula">
      @foreach (['' => __('Seçin'), 'ready' => __('Hazır formülden üretim'), 'custom' => __('Size özel formül'), 'unsure' => __('Henüz karar vermedim')] as $v => $l)
        <option value="{{ $v }}" @selected(old('has_formula') === $v)>{{ $l }}</option>
      @endforeach
    </select>
  </label>
  <label class="field full">
    <span>{{ __('Mesajınız') }}</span>
    <textarea name="message" rows="4" maxlength="3000">{{ old('message') }}</textarea>
  </label>
  @include('partials.legal-note')
  <label class="check">
    <input type="checkbox" name="kvkk" value="1" required @checked(old('kvkk')) @error('kvkk') aria-invalid="true" @enderror>
    <span>{{ tsetting('forms.kvkk_text', __('Kişisel verilerimin talebime dönüş yapılması amacıyla işlenmesine ilişkin aydınlatma metnini okudum, onaylıyorum.')) }}
      @if ($kvkk = \App\Models\Page::bySlug('kvkk'))<a href="{{ lroute('page', 'kvkk') }}" target="_blank">{{ __('Aydınlatma metni') }}</a>@endif
      <span class="req" aria-hidden="true">*</span>
      @error('kvkk')<span class="err" style="display:block">{{ $message }}</span>@enderror
    </span>
  </label>
  <button class="btn btn-primary full" type="submit">{{ __('Teklif iste') }}</button>
</form>
