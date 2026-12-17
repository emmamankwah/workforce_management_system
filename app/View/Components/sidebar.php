<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class sidebar extends Component
{
    public string $role;

    /**
     * Create a new component instance.
     */
    public function __construct(?string $role = null)
    {
        $this->role = $role ?: $this->detectRole();
    }

    protected function detectRole(): string
    {
        $request = request();

        $queryRole = $request->query('as');
        if (in_array($queryRole, ['admin', 'hr', 'headunit', 'staff'], true)) {
            return $queryRole;
        }

        if ($request->routeIs('dashboard.admin')) {
            return 'admin';
        }
        if ($request->routeIs('dashboard.hr')) {
            return 'hr';
        }
        if ($request->routeIs('dashboard.headunit')) {
            return 'headunit';
        }
        if ($request->routeIs('dashboard.staff', 'leave.index', 'leave.create', 'profile.edit')) {
            return 'staff';
        }
        if ($request->routeIs('staff.*', 'units.*', 'positions.*', 'leave.approvals')) {
            return session('preview_role', 'admin');
        }

        return session('preview_role', 'staff');
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.sidebar');
    }
}
