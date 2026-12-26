<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, interactive-widget=resizes-content">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="theme-color" content="#1b3358">
<title>{{ html_entity_decode($title ?? config('app.name'), ENT_QUOTES) }}</title>
<link rel="icon" href="{{ asset('images/logo-mark.webp') }}" type="image/webp">

{{-- Font seluruh halaman. Kalau diganti, ganti juga namanya di tailwind.config.js. --}}
<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet">

@vite(['resources/css/app.css', 'resources/js/app.js'])
