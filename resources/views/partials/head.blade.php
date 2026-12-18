@php /** @var \App\Support\Seo $seo */ @endphp
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>{{ $seo->fullTitle() }}</title>
<meta name="description" content="{{ $seo->description }}">
<link rel="canonical" href="{{ $seo->canonicalUrl() }}">
@if ($seo->noindex)
    <meta name="robots" content="noindex, nofollow">
@else
    <meta name="robots" content="index, follow, max-image-preview:large">
@endif

<meta property="og:site_name" content="{{ config('company.name') }}">
<meta property="og:type" content="{{ $seo->type }}">
<meta property="og:title" content="{{ $seo->fullTitle() }}">
<meta property="og:description" content="{{ $seo->description }}">
<meta property="og:url" content="{{ $seo->canonicalUrl() }}">
<meta property="og:image" content="{{ $seo->imageUrl() }}">
<meta property="og:locale" content="en_GB">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $seo->fullTitle() }}">
<meta name="twitter:description" content="{{ $seo->description }}">
<meta name="twitter:image" content="{{ $seo->imageUrl() }}">

<meta name="theme-color" content="#131313">
<link rel="icon" href="/favicon.ico" sizes="48x48">
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">
<link rel="manifest" href="/site.webmanifest">
<meta name="csrf-token" content="{{ csrf_token() }}">

@if (! $seo->noindex)
    <link rel="sitemap" type="application/xml" href="{{ route('sitemap') }}">
@endif
@foreach ([\App\Support\StructuredData::organization(), \App\Support\StructuredData::website(), ...$seo->jsonLd] as $graph)
    <script type="application/ld+json" @cspNonce>{!! \App\Support\StructuredData::encode($graph) !!}</script>
@endforeach
