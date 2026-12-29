@php
    $kvkkPage = \App\Models\Page::bySlug('kvkk');
    $cookiePage = \App\Models\Page::bySlug('cerez-politikasi');
@endphp
@if ($kvkkPage || $cookiePage)
<p class="legal-note">
  {{ __('Kişisel verilerinizin işlenmesi hakkında') }}
  @if ($kvkkPage)<a href="{{ lroute('page', 'kvkk') }}">{{ __('KVKK Aydınlatma Metni') }}</a>@endif
  @if ($kvkkPage && $cookiePage){{ __('ve sitede kullanılan çerezler hakkında') }}@endif
  @if ($cookiePage)<a href="{{ lroute('page', 'cerez-politikasi') }}">{{ __('Çerez Politikası') }}</a>@endif
  {{ __('sayfalarını inceleyebilirsiniz.') }}
</p>
@endif
