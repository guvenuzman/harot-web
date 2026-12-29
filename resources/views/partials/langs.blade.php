@php($alts = $alts ?? alternate_urls())
@if (count($alts) > 1)
<nav class="langs" aria-label="{{ __('Dil seçimi') }}">
  @foreach ($alts as $code => $href)
    <a href="{{ $href }}" hreflang="{{ $code }}" lang="{{ $code }}" title="{{ config("site.locales.$code.name") }}" @if ($code === app()->getLocale()) aria-current="true" @endif>{{ config("site.locales.$code.short") }}</a>
  @endforeach
</nav>
@endif
