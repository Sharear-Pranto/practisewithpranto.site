@php
    $bellCount = \App\Support\Notify::unread();
    $bellPrefix = auth()->user()->isStudent() ? 'student' : 'admin';
@endphp

<a href="{{ route($bellPrefix . '.notifications') }}"
   class="nav-bell-link {{ request()->is('*/notifications*') ? 'active' : '' }}"
   title="Notifications"
   aria-label="Notifications{{ $bellCount ? ', ' . $bellCount . ' unread' : '' }}"
   aria-haspopup="dialog"
   aria-expanded="false"
   data-bell
   data-feed="{{ route($bellPrefix . '.notifications.feed') }}"
   data-read-all="{{ route($bellPrefix . '.notifications.read') }}"
   data-page="{{ route($bellPrefix . '.notifications') }}">
    <svg class="ic"><use href="#i-bell"/></svg>
    @if ($bellCount > 0)
        <span class="bell-count">{{ $bellCount > 99 ? '99+' : $bellCount }}</span>
    @endif
</a>