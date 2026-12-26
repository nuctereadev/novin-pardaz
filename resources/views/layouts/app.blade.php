<!doctype html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
<meta name="color-scheme" content="light" />
<meta name="theme-color" content="#ffffff" />
<meta name="csrf-token" content="{{ csrf_token() }}" />
<link rel="icon" href="data:," />
<title>{{ setting('site_name', 'نوین‌پرداز') }} | طراحی سایت شرکتی و فروشگاه اینترنتی در تهران</title>
<meta name="description" content="{{ setting('site_meta_description') }}" />
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/site.css') }}">
</head>
<body>
<a class="skip-link" href="#main">رفتن به محتوای اصلی</a>

@include('partials.header')

<main id="main" tabindex="-1">
@yield('content')
</main>

@include('partials.footer')

<script src="{{ asset('js/site.js') }}"></script>
</body>
</html>
