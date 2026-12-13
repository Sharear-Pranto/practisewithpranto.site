<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    @include('layouts._pwa')
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#111827">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}?v={{ @filemtime(public_path('images/favicon.png')) }}">
    <title>@yield('title', 'Examination') - {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ file_exists(public_path('css/app.css')) ? filemtime(public_path('css/app.css')) : 0 }}">
    <link rel="stylesheet" href="{{ asset('vendor/katex/katex.min.css') }}">
    <script defer src="{{ asset('vendor/katex/katex.min.js') }}"></script>
    <script defer src="{{ asset('vendor/katex/contrib/auto-render.min.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('css/student.css') }}?v={{ file_exists(public_path('css/student.css')) ? filemtime(public_path('css/student.css')) : 0 }}">
    <script defer src="{{ asset('js/student.js') }}?v={{ file_exists(public_path('js/student.js')) ? filemtime(public_path('js/student.js')) : 0 }}"></script>
</head>
<body class="exam-body sx-protect">
    @yield('content')
    @stack('scripts')
</body>
</html>