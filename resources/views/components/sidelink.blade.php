@props([
'label',
'route' => 'home',
'icon' => null,
'activeRoutes' => [],
])

@php
$allActiveRoutes = array_merge([$route, "{$route}.*"], $activeRoutes);

$isActive = collect($allActiveRoutes)->contains(fn($r) => request()->routeIs($r));
@endphp

<li class="sidebar-item {{ $isActive ? 'active' : '' }}">
    <a class="sidebar-link {{ $isActive ? 'active' : '' }}" href="{{ route($route) }}">
        @if ($icon)
        <i class="{{ $icon }} me-2"></i>
        @endif
        <span class="hide-menu">{{ $label }}</span>
    </a>
</li>