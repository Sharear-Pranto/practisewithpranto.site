@php
    $bellCount = \App\Support\Notify::unread();
    $bellRoute = auth()->user()->isStudent() ? 'student.notifications' : 'admin.notifications';
@endphp

<a href="{{ route($bellRoute) }}"
   class="nav-bell-link {{ request()->is('*/notifications*') ? 'active' : '' }}"
   title="Notifications"
   aria-label="Notifications{{ $bellCount ? ', ' . $bellCount . ' unread' : '' }}">
    <svg class="ic"><use href="#i-bell"/></svg>
    @if ($bellCount > 0)
        <span class="bell-count">{{ $bellCount > 99 ? '99+' : $bellCount }}</span>
    @endif
</a>