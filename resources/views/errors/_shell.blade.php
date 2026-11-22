@php
    $home = request()->is('admin*') ? url('/admin') : (request()->is('student*') ? url('/student') : url('/'));
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ $title }} - {{ config('app.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/student.css') }}">
</head>
<body>
    <main class="sx-error">
        <img class="sx-error-logo" src="{{ asset('images/logo.png') }}" alt="{{ config('app.name') }}">
        <div class="sx-error-code">{{ $code }}</div>
        <h1>{{ $title }}</h1>
        <p class="muted">{{ $message }}</p>
        <div class="sx-error-actions">
            @if (!empty($reload))
                <button type="button" class="btn" onclick="location.reload()">Reload the page</button>
            @else
                <button type="button" class="btn" onclick="if (history.length > 1) { history.back(); } else { location.href = '{{ $home }}'; }">Go back</button>
            @endif
            <a class="btn btn-primary" href="{{ $home }}">Go to the start page</a>
        </div>
    </main>
</body>
</html>