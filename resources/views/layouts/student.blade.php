<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    @include('layouts._pwa')
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#000000">

    <link rel="icon"
          type="image/png"
          href="{{ asset('images/favicon.png') }}?v={{ @filemtime(public_path('images/favicon.png')) }}">

    <title>@yield('title', 'Student') - {{ config('app.name') }}</title>

    <script>
        document.documentElement.className += ' js';
    </script>

    <link rel="stylesheet"
          href="{{ asset('css/app.css') }}?v={{ file_exists(public_path('css/app.css')) ? filemtime(public_path('css/app.css')) : 0 }}">

    <link rel="stylesheet" href="{{ asset('css/student.css') }}?v={{ file_exists(public_path('css/student.css')) ? filemtime(public_path('css/student.css')) : 0 }}">

    <script defer
            src="{{ asset('js/app.js') }}?v={{ file_exists(public_path('js/app.js')) ? filemtime(public_path('js/app.js')) : 0 }}">
    </script>

    <script defer src="{{ asset('js/student.js') }}?v={{ file_exists(public_path('js/student.js')) ? filemtime(public_path('js/student.js')) : 0 }}"></script>

    <script defer src="{{ asset('js/notifications.js') }}?v={{ file_exists(public_path('js/notifications.js')) ? filemtime(public_path('js/notifications.js')) : 0 }}"></script>

    <script defer src="{{ asset('js/comments.js') }}?v={{ file_exists(public_path('js/comments.js')) ? filemtime(public_path('js/comments.js')) : 0 }}"></script>

    @stack('head')

</head>

<body class="sx-protect" data-sx-ping="{{ route('student.ping') }}" data-comments="{{ route('student.comments.store') }}">

    @include('layouts._icons')

    @php
        $u = auth()->user();
        $label = $u->name ?? $u->email ?? 'Student';
        $initial = mb_strtoupper(mb_substr($label, 0, 1));
    @endphp

    {{-- <a class="skip-link" href="#main">Skip to content</a> --}}

    <header class="topbar" id="topbar">

        <div class="topbar-inner">

            <a class="brand" href="{{ route('student.dashboard') }}">

                <img class="brand-logo"
                     src="{{ asset('images/logo.png') }}?v={{ @filemtime(public_path('images/logo.png')) }}"
                     alt="{{ config('app.name') }}"
                     width="132"
                     height="44"
                     decoding="async"
                     fetchpriority="high">

            </a>
            <div class="nav-bell-mobile">
                 @include('layouts._bell')
            </div>
            <button type="button"
                    class="nav-toggle"
                    aria-label="Open or close the menu"
                    aria-expanded="false"
                    aria-controls="site-nav"
                    onclick="var t=this.closest('.topbar');t.classList.toggle('open');this.setAttribute('aria-expanded',t.classList.contains('open'));">
                <svg class="ic ic-open"><use href="#i-menu"/></svg>
                <svg class="ic ic-close"><use href="#i-x"/></svg>
            </button>

            <nav class="nav" id="site-nav" aria-label="Main">

                <div class="nav-links">

                    <a href="{{ route('student.dashboard') }}"
                       class="nav-link {{ request()->is('student/dashboard', 'student/courses/*') ? 'active' : '' }}">
                        <svg class="ic"><use href="#i-home"/></svg> Dashboard
                    </a>

                    <a href="{{ route('student.questions') }}"
                       class="nav-link {{ request()->is('student/questions') ? 'active' : '' }}">
                        <svg class="ic"><use href="#i-book"/></svg> Q&amp;A
                    </a>

                    <a href="{{ route('student.practice') }}"
                       class="nav-link {{ request()->is('student/practice*') ? 'active' : '' }}">
                        <svg class="ic"><use href="#i-zap"/></svg> MCQ practice
                    </a>

                    <a href="{{ route('student.exams') }}"
                       class="nav-link {{ request()->is('student/exams*') ? 'active' : '' }}">
                        <svg class="ic"><use href="#i-clock"/></svg> Exams
                    </a>

                    <a href="{{ route('student.results') }}"
                       class="nav-link {{ request()->is('student/results') ? 'active' : '' }}">
                        <svg class="ic"><use href="#i-check"/></svg> Results
                    </a>

                    <a href="{{ route('student.progress') }}"
                       class="nav-link {{ request()->is('student/progress') ? 'active' : '' }}">
                        <svg class="ic"><use href="#i-list"/></svg> Progress
                    </a>
                    <a data-inbox href="{{ route('student.inbox') }}"
   class="nav-link {{ request()->is('student/inbox') ? 'active' : '' }}">
    <svg class="ic"><use href="#i-message"/></svg> Inbox
    @if (($inboxUnread = \App\Support\Inbox::unread()) > 0)
        <span class="nav-badge">{{ $inboxUnread }}</span>
    @endif
</a>
                </div>

                <div class="nav-tools">
<div class="nav-bell-desktop">
    @include('layouts._bell')
</div>
                    <details class="nav-group nav-user {{ request()->is('student/account') ? 'active' : '' }}">

                        <summary class="nav-avatar"
                                 aria-label="Account menu"
                                 title="{{ $label }}">

                            <span class="av">{{ $initial }}</span>
                            <span class="nav-username">{{ $label }}</span>

                        </summary>

                        <div class="nav-menu nav-menu-right">

                            <div class="nav-menu-head">

                                <span class="av av-lg">{{ $initial }}</span>

                                <div class="who">

                                    <strong>{{ $label }}</strong>

                                    @if(!empty($u->student_id))<small>Student ID {{ $u->student_id }}</small>@elseif(!empty($u->email))<small>{{ $u->email }}</small>@endif

                                </div>

                            </div>

                            {{-- Notifications --}}
                            {{-- @include('layouts._bell') --}}

                            <a href="{{ route('student.account') }}"
                               class="{{ request()->is('student/account') ? 'active' : '' }}">
                                <svg class="ic"><use href="#i-settings"/></svg> Account settings
                            </a>

                            <form method="POST" action="{{ route('student.logout') }}">

                                @csrf

                                <button type="submit">
                                    <svg class="ic"><use href="#i-logout"/></svg> Sign out
                                </button>

                            </form>

                        </div>

                    </details>

                </div>

                <div class="nav-profile">

                    <span class="av av-lg">{{ $initial }}</span>

                    <div class="who">

                        <strong>{{ $label }}</strong>

                        @if(!empty($u->student_id))<small>Student ID {{ $u->student_id }}</small>@elseif(!empty($u->email))<small>{{ $u->email }}</small>@endif

                    </div>

                    <div class="nav-profile-actions">

                        <a href="{{ route('student.account') }}"
                           class="icon-btn {{ request()->is('student/account') ? 'active' : '' }}"
                           aria-label="Account settings"
                           title="Account settings">
                            <svg class="ic"><use href="#i-settings"/></svg>
                        </a>

                        <form method="POST" action="{{ route('student.logout') }}">

                            @csrf

                            <button type="submit"
                                    class="icon-btn icon-btn-danger"
                                    aria-label="Sign out"
                                    title="Sign out">
                                <svg class="ic"><use href="#i-logout"/></svg>
                            </button>

                        </form>

                    </div>

                </div>

            </nav>

        </div>

    </header>

    <main class="container" id="main">

        @include('layouts._messages')

        @yield('content')

    </main>

    <script>
    (function () {

        var d = document.querySelector('#topbar details.nav-group');

        if (!d) return;

        document.addEventListener('click', function (e) {

            if (!d.contains(e.target)) d.open = false;

        });

        document.addEventListener('keydown', function (e) {

            if (e.key === 'Escape') d.open = false;

        });

    })();
    </script>

    @stack('scripts')

</body>
</html>