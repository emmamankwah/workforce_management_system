<?php

use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

Route::get('/signup', [AuthController::class, 'showSignup'])->name('signup');
Route::post('/signup', [AuthController::class, 'signup'])->name('signup.submit');

Route::get('/otp-verify', [AuthController::class, 'showOtp'])->name('otp.show');
Route::post('/otp-verify', [AuthController::class, 'verifyOtp'])->name('otp.verify');
Route::post('/otp-resend', [AuthController::class, 'resendOtp'])->name('otp.resend');

Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetOtp'])->name('password.email');
Route::get('/reset-password', [AuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Shared UI Preview Dataset
|--------------------------------------------------------------------------
| Used for UI preview routes (and as a safe fallback on /dashboard/admin if
| the local MySQL database is offline). Replace with raw SQL controllers as
| each backend module is wired up.
*/
$previewData = function () {
    $staff = collect([
        (object) [
            'id' => 1,
            'staff_id' => 'EN-0042',
            'first_name' => 'Ama',
            'last_name' => 'Mensah',
            'full_name' => 'Ama Mensah',
            'initials' => 'AM',
            'email' => 'ama.mensah@enar.local',
            'phone' => '+233 24 412 8890',
            'unit' => 'Operations',
            'department' => 'Operations',
            'position' => 'Operations Officer',
            'staff_category' => 'Junior Staff',
            'employment_type' => 'Permanent',
            'employment_status' => 'Active',
            'work_mode' => 'On-site',
            'date_joined' => '12 Mar 2023',
            'date_joined_iso' => '2023-03-12',
        ],
        (object) [
            'id' => 2,
            'staff_id' => 'EN-0018',
            'first_name' => 'Kwame',
            'last_name' => 'Boateng',
            'full_name' => 'Kwame Boateng',
            'initials' => 'KB',
            'email' => 'kwame.boateng@enar.local',
            'phone' => '+233 20 881 2044',
            'unit' => 'Operations',
            'department' => 'Operations',
            'position' => 'Operations Manager',
            'staff_category' => 'Senior Staff',
            'employment_type' => 'Permanent',
            'employment_status' => 'Active',
            'work_mode' => 'Hybrid',
            'date_joined' => '04 Jun 2020',
            'date_joined_iso' => '2020-06-04',
        ],
        (object) [
            'id' => 3,
            'staff_id' => 'EN-0027',
            'first_name' => 'Efua',
            'last_name' => 'Asante',
            'full_name' => 'Efua Asante',
            'initials' => 'EA',
            'email' => 'efua.asante@enar.local',
            'phone' => '+233 55 301 9921',
            'unit' => 'Human Resources',
            'department' => 'Human Resources',
            'position' => 'HR & Admin Officer',
            'staff_category' => 'Senior Staff',
            'employment_type' => 'Permanent',
            'employment_status' => 'Active',
            'work_mode' => 'On-site',
            'date_joined' => '19 Jan 2021',
            'date_joined_iso' => '2021-01-19',
        ],
        (object) [
            'id' => 4,
            'staff_id' => 'EN-0035',
            'first_name' => 'Yaw',
            'last_name' => 'Osei',
            'full_name' => 'Yaw Osei',
            'initials' => 'YO',
            'email' => 'yaw.osei@enar.local',
            'phone' => '+233 24 776 5102',
            'unit' => 'Finance & Accounts',
            'department' => 'Finance & Accounts',
            'position' => 'Senior Accountant',
            'staff_category' => 'Senior Staff',
            'employment_type' => 'Permanent',
            'employment_status' => 'On Leave',
            'work_mode' => 'Hybrid',
            'date_joined' => '08 Nov 2021',
            'date_joined_iso' => '2021-11-08',
        ],
        (object) [
            'id' => 5,
            'staff_id' => 'EN-0049',
            'first_name' => 'Nana',
            'last_name' => 'Adjei',
            'full_name' => 'Nana Adjei',
            'initials' => 'NA',
            'email' => 'nana.adjei@enar.local',
            'phone' => '+233 27 944 1180',
            'unit' => 'IT & Systems',
            'department' => 'IT & Systems',
            'position' => 'Systems Administrator',
            'staff_category' => 'Technical / Support',
            'employment_type' => 'Contract',
            'employment_status' => 'Active',
            'work_mode' => 'Remote',
            'date_joined' => '02 Feb 2024',
            'date_joined_iso' => '2024-02-02',
        ],
        (object) [
            'id' => 6,
            'staff_id' => 'EN-0053',
            'first_name' => 'Abena',
            'last_name' => 'Kwarteng',
            'full_name' => 'Abena Kwarteng',
            'initials' => 'AK',
            'email' => 'abena.kwarteng@enar.local',
            'phone' => '+233 50 612 3309',
            'unit' => 'Operations',
            'department' => 'Operations',
            'position' => 'Field Coordinator',
            'staff_category' => 'Technical / Support',
            'employment_type' => 'Probation',
            'employment_status' => 'Active',
            'work_mode' => 'Field',
            'date_joined' => '15 Jan 2026',
            'date_joined_iso' => '2026-01-15',
        ],
        (object) [
            'id' => 7,
            'staff_id' => 'EN-0055',
            'first_name' => 'Kofi',
            'last_name' => 'Tetteh',
            'full_name' => 'Kofi Tetteh',
            'initials' => 'KT',
            'email' => 'kofi.tetteh@enar.local',
            'phone' => '+233 24 205 6671',
            'unit' => 'Operations',
            'department' => 'Operations',
            'position' => 'Operations Intern',
            'staff_category' => 'Intern',
            'employment_type' => 'Internship',
            'employment_status' => 'On Leave',
            'work_mode' => 'On-site',
            'date_joined' => '01 Jun 2026',
            'date_joined_iso' => '2026-06-01',
        ],
        (object) [
            'id' => 8,
            'staff_id' => 'EN-0011',
            'first_name' => 'Daniel',
            'last_name' => 'Owusu',
            'full_name' => 'Daniel Owusu',
            'initials' => 'DO',
            'email' => 'daniel.owusu@enar.local',
            'phone' => '+233 20 119 4820',
            'unit' => 'Finance & Accounts',
            'department' => 'Finance & Accounts',
            'position' => 'Accounts Clerk',
            'staff_category' => 'Junior Staff',
            'employment_type' => 'Contract',
            'employment_status' => 'Archived',
            'work_mode' => 'On-site',
            'date_joined' => '10 Sep 2019',
            'date_joined_iso' => '2019-09-10',
        ],
    ]);

    $units = collect([
        (object) [
            'id' => 1,
            'code' => 'OPS-01',
            'name' => 'Operations',
            'head_name' => 'Kwame Boateng',
            'staff_count' => 4,
            'on_leave' => 1,
            'description' => 'Day-to-day field delivery, logistics coordination, and client service execution.',
        ],
        (object) [
            'id' => 2,
            'code' => 'HR-02',
            'name' => 'Human Resources',
            'head_name' => 'Efua Asante',
            'staff_count' => 1,
            'on_leave' => 0,
            'description' => 'Recruitment, staff records, policy administration, and leave compliance.',
        ],
        (object) [
            'id' => 3,
            'code' => 'FIN-03',
            'name' => 'Finance & Accounts',
            'head_name' => 'Yaw Osei',
            'staff_count' => 2,
            'on_leave' => 1,
            'description' => 'Payroll controls, budgeting, vendor disbursements, and financial reporting.',
        ],
        (object) [
            'id' => 4,
            'code' => 'IT-04',
            'name' => 'IT & Systems',
            'head_name' => 'Nana Adjei',
            'staff_count' => 1,
            'on_leave' => 0,
            'description' => 'Internal infrastructure, security, and workforce application support.',
        ],
    ]);

    $positions = collect([
        (object) ['id' => 1, 'code' => 'POS-001', 'title' => 'Operations Manager', 'unit' => 'Operations', 'category' => 'Senior Staff', 'assigned_count' => 1],
        (object) ['id' => 2, 'code' => 'POS-002', 'title' => 'Operations Officer', 'unit' => 'Operations', 'category' => 'Junior Staff', 'assigned_count' => 1],
        (object) ['id' => 3, 'code' => 'POS-003', 'title' => 'Field Coordinator', 'unit' => 'Operations', 'category' => 'Technical / Support', 'assigned_count' => 1],
        (object) ['id' => 4, 'code' => 'POS-004', 'title' => 'HR & Admin Officer', 'unit' => 'Human Resources', 'category' => 'Senior Staff', 'assigned_count' => 1],
        (object) ['id' => 5, 'code' => 'POS-005', 'title' => 'Senior Accountant', 'unit' => 'Finance & Accounts', 'category' => 'Senior Staff', 'assigned_count' => 1],
        (object) ['id' => 6, 'code' => 'POS-006', 'title' => 'Systems Administrator', 'unit' => 'IT & Systems', 'category' => 'Technical / Support', 'assigned_count' => 1],
        (object) ['id' => 7, 'code' => 'POS-007', 'title' => 'Operations Intern', 'unit' => 'Operations', 'category' => 'Intern', 'assigned_count' => 1],
    ]);

    $leaveQueue = collect([
        (object) [
            'id' => 101,
            'staff_id' => 'EN-0042',
            'staff_name' => 'Ama Mensah',
            'initials' => 'AM',
            'unit' => 'Operations',
            'type' => 'Annual leave',
            'start_date' => '15 Sep 2026',
            'end_date' => '19 Sep 2026',
            'duration' => 5,
            'status' => 'Pending',
            'reason' => 'Scheduled annual family trip. Handover notes prepared for Abena.',
            'reviewer_comment' => null,
        ],
        (object) [
            'id' => 102,
            'staff_id' => 'EN-0053',
            'staff_name' => 'Abena Kwarteng',
            'initials' => 'AK',
            'unit' => 'Operations',
            'type' => 'Study leave',
            'start_date' => '24 Sep 2026',
            'end_date' => '25 Sep 2026',
            'duration' => 2,
            'status' => 'Pending',
            'reason' => 'Professional logistics certification exam.',
            'reviewer_comment' => null,
        ],
        (object) [
            'id' => 103,
            'staff_id' => 'EN-0049',
            'staff_name' => 'Nana Adjei',
            'initials' => 'NA',
            'unit' => 'IT & Systems',
            'type' => 'Sick leave',
            'start_date' => '21 Sep 2026',
            'end_date' => '22 Sep 2026',
            'duration' => 2,
            'status' => 'Pending',
            'reason' => 'Dental procedure and recovery day.',
            'reviewer_comment' => null,
        ],
        (object) [
            'id' => 104,
            'staff_id' => 'EN-0035',
            'staff_name' => 'Yaw Osei',
            'initials' => 'YO',
            'unit' => 'Finance & Accounts',
            'type' => 'Annual leave',
            'start_date' => '07 Sep 2026',
            'end_date' => '11 Sep 2026',
            'duration' => 5,
            'status' => 'Approved',
            'reason' => 'Post-audit rest week.',
            'reviewer_comment' => 'Approved — month-end close completed ahead of schedule.',
        ],
        (object) [
            'id' => 105,
            'staff_id' => 'EN-0055',
            'staff_name' => 'Kofi Tetteh',
            'initials' => 'KT',
            'unit' => 'Operations',
            'type' => 'Other leave',
            'start_date' => '01 Sep 2026',
            'end_date' => '03 Sep 2026',
            'duration' => 3,
            'status' => 'Rejected',
            'reason' => 'Personal travel during peak inventory count.',
            'reviewer_comment' => 'Please reschedule to the following week after stock count closes.',
        ],
    ]);

    return compact('staff', 'units', 'positions', 'leaveQueue');
};

/*
|--------------------------------------------------------------------------
| Role Dashboards
|--------------------------------------------------------------------------
*/
Route::get('/dashboard/admin', function () use ($previewData) {
    session(['preview_role' => 'admin']);

    try {
        if (Schema::hasTable('staff')) {
            $total = DB::table('staff')->count();
            $active = DB::table('staff')->where('employment_status', 'Active')->count();

            $pendingRequests = Schema::hasTable('leave_requests')
                ? DB::table('leave_requests')->where('status', 'Pending')->count()
                : 0;

            $byDepartment = DB::table('staff')
                ->selectRaw("COALESCE(department, 'Unassigned') AS name, COUNT(*) AS total")
                ->groupBy('department')
                ->orderByDesc('total')
                ->get();

            $byWorkMode = DB::table('staff')
                ->selectRaw("COALESCE(work_mode, 'Unassigned') AS name, COUNT(*) AS total")
                ->groupBy('work_mode')
                ->orderByDesc('total')
                ->get();

            $byStatus = DB::table('staff')
                ->selectRaw("COALESCE(employment_status, 'Unassigned') AS name, COUNT(*) AS total")
                ->groupBy('employment_status')
                ->orderByDesc('total')
                ->get();

            $byCategory = DB::table('staff')
                ->selectRaw("COALESCE(staff_category, 'Unassigned') AS name, COUNT(*) AS total")
                ->groupBy('staff_category')
                ->orderByDesc('total')
                ->get();

            $recentStaff = DB::table('staff')
                ->orderByDesc('created_at')
                ->limit(8)
                ->get();

            return view('dashboards.admin', [
                'total' => $total,
                'active' => $active,
                'pendingRequests' => $pendingRequests,
                'inactive' => $total - $active,
                'byDepartment' => $byDepartment,
                'byWorkMode' => $byWorkMode,
                'byStatus' => $byStatus,
                'byCategory' => $byCategory,
                'recentStaff' => $recentStaff,
            ]);
        }
    } catch (\Throwable $e) {
        // Fall back to UI preview dataset when local MySQL is not connected.
    }

    $data = $previewData();
    $staff = $data['staff'];
    $total = $staff->count();
    $active = $staff->where('employment_status', 'Active')->count();

    return view('dashboards.admin', [
        'total' => $total,
        'active' => $active,
        'pendingRequests' => $data['leaveQueue']->where('status', 'Pending')->count(),
        'inactive' => $total - $active,
        'byDepartment' => $staff->groupBy('department')->map(fn ($g, $k) => (object) ['name' => $k, 'total' => $g->count()])->values(),
        'byWorkMode' => $staff->groupBy('work_mode')->map(fn ($g, $k) => (object) ['name' => $k, 'total' => $g->count()])->values(),
        'byStatus' => $staff->groupBy('employment_status')->map(fn ($g, $k) => (object) ['name' => $k, 'total' => $g->count()])->values(),
        'byCategory' => $staff->groupBy('staff_category')->map(fn ($g, $k) => (object) ['name' => $k, 'total' => $g->count()])->values(),
        'recentStaff' => $staff->take(6),
    ]);
})->name('dashboard.admin');

Route::get('/dashboard/hr', function () use ($previewData) {
    session(['preview_role' => 'hr']);
    $data = $previewData();
    $staff = $data['staff'];

    $colors = ['Permanent' => 'moss', 'Contract' => 'amber', 'Probation' => 'slate', 'Internship' => 'other'];
    $byEmploymentType = $staff->groupBy('employment_type')->map(fn ($g, $k) => (object) [
        'name' => $k,
        'total' => $g->count(),
        'color' => $colors[$k] ?? 'slate',
    ])->values();

    return view('dashboards.hr', [
        'totalStaff' => $staff->count(),
        'activeStaff' => $staff->where('employment_status', 'Active')->count(),
        'onLeaveToday' => $staff->where('employment_status', 'On Leave')->count(),
        'nonPermanentCount' => $staff->where('employment_type', '!=', 'Permanent')->count(),
        'positionsCount' => $data['positions']->count(),
        'units' => $data['units'],
        'unitsWithHead' => $data['units']->whereNotNull('head_name')->count(),
        'pendingLeave' => $data['leaveQueue']->where('status', 'Pending')->values(),
        'byEmploymentType' => $byEmploymentType,
    ]);
})->name('dashboard.hr');

Route::get('/dashboard/headunit', function () use ($previewData) {
    session(['preview_role' => 'headunit']);
    $data = $previewData();

    $unit = $data['units']->first();
    $unitStaff = $data['staff']->where('unit', $unit->name)->values();
    $unitHead = $unitStaff->firstWhere('full_name', $unit->head_name) ?? $unitStaff->first();
    $presentCount = $unitStaff->where('employment_status', 'Active')->count();
    $onLeaveCount = $unitStaff->where('employment_status', 'On Leave')->count();
    $coveragePct = $unitStaff->count() > 0 ? round($presentCount / $unitStaff->count() * 100) : 100;

    return view('dashboards.headunit', [
        'unit' => $unit,
        'unitHead' => $unitHead,
        'unitStaff' => $unitStaff,
        'presentCount' => $presentCount,
        'onLeaveCount' => $onLeaveCount,
        'coveragePct' => $coveragePct,
        'pendingRequests' => $data['leaveQueue']
            ->where('unit', $unit->name)
            ->where('status', 'Pending')
            ->values(),
    ]);
})->name('dashboard.headunit');

Route::get('/dashboard/staff', function () {
    session(['preview_role' => 'staff']);

    $user = (object) [
        'first_name' => 'Ama',
        'full_name' => 'Ama Mensah',
        'initials' => 'AM',
        'staff_id' => 'EN-0042',
        'position_title' => 'Operations Officer',
        'unit_name' => 'Operations',
        'employment_type' => 'Permanent',
        'employment_status' => 'Active',
        'staff_category' => 'Junior Staff',
        'date_joined' => '12 Mar 2023',
        'email' => 'ama.mensah@enar.local',
    ];

    $leaveByType = collect([
        (object) ['name' => 'Annual', 'used' => 8, 'allocated' => 21, 'css_class' => 'annual'],
        (object) ['name' => 'Sick', 'used' => 2, 'allocated' => 10, 'css_class' => 'sick'],
        (object) ['name' => 'Study', 'used' => 0, 'allocated' => 5, 'css_class' => 'study'],
        (object) ['name' => 'Other', 'used' => 1, 'allocated' => 3, 'css_class' => 'other'],
    ]);

    $leaveRequests = collect([
        (object) [
            'type' => 'Annual leave',
            'start_date' => '4 Aug 2026',
            'end_date' => '8 Aug 2026',
            'duration' => 5,
            'status' => 'Approved',
            'comment' => 'Family visit.',
        ],
        (object) [
            'type' => 'Sick leave',
            'start_date' => '21 Jul 2026',
            'end_date' => '22 Jul 2026',
            'duration' => 2,
            'status' => 'Approved',
            'comment' => null,
        ],
        (object) [
            'type' => 'Annual leave',
            'start_date' => '15 Sep 2026',
            'end_date' => '19 Sep 2026',
            'duration' => 5,
            'status' => 'Pending',
            'comment' => 'Awaiting unit head review.',
        ],
    ]);

    return view('dashboards.staff', [
        'user' => $user,
        'leaveBalance' => 10,
        'totalLeaveDays' => 21,
        'pendingCount' => 1,
        'approvedCount' => 2,
        'daysTakenThisYear' => 11,
        'leaveByType' => $leaveByType,
        'leaveRequests' => $leaveRequests,
    ]);
})->name('dashboard.staff');

/*
|--------------------------------------------------------------------------
| Staff Management Module (UI Preview)
|--------------------------------------------------------------------------
*/
Route::get('/staff', function () use ($previewData) {
    $data = $previewData();

    return view('staff.index', [
        'staffList' => $data['staff'],
        'units' => $data['units']->pluck('name'),
        'categories' => ['Executive', 'Senior Staff', 'Junior Staff', 'Technical / Support', 'Intern'],
        'employmentTypes' => ['Permanent', 'Contract', 'Probation', 'Part-Time', 'Internship'],
    ]);
})->name('staff.index');

Route::get('/staff/create', function () use ($previewData) {
    $data = $previewData();

    return view('staff.create', [
        'units' => $data['units']->pluck('name'),
        'positions' => $data['positions']->pluck('title'),
    ]);
})->name('staff.create');

Route::post('/staff', function (Request $request) {
    $request->validate([
        'first_name' => ['required', 'string', 'max:100'],
        'last_name' => ['required', 'string', 'max:100'],
        'email' => ['required', 'email'],
        'staff_id' => ['required', 'string', 'max:40'],
        'unit' => ['required', 'string'],
        'position' => ['required', 'string'],
    ]);

    return redirect()
        ->route('staff.index')
        ->with('status', 'Staff record for ' . $request->input('first_name') . ' ' . $request->input('last_name') . ' validated (UI preview).');
})->name('staff.store');

Route::get('/staff/{id}', function (int $id) use ($previewData) {
    $data = $previewData();
    $staff = $data['staff']->firstWhere('id', $id) ?? $data['staff']->first();

    $staffLeave = $data['leaveQueue']
        ->where('staff_id', $staff->staff_id)
        ->map(fn ($r) => (object) [
            'type' => $r->type,
            'start_date' => $r->start_date,
            'end_date' => $r->end_date,
            'duration' => $r->duration,
            'status' => $r->status,
            'comment' => $r->reviewer_comment ?? $r->reason,
        ])
        ->values();

    return view('staff.show', [
        'staff' => $staff,
        'staffLeave' => $staffLeave,
    ]);
})->whereNumber('id')->name('staff.show');

Route::get('/staff/{id}/edit', function (int $id) use ($previewData) {
    $data = $previewData();
    $staff = $data['staff']->firstWhere('id', $id) ?? $data['staff']->first();

    return view('staff.edit', [
        'staff' => $staff,
        'units' => $data['units']->pluck('name'),
        'positions' => $data['positions']->pluck('title'),
    ]);
})->whereNumber('id')->name('staff.edit');

Route::post('/staff/{id}', function (Request $request, int $id) {
    $request->validate([
        'first_name' => ['required', 'string', 'max:100'],
        'last_name' => ['required', 'string', 'max:100'],
        'email' => ['required', 'email'],
    ]);

    return redirect()
        ->route('staff.show', ['id' => $id])
        ->with('status', 'Staff record updates saved (UI preview).');
})->whereNumber('id')->name('staff.update');

Route::post('/staff/{id}/archive', function (int $id) {
    return redirect()
        ->route('staff.show', ['id' => $id])
        ->with('status', 'Staff archive status toggled (UI preview — records are never hard-deleted).');
})->whereNumber('id')->name('staff.archive');

/*
|--------------------------------------------------------------------------
| Units & Job Positions Modules (UI Preview)
|--------------------------------------------------------------------------
*/
Route::get('/units', function () use ($previewData) {
    $data = $previewData();

    return view('units.index', [
        'units' => $data['units'],
        'staffOptions' => $data['staff']->pluck('full_name'),
    ]);
})->name('units.index');

Route::post('/units', function (Request $request) {
    $request->validate([
        'name' => ['required', 'string', 'max:120'],
        'code' => ['required', 'string', 'max:30'],
    ]);

    return redirect()
        ->route('units.index')
        ->with('status', 'Unit "' . $request->input('name') . '" saved (UI preview).');
})->name('units.store');

Route::get('/units/{id}', function (int $id) use ($previewData) {
    $data = $previewData();
    $unit = $data['units']->firstWhere('id', $id) ?? $data['units']->first();
    $members = $data['staff']->where('unit', $unit->name)->values();

    return view('units.show', [
        'unit' => $unit,
        'members' => $members,
    ]);
})->whereNumber('id')->name('units.show');

Route::get('/positions', function () use ($previewData) {
    $data = $previewData();

    return view('positions.index', [
        'positions' => $data['positions'],
        'units' => $data['units']->pluck('name'),
    ]);
})->name('positions.index');

Route::post('/positions', function (Request $request) {
    $request->validate([
        'title' => ['required', 'string', 'max:120'],
        'code' => ['required', 'string', 'max:30'],
    ]);

    return redirect()
        ->route('positions.index')
        ->with('status', 'Job position "' . $request->input('title') . '" saved (UI preview).');
})->name('positions.store');

/*
|--------------------------------------------------------------------------
| Leave Management & Profile Modules (UI Preview)
|--------------------------------------------------------------------------
*/
Route::get('/leave', function () {
    session(['preview_role' => 'staff']);

    $leaveByType = collect([
        (object) ['name' => 'Annual', 'used' => 8, 'allocated' => 21, 'icon' => '☀', 'icon_tone' => 'amber'],
        (object) ['name' => 'Sick', 'used' => 2, 'allocated' => 10, 'icon' => '✚', 'icon_tone' => 'moss'],
        (object) ['name' => 'Study', 'used' => 0, 'allocated' => 5, 'icon' => '✎', 'icon_tone' => 'navy'],
        (object) ['name' => 'Other', 'used' => 1, 'allocated' => 3, 'icon' => '◔', 'icon_tone' => 'slate'],
    ]);

    $leaveRequests = collect([
        (object) [
            'type' => 'Annual leave',
            'start_date' => '15 Sep 2026',
            'end_date' => '19 Sep 2026',
            'duration' => 5,
            'status' => 'Pending',
            'submitted_at' => '02 Sep 2026',
            'comment' => 'Awaiting unit head review.',
        ],
        (object) [
            'type' => 'Annual leave',
            'start_date' => '04 Aug 2026',
            'end_date' => '08 Aug 2026',
            'duration' => 5,
            'status' => 'Approved',
            'submitted_at' => '18 Jul 2026',
            'comment' => 'Approved by Kwame Boateng.',
        ],
        (object) [
            'type' => 'Sick leave',
            'start_date' => '21 Jul 2026',
            'end_date' => '22 Jul 2026',
            'duration' => 2,
            'status' => 'Approved',
            'submitted_at' => '21 Jul 2026',
            'comment' => 'Medical note recorded.',
        ],
        (object) [
            'type' => 'Other leave',
            'start_date' => '11 May 2026',
            'end_date' => '12 May 2026',
            'duration' => 2,
            'status' => 'Rejected',
            'submitted_at' => '06 May 2026',
            'comment' => 'Clashed with quarterly inventory audit.',
        ],
    ]);

    return view('leave.index', [
        'leaveByType' => $leaveByType,
        'leaveRequests' => $leaveRequests,
    ]);
})->name('leave.index');

Route::get('/leave/request', function () {
    session(['preview_role' => 'staff']);

    $leaveBalances = [
        'Annual' => ['label' => 'Annual leave', 'allocated' => 21, 'remaining' => 13],
        'Sick' => ['label' => 'Sick leave', 'allocated' => 10, 'remaining' => 8],
        'Study' => ['label' => 'Study leave', 'allocated' => 5, 'remaining' => 5],
        'Other' => ['label' => 'Other leave', 'allocated' => 3, 'remaining' => 2],
    ];

    return view('leave.create', [
        'leaveBalances' => $leaveBalances,
    ]);
})->name('leave.create');

Route::post('/leave/request', function (Request $request) {
    $request->validate([
        'leave_type' => ['required', 'string'],
        'start_date' => ['required', 'date'],
        'end_date' => ['required', 'date', 'after_or_equal:start_date'],
    ]);

    return redirect()
        ->route('leave.index')
        ->with('status', $request->input('leave_type') . ' leave request submitted for approval (UI preview).');
})->name('leave.store');

Route::get('/leave/approvals', function () use ($previewData) {
    $data = $previewData();

    return view('leave.approvals', [
        'requests' => $data['leaveQueue'],
    ]);
})->name('leave.approvals');

Route::post('/leave/{id}/decide', function (Request $request, int $id) {
    $decision = $request->input('decision', 'Updated');

    return redirect()
        ->back()
        ->with('status', "Leave request #{$id} marked as {$decision} (UI preview).");
})->whereNumber('id')->name('leave.decide');

Route::get('/profile/edit', function () {
    $user = (object) [
        'first_name' => 'Ama',
        'last_name' => 'Mensah',
        'full_name' => 'Ama Mensah',
        'staff_id' => 'EN-0042',
        'email' => 'ama.mensah@enar.local',
        'phone' => '+233 24 412 8890',
        'emergency_contact' => 'Kojo Mensah · +233 20 554 1190',
        'address' => '14 Liberation Road, East Legon, Accra',
        'unit_name' => 'Operations',
        'position_title' => 'Operations Officer',
        'staff_category' => 'Junior Staff',
        'employment_type' => 'Permanent',
        'employment_status' => 'Active',
        'date_joined' => '12 Mar 2023',
    ];

    return view('profile.edit', [
        'user' => $user,
    ]);
})->name('profile.edit');

Route::post('/profile/edit', function (Request $request) {
    $request->validate([
        'first_name' => ['required', 'string', 'max:100'],
        'last_name' => ['required', 'string', 'max:100'],
    ]);

    return redirect()
        ->route('profile.edit')
        ->with('status', 'Profile contact details updated (UI preview).');
})->name('profile.update');
