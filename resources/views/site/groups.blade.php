@extends('layouts.site', ['title' => __('Ürün grupları'), 'description' => __('Cilt bakım, saç bakım, sabun, bakım yağları, güneş koruyucu ve kremlerde hazır formüllerle ya da size özel formülle fason üretim.')])

@section('hero')
@include('partials.page-head', ['eyebrow' => __('Ürün grupları'), 'heading' => __('Üretebildiğimiz ürün grupları'), 'intro' => __('Her gruptan hazır formüllerimiz var. Markanıza özel içerik, doku ve koku da geliştiriyoruz.')])
@endsection

@section('content')
<section class="sec reveal"><div class="wrap">@include('sections.group-cards')</div></section>
<section class="sec-tight reveal"><div class="wrap">@include('sections.two-paths')</div></section>
@endsection
