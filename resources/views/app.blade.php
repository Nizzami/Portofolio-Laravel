@php
    $site = config('site');
    $meta = $meta ?? \App\Support\Seo::make();
    $jsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'Person',
        'name' => $site['author'],
        'url' => $site['url'],
        'jobTitle' => $site['job_title'],
        'alumniOf' => ['@type' => 'CollegeOrUniversity', 'name' => $site['alumni_of']],
        'sameAs' => $site['same_as'],
    ];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title inertia>{{ $meta['title'] }}</title>
    <meta name="description" content="{{ $meta['description'] }}" head-key="description" inertia>
    <meta name="author" content="{{ $site['author'] }}">
    <meta name="keywords" content="{{ implode(', ', $site['keywords']) }}">
    <meta name="application-name" content="{{ $site['name'] }}">
    <link rel="canonical" href="{{ $meta['url'] }}">

    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ $meta['url'] }}">
    <meta property="og:title" content="{{ $meta['title'] }}">
    <meta property="og:site_name" content="{{ $site['title'] }}">
    <meta property="og:description" content="{{ $meta['description'] }}">
    <meta property="og:image" content="{{ $meta['image'] }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:card" content="summary_large_image">

    <link rel="icon" href="/favicon.ico">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700&family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet">

    <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>

    @viteReactRefresh
    @vite('resources/js/app.jsx')
    @inertiaHead
</head>
<body>
    @inertia
</body>
</html>
