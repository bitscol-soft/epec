@php
    $seoTitle = $title ?? 'EPEC | Leading Steel Building and Construction Company in Dhaka, Bangladesh';
    $seoDesc = $description ?? 'Environmental Protection Engineering & Consultants Ltd (EPEC) — planning, fabrication and erection of pre-engineered steel buildings in Bangladesh since 2004.';
    $seoUrl = $url ?? request()->url();
    $seoImage = $image ?? null;
@endphp
<title>{{ $seoTitle }}</title>
<meta name="description" content="{{ $seoDesc }}">
<meta name="keywords" content="{{ $keyword ?? 'steel building bangladesh, peb company bangladesh, steel building construction dhaka, epec' }}">
<link rel="canonical" href="{{ $seoUrl }}">
<meta property="og:url" content="{{ $seoUrl }}">
<meta property="og:type" content="website">
<meta property="og:title" content="{{ $seoTitle }}">
<meta property="og:description" content="{{ $seoDesc }}">
@if($seoImage)
    <meta property="og:image" content="{{ asset($seoImage) }}">
@endif
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $seoTitle }}">
<meta name="twitter:description" content="{{ $seoDesc }}">
@if($seoImage)
    <meta name="twitter:image" content="{{ asset($seoImage) }}">
@endif
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Organization',
    'name' => 'Environmental Protection Engineering & Consultants Ltd (EPEC)',
    'url' => url('/'),
    'slogan' => 'We Deliver',
    'foundingDate' => '2004',
    'address' => [
        '@type' => 'PostalAddress',
        'streetAddress' => 'H.I. Naz Garden, Flat B1 & B3, House 5, Road 14B, Sector 4, Uttara',
        'addressLocality' => 'Dhaka',
        'postalCode' => '1230',
        'addressCountry' => 'BD',
    ],
], JSON_UNESCAPED_SLASHES) !!}
</script>
