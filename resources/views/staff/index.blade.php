{{-- Staff Directory: searchable, filterable workforce roster --}}
@extends('layouts.app')

@section('title', 'Staff Directory')

@section('content')

<div class="topbar">
    <div>
        <div class="crumb">Workforce / Staff Management</div>
        <h1>Staff directory</h1>
        <p class="topbar-sub">Search and filter active and archived staff across units, positions, and classifications.</p>
    </div>
    <div class="topbar-actions">
        <a href="{{ route('staff.create') }}" class="btn-amber">+ Add staff</a>
    </div>
</div>

{{-- ========== SUMMARY STRIP ========== --}}
<div class="stat-row four">
    <div class="stat-card">
        <div class="stat-ic navy">Σ</div>
        <div>
            <div class="lbl">Total records</div>
            <div class="val">{{ $staffList->count() }}</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-ic moss">✓</div>
        <div>
            <div class="lbl">Active</div>
            <div class="val">{{ $staffList->where('employment_status', 'Active')->count() }}</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-ic amber">◔</div>
        <div>
            <div class="lbl">On leave</div>
            <div class="val">{{ $staffList->where('employment_status', 'On Leave')->count() }}</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-ic slate">◫</div>
        <div>
            <div class="lbl">Archived</div>
            <div class="val">{{ $staffList->whereIn('employment_status', ['Inactive', 'Archived'])->count() }}</div>
        </div>
    </div>
</div>

{{-- ========== SEARCH & FILTERS ========== --}}
<div class="card filter-card">
    <form method="GET" action="{{ route('staff.index') }}" class="filter-bar" data-live-filter="staff-table">
        <div class="filter-search">
            <label for="staff-search" class="sr-only">Search staff</label>
            <input
                id="staff-search"
                type="search"
                name="q"
                value="{{ request('q') }}"
                placeholder="Search by name, Staff ID, email, or position..."
                data-filter-search
            >
        </div>

        <div class="filter-selects">
            <select name="unit" aria-label="Filter by unit" data-filter-key="unit">
                <option value="">All units</option>
                @foreach ($units as $unitName)
                    <option value="{{ $unitName }}" @selected(request('unit') === $unitName)>{{ $unitName }}</option>
                @endforeach
            </select>

            <select name="category" aria-label="Filter by staff category" data-filter-key="category">
                <option value="">All categories</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat }}" @selected(request('category') === $cat)>{{ $cat }}</option>
                @endforeach
            </select>

            <select name="type" aria-label="Filter by employment type" data-filter-key="type">
                <option value="">All employment types</option>
                @foreach ($employmentTypes as $type)
                    <option value="{{ $type }}" @selected(request('type') === $type)>{{ $type }}</option>
                @endforeach
            </select>

            <select name="status" aria-label="Filter by status" data-filter-key="status">
                <option value="">All statuses</option>
                <option value="Active" @selected(request('status') === 'Active')>Active</option>
                <option value="On Leave" @selected(request('status') === 'On Leave')>On Leave</option>
                <option value="Inactive" @selected(request('status') === 'Inactive')>Inactive</option>
                <option value="Archived" @selected(request('status') === 'Archived')>Archived</option>
            </select>

            <button type="button" class="btn-subtle" data-filter-reset>Reset</button>
        </div>
    </form>
</div>

{{-- ========== DIRECTORY TABLE ========== --}}
<div class="card">
    <div class="card-head">
        <h2>Roster <span class="count-pill" data-filter-count>{{ $staffList->count() }}</span></h2>
        <span class="head-note">Staff records are archived rather than permanently deleted.</span>
    </div>

    <div class="table-wrap">
        <table class="data-table" id="staff-table">
            <thead>
                <tr>
                    <th>Staff member</th>
                    <th>Unit &amp; position</th>
                    <th>Classification</th>
                    <th>Work mode</th>
                    <th>Status</th>
                    <th class="col-actions">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($staffList as $member)
                    <tr
                        data-filter-row
                        data-search="{{ strtolower($member->full_name . ' ' . $member->staff_id . ' ' . $member->email . ' ' . $member->position . ' ' . $member->unit) }}"
                        data-unit="{{ $member->unit }}"
                        data-category="{{ $member->staff_category }}"
                        data-type="{{ $member->employment_type }}"
                        data-status="{{ $member->employment_status }}"
                    >
                        <td>
                            <div class="rt-id">
                                <div class="rt-avatar">{{ $member->initials }}</div>
                                <div>
                                    <a href="{{ route('staff.show', ['id' => $member->id]) }}" class="cell-primary cell-link">{{ $member->full_name }}</a>
                                    <div class="cell-sub">{{ $member->staff_id }} · {{ $member->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="cell-primary">{{ $member->position }}</div>
                            <div class="cell-sub">{{ $member->unit }}</div>
                        </td>
                        <td>
                            <div class="cell-primary">{{ $member->employment_type }}</div>
                            <div class="cell-sub">{{ $member->staff_category }}</div>
                        </td>
                        <td>
                            <span class="rt-mode">{{ $member->work_mode }}</span>
                        </td>
                        <td>
                            <span class="status-pill {{ str_replace(' ', '-', strtolower($member->employment_status)) }}">
                                {{ $member->employment_status }}
                            </span>
                        </td>
                        <td class="col-actions">
                            <div class="action-group">
                                <a href="{{ route('staff.show', ['id' => $member->id]) }}" class="table-link">View</a>
                                <a href="{{ route('staff.edit', ['id' => $member->id]) }}" class="table-link">Edit</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <div class="empty-icon">◫</div>
                                <p>No staff records found. Add your first team member to get started.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="empty-state is-hidden" data-filter-empty>
        <div class="empty-icon">⌕</div>
        <p>No staff match your current search and filter selection.</p>
    </div>
</div>

@endsection
