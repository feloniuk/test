<meta name="robots" content="index, follow">
<meta name="description" content="{{$page->meta_description ?? $page->meta_description}}" />

<meta name="keywords" content="{{$page->meta_keywords ?? $page->meta_keywords}}">
<!-- Schema.org markup for Google+ -->
<meta itemprop="name" content="{{$page->meta_title ?? $page->meta_title}}">
<meta itemprop="description" content="{{ $page->meta_description ?? strip_tags($page->meta_description) }}">
<meta itemprop="image" content="{{ $page->fileUrl() }}">

<!-- Twitter Card data -->
<meta name="twitter:card" content="{{ __('Page') }}">
<meta name="twitter:site" content="{{config('app.url')}}">
<meta name="twitter:title" content="{{$page->meta_title ?? $page->meta_title}}">
<meta name="twitter:description" content="{{ $page->meta_description ?? strip_tags($page->meta_description) }}">
<meta name="twitter:creator" content="{{config('coolorca.brand')}}">
<meta name="twitter:image" content="{{ $page->fileUrl() }}">
<meta name="twitter:data1" content="">

<!-- Open Graph data -->
<meta property="og:title" content="{{$page->meta_title ?? $page->meta_title}}" />
<meta property="og:type" content="og:{{ __('Page') }}" />
<meta property="og:url" content="{{ route('site.page', ['slug' => $page->slug]) }}" />
<meta property="og:image" content="{{ $page->fileUrl() }}" />
<meta property="og:description" content="{{ $page->meta_description ?? strip_tags($page->meta_description) }}" />
<meta property="og:site_name" content="{{ trimWords(preference('company_name'), 17) }}" />
<meta property="fb:app_id" content="">

