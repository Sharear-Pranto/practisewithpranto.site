<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    @include('layouts._pwa')
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#000000">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}?v={{ @filemtime(public_path('images/favicon.png')) }}">
    <title>@yield('title', 'Sign in') - {{ config('app.name') }}</title>
    <script>document.documentElement.className += ' js';</script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ file_exists(public_path('css/app.css')) ? filemtime(public_path('css/app.css')) : 0 }}">
    <script defer src="{{ asset('js/app.js') }}?v={{ file_exists(public_path('js/app.js')) ? filemtime(public_path('js/app.js')) : 0 }}"></script>
</head>
<body>
    @include('layouts._icons')
    <main class="container auth-shell" id="main">
        <div style="text-align: center; margin-bottom: 20px;">
            <img class="brand-logo" style="display: inline-block; height: 60px; max-width: 100%;" src="{{ asset('images/logo.png') }}?v={{ @filemtime(public_path('images/logo.png')) }}" alt="{{ config('app.name') }}">
        </div>
        @include('layouts._messages')
        @yield('content')
    </main>
</body>
</html>