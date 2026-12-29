@php($alts = alternate_urls())
<div class="topbar">
  <div class="wrap">
    <div class="info">
      @if ($phone = setting('contact.phone', '(0242) 321 48 35'))<a href="tel:{{ preg_replace('/[^0-9+]/', '', str_starts_with($phone, '0') ? '+9'.$phone : $phone) }}">{{ $phone }}</a>@endif
      <a href="mailto:{{ setting('contact.email', 'info@harotkozmetik.com') }}">{{ setting('contact.email', 'info@harotkozmetik.com') }}</a>
      <span class="hours">{{ tsetting('contact.hours', __('Pzt–Cuma 09:00–17:00')) }}</span>
    </div>
    @include('partials.social', ['compact' => true])
  </div>
</div>
