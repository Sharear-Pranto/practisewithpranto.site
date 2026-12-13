<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    @include('layouts._pwa')
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#11142d">
    <title>@yield('title', config('app.name'))</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}?v={{ @filemtime(public_path('images/favicon.png')) }}">
    <script>document.documentElement.className += ' js';</script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ file_exists(public_path('css/app.css')) ? filemtime(public_path('css/app.css')) : 0 }}">

    <link rel="stylesheet" href="{{ asset('css/student.css') }}?v={{ file_exists(public_path('css/student.css')) ? filemtime(public_path('css/student.css')) : 0 }}">
    <script defer src="{{ asset('js/app.js') }}?v={{ file_exists(public_path('js/app.js')) ? filemtime(public_path('js/app.js')) : 0 }}"></script>

    <script defer src="{{ asset('js/notifications.js') }}?v={{ file_exists(public_path('js/notifications.js')) ? filemtime(public_path('js/notifications.js')) : 0 }}"></script>
    @stack('head')
</head>
<body>
    @include('layouts._nav')
    <main class="container" id="main">
        @include('layouts._messages')
        @yield('content')
    </main>
    @stack('scripts')
</body>
</html>