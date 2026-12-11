@php($steps = [
    [__('Talep'), __('Ürün, adet ve hedef pazarı konuşuruz.')],
    [__('Formül'), __('Hazır formül seçilir ya da yenisi geliştirilir.')],
    [__('Numune'), __('Numuneyi dener, onaylarsınız.')],
    [__('Ambalaj'), __('Şişe, kutu ve etiket tasarımı netleşir.')],
    [__('Üretim'), __('Dolum, etiketleme ve kalite kontrol.')],
    [__('Teslimat'), __('Kolileme, paletleme ve sevkiyat.')],
])
<ol class="steps grid auto-180">
  @foreach ($steps as $i => [$t, $d])
    <li><span class="n d" aria-hidden="true">{{ $i + 1 }}</span><h3 class="d"><span class="sr-only">{{ $i + 1 }}. </span>{{ $t }}</h3><p>{{ $d }}</p></li>
  @endforeach
</ol>
