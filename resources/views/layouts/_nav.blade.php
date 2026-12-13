@include('layouts._icons')

@php
    $u = auth()->user();
    $label = $u ? ($u->name ?? $u->email ?? 'User') : 'User';
    $initial = $u ? mb_strtoupper(mb_substr($label, 0, 1)) : 'U';
    $inContent = request()->is('questions', 'questions/*/edit', 'questions/create*', 'chapters', 'admin/courses*');
    $inExams   = request()->is('admin/exams*', 'admin/results*');
    $inPeople  = request()->is('admin/students*', 'admin/moderators*', 'admin/logs*', 'admin/comments*');
@endphp

{{-- <a class="skip-link" href="#main">Skip to content</a> --}}

<header class="topbar" id="topbar">

    <div class="topbar-inner">

        <a class="brand" href="{{ url('/admin') }}">
            <img class="brand-logo"
                 src="{{ asset('images/logo.png') }}?v={{ @filemtime(public_path('images/logo.png')) }}"
                 alt="{{ config('app.name') }}"
                 width="132"
                 height="44"
                 decoding="async"
                 fetchpriority="high">
        </a>

        {{-- Mobile Notification Bell --}}
        @auth
            <div class="nav-bell-mobile">
                @include('layouts._bell')
            </div>
        @endauth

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

            @auth

                <div class="nav-links">

                    <a href="{{ route('admin.dashboard') }}"
                       class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                        <svg class="ic"><use href="#i-home"/></svg> Dashboard(Admin)
                    </a>

                    @can('papers.generate')
                        <a href="{{ url('/paper') }}"
                           class="nav-link {{ request()->is('paper', 'paper/*') ? 'active' : '' }}">
                            <svg class="ic"><use href="#i-zap"/></svg> Generate
                        </a>
                    @endcan

                    @can('history.view')
                        <a href="{{ url('/history') }}"
                           class="nav-link {{ request()->is('history', 'papers/*') ? 'active' : '' }}">
                            <svg class="ic"><use href="#i-clock"/></svg> History
                        </a>
                    @endcan

                    @canany(['questions.manage', 'questions.delete', 'papers.generate', 'chapters.manage', 'chapters.delete', 'courses.manage'])

                        <details class="nav-group {{ $inContent ? 'active' : '' }}">

                            <summary class="nav-link">Content</summary>

                            <div class="nav-menu">

                                @canany(['questions.manage', 'questions.delete', 'papers.generate'])
                                    <a href="{{ url('/questions') }}"
                                       class="{{ request()->is('questions', 'questions/*/edit') ? 'active' : '' }}">
                                        <svg class="ic"><use href="#i-list"/></svg> Questions
                                    </a>
                                @endcanany

                                @canany(['chapters.manage', 'chapters.delete'])
                                    <a href="{{ url('/chapters') }}"
                                       class="{{ request()->is('chapters') ? 'active' : '' }}">
                                        <svg class="ic"><use href="#i-book"/></svg> Chapters
                                    </a>
                                @endcanany

                                @can('courses.manage')
                                    <a href="{{ route('admin.courses.index') }}"
                                       class="{{ request()->is('admin/courses*') ? 'active' : '' }}">
                                        <svg class="ic"><use href="#i-book"/></svg> Courses
                                    </a>
                                @endcan

                            </div>

                        </details>

                    @endcanany

                    @canany(['exams.create', 'exams.publish', 'exams.delete', 'results.view'])

                        <details class="nav-group {{ $inExams ? 'active' : '' }}">

                            <summary class="nav-link">Exams</summary>

                            <div class="nav-menu">

                                @canany(['exams.create', 'exams.publish', 'exams.delete'])
                                    <a href="{{ route('admin.exams.index') }}"
                                       class="{{ request()->is('admin/exams*') ? 'active' : '' }}">
                                        <svg class="ic"><use href="#i-clock"/></svg> Manage exams
                                    </a>
                                @endcanany

                                @can('results.view')
                                    <a href="{{ route('admin.results.index') }}"
                                       class="{{ request()->is('admin/results*') ? 'active' : '' }}">
                                        <svg class="ic"><use href="#i-list"/></svg> Results
                                    </a>
                                @endcan

                            </div>

                        </details>

                    @endcanany

                    @canany(['students.manage', 'moderators.add', 'moderators.remove', 'logs.view', 'comments.manage'])

                        <details class="nav-group {{ $inPeople ? 'active' : '' }}">

                            <summary class="nav-link">People</summary>

                            <div class="nav-menu">

                                @can('comments.manage')
                                    <a href="{{ route('admin.comments.index') }}"
                                       class="{{ request()->is('admin/comments*') ? 'active' : '' }}">
                                        <svg class="ic"><use href="#i-message"/></svg> Comments
                                    </a>
                                @endcan

                                @can('logs.view')
                                    <a href="{{ route('admin.logs.index') }}"
                                       class="{{ request()->is('admin/logs*') ? 'active' : '' }}">
                                        <svg class="ic"><use href="#i-shield"/></svg> Activity log
                                    </a>
                                @endcan

                                @can('students.manage')
                                    <a href="{{ route('admin.students.index') }}"
                                       class="{{ request()->is('admin/students*') ? 'active' : '' }}">
                                        <svg class="ic"><use href="#i-users"/></svg> Students
                                    </a>
                                @endcan

                                @canany(['moderators.add', 'moderators.remove'])
                                    <a href="{{ route('admin.moderators.index') }}"
                                       class="{{ request()->is('admin/moderators*') ? 'active' : '' }}">
                                        <svg class="ic"><use href="#i-shield"/></svg> Moderators
                                    </a>
                                @endcanany

                            </div>

                        </details>

                    @endcanany

                </div>

                <div class="nav-tools">

                    @canany(['questions.manage', 'questions.delete', 'papers.generate'])
                        <form class="navsearch"
                              method="GET"
                              action="{{ url('/questions') }}"
                              role="search">

                            <svg class="ic"><use href="#i-search"/></svg>

                            <input type="text"
                                   name="id"
                                   placeholder="Find by ID"
                                   inputmode="numeric"
                                   aria-label="Find question by ID">

                        </form>
                    @endcanany

                    @can('questions.manage')
                        <a href="{{ url('/questions/create') }}"
                           class="btn btn-sm btn-primary">
                            <svg class="ic"><use href="#i-plus"/></svg> Add question
                        </a>
                    @endcan

                    {{-- Desktop Notification Bell --}}
                    <div class="nav-bell-desktop">
                        @include('layouts._bell')
                    </div>

                    {{-- Profile Dropdown --}}
                    <details class="nav-group nav-user {{ request()->is('admin/account') ? 'active' : '' }}">

                        <summary class="nav-avatar"
                                 aria-label="Account menu"
                                 title="{{ $label }}">

                            <span class="av">{{ $initial }}</span>
                            <span class="nav-username">{{ $label }}</span>

                        </summary>

                        <div class="nav-menu nav-menu-right">

                            {{-- Profile Information --}}
                            @if($u)
                                <div class="nav-menu-head">

                                    <span class="av av-lg">{{ $initial }}</span>

                                    <div class="who">
                                        <strong>{{ $label }}</strong>

                                        @if(!empty($u->name) && !empty($u->email))
                                            <small>{{ $u->email }}</small>
                                        @endif
                                    </div>

                                </div>
                            @endif

                            {{-- Backups and Health --}}
                            @if (auth()->user()->isAdmin())

                                <a href="{{ route('admin.backups.index') }}"
                                   class="{{ request()->is('admin/backups*') ? 'active' : '' }}">
                                    <svg class="ic"><use href="#i-download"/></svg>
                                    Backups
                                </a>

                                <a href="{{ route('admin.health.index') }}"
                                   class="{{ request()->is('admin/health') ? 'active' : '' }}">
                                    <svg class="ic"><use href="#i-check"/></svg>
                                    Health
                                </a>

                            @endif

                            {{-- Account Settings --}}
                            <a href="{{ route('admin.account') }}"
                               class="{{ request()->is('admin/account') ? 'active' : '' }}">
                                <svg class="ic"><use href="#i-settings"/></svg>
                                Account settings
                            </a>

                            {{-- Sign Out --}}
                            <form method="POST" action="{{ route('admin.logout') }}">
                                @csrf

                                <button type="submit">
                                    <svg class="ic"><use href="#i-logout"/></svg>
                                    Sign out
                                </button>
                            </form>

                        </div>

                    </details>

                </div>

                {{-- Mobile profile: inside the menu, so it shows only when the menu is open --}}
                @if($u)

        <div class="nav-profile">

            <span class="av av-lg">{{ $initial }}</span>

            <div class="who">
                <strong>{{ $label }}</strong>

                @if(!empty($u->name) && !empty($u->email))
                    <small>{{ $u->email }}</small>
                @endif
            </div>

            <div class="nav-profile-actions">

                <a href="{{ route('admin.account') }}"
                   class="icon-btn {{ request()->is('admin/account') ? 'active' : '' }}"
                   aria-label="Account settings"
                   title="Account settings">
                    <svg class="ic"><use href="#i-settings"/></svg>
                </a>

                <form method="POST" action="{{ route('admin.logout') }}">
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

    @endif

            @endauth

        </nav>

    </div>


</header>

<script>
(function () {

    var groups = document.querySelectorAll('#topbar details.nav-group');

    groups.forEach(function (d) {

        d.addEventListener('toggle', function () {

            if (d.open) {
                groups.forEach(function (o) {
                    if (o !== d) o.open = false;
                });
            }

        });

    });

    document.addEventListener('click', function (e) {

        groups.forEach(function (d) {
            if (!d.contains(e.target)) d.open = false;
        });

    });

    document.addEventListener('keydown', function (e) {

        if (e.key === 'Escape') {
            groups.forEach(function (d) {
                d.open = false;
            });
        }

    });

})();
</script>