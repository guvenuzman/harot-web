@php($social = social_links())
@if ($social)
<div class="social{{ ! empty($compact) ? ' social-compact' : '' }}">
  @foreach ($social as $net => $url)
    <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ __(ucfirst($net)) }}">@include('partials.icon', ['name' => $net])</a>
  @endforeach
</div>
@endif
