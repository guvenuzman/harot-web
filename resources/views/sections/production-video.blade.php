@php
    $mp4 = upload_url(setting('video.mp4'));
    $poster = upload_url(setting('video.poster')) ?? asset('img/otomatik-dolum-v2.webp');
    $yt = setting('video.youtube');
@endphp
<div class="vid">
  @if ($mp4)
    <video id="prod-video" src="{{ $mp4 }}" poster="{{ $poster }}" muted loop playsinline preload="none" data-autoplay aria-label="{{ __('Harot üretim tesisinden görüntüler') }}"></video>
    <button class="tag" type="button" data-video-toggle="prod-video" data-play="▶ {{ __('Üretim videosunu oynat') }}" data-pause="❚❚ {{ __('Videoyu duraklat') }}">{{ __('Üretim videosu') }}</button>
  @else
    <img src="{{ $poster }}" alt="{{ __('Harot tesisinde dolum hattı') }}">
    @if ($yt)<a class="tag" href="{{ $yt }}" target="_blank" rel="noopener">▶ {{ __('Üretim videosu') }}</a>@endif
  @endif
</div>
