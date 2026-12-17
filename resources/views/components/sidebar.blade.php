{{-- Sidebar: role-aware navigation for EN.AR Workforce dashboards --}}
@php
    $roleLabels = [
        'admin' => 'Administrator',
        'hr' => 'HR / Admin Officer',
        'headunit' => 'Unit Head',
        'staff' => 'Staff Member',
    ];

    $homeRoutes = [
        'admin' => route('dashboard.admin'),
        'hr' => route('dashboard.hr'),
        'headunit' => route('dashboard.headunit'),
        'staff' => route('dashboard.staff'),
    ];

    $navItems = match ($role) {
        'admin' => [
            ['label' => 'Overview', 'route' => 'dashboard.admin', 'match' => 'dashboard.admin'],
            ['label' => 'Staff directory', 'route' => 'staff.index', 'match' => 'staff.*'],
            ['label' => 'Units & departments', 'route' => 'units.index', 'match' => 'units.*'],
            ['label' => 'Job positions', 'route' => 'positions.index', 'match' => 'positions.*'],
            ['label' => 'Leave approvals', 'route' => 'leave.approvals', 'match' => 'leave.approvals'],
        ],
        'hr' => [
            ['label' => 'HR dashboard', 'route' => 'dashboard.hr', 'match' => 'dashboard.hr'],
            ['label' => 'Staff directory', 'route' => 'staff.index', 'match' => 'staff.*'],
            ['label' => 'Units & departments', 'route' => 'units.index', 'match' => 'units.*'],
            ['label' => 'Job positions', 'route' => 'positions.index', 'match' => 'positions.*'],
            ['label' => 'Leave requests', 'route' => 'leave.approvals', 'match' => 'leave.approvals'],
        ],
        'headunit' => [
            ['label' => 'Unit dashboard', 'route' => 'dashboard.headunit', 'match' => 'dashboard.headunit'],
            ['label' => 'Unit staff', 'route' => 'staff.index', 'match' => 'staff.*'],
            ['label' => 'Leave reviews', 'route' => 'leave.approvals', 'match' => 'leave.approvals'],
            ['label' => 'My profile', 'route' => 'profile.edit', 'match' => 'profile.edit'],
        ],
        default => [
            ['label' => 'Dashboard', 'route' => 'dashboard.staff', 'match' => 'dashboard.staff'],
            ['label' => 'My leave', 'route' => 'leave.index', 'match' => 'leave.index'],
            ['label' => 'Request leave', 'route' => 'leave.create', 'match' => 'leave.create'],
            ['label' => 'Profile', 'route' => 'profile.edit', 'match' => 'profile.edit'],
        ],
    };

    $activeRoleLabel = $roleLabels[$role] ?? 'Staff Member';
    $homeUrl = $homeRoutes[$role] ?? route('dashboard.staff');
@endphp

<aside class="sidebar" id="dashboard-sidebar">
    <div class="sidebar-head">
        <a href="{{ $homeUrl }}" class="sidebar-brand">
            <span>EN.AR</span>
            <span class="sidebar-role-tag">{{ $activeRoleLabel }}</span>
        </a>
        <button class="dashboard-toggle" id="dashboard-toggle" aria-expanded="false" aria-controls="dashboard-nav" aria-label="Open menu">
            <span></span><span></span><span></span>
        </button>
    </div>

    <ul class="sidebar-nav" id="dashboard-nav">
        @foreach ($navItems as $item)
            <li>
                <a
                    href="{{ route($item['route']) }}"
                    class="{{ request()->routeIs($item['match']) ? 'is-active' : '' }}"
                >
                    {{ $item['label'] }}
                </a>
            </li>
        @endforeach

        <li class="sidebar-nav-switcher">
            <span class="sidebar-section-label">Preview role</span>
            <div class="role-switcher-grid">
                <a href="{{ route('dashboard.admin') }}" class="role-chip {{ $role === 'admin' ? 'is-current' : '' }}">Admin</a>
                <a href="{{ route('dashboard.hr') }}" class="role-chip {{ $role === 'hr' ? 'is-current' : '' }}">HR</a>
                <a href="{{ route('dashboard.headunit') }}" class="role-chip {{ $role === 'headunit' ? 'is-current' : '' }}">Unit Head</a>
                <a href="{{ route('dashboard.staff') }}" class="role-chip {{ $role === 'staff' ? 'is-current' : '' }}">Staff</a>
            </div>
        </li>

        <li class="sidebar-nav-logout">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </li>
    </ul>

    <div class="sidebar-bottom">
        <div class="sidebar-switcher" aria-label="Preview workspaces by role">
            <div class="sidebar-section-label">Switch workspace</div>
            <div class="role-switcher-grid">
                <a href="{{ route('dashboard.admin') }}" class="role-chip {{ $role === 'admin' ? 'is-current' : '' }}">Admin</a>
                <a href="{{ route('dashboard.hr') }}" class="role-chip {{ $role === 'hr' ? 'is-current' : '' }}">HR</a>
                <a href="{{ route('dashboard.headunit') }}" class="role-chip {{ $role === 'headunit' ? 'is-current' : '' }}">Unit Head</a>
                <a href="{{ route('dashboard.staff') }}" class="role-chip {{ $role === 'staff' ? 'is-current' : '' }}">Staff</a>
            </div>
        </div>

        <div class="sidebar-logout">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>

        <x-footbar />
    </div>

    <div class="sidebar-backdrop" id="dashboard-backdrop"></div>
</aside>
