{{-- Unit Detail & Staff Roster --}}
@extends('layouts.app')

@section('title', $unit->name . ' Unit')

@section('content')

<div class="topbar">
    <div>
        <div class="crumb"><a href="{{ route('units.index') }}">Units &amp; Departments</a> / {{ $unit->code }}</div>
        <h1>{{ $unit->name }}</h1>
        <p class="topbar-sub">{{ $unit->description }}</p>
    </div>
    <div class="topbar-actions">
        <a href="{{ route('units.index') }}" class="btn-subtle">← All units</a>
        <a href="{{ route('staff.create') }}" class="btn-amber">+ Add staff to unit</a>
    </div>
</div>

<div class="stat-row">
    <div class="stat-card">
        <div class="stat-ic navy">★</div>
        <div>
            <div class="lbl">Unit head</div>
            <div class="val val-sm">{{ $unit->head_name ?? 'Unassigned' }}</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-ic moss">Σ</div>
        <div>
            <div class="lbl">Total members</div>
            <div class="val">{{ $members->count() }}</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-ic amber">◔</div>
        <div>
            <div class="lbl">On leave</div>
            <div class="val">{{ $members->where('employment_status', 'On Leave')->count() }}</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-head">
        <h2>Staff in {{ $unit->name }}</h2>
        <span class="head-note">{{ $members->count() }} {{ Str::plural('member', $members->count()) }}</span>
    </div>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Staff member</th>
                    <th>Position</th>
                    <th>Classification</th>
                    <th>Status</th>
                    <th class="col-actions">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($members as $member)
                    <tr>
                        <td>
                            <div class="rt-id">
                                <div class="rt-avatar">{{ $member->initials }}</div>
                                <div>
                                    <a href="{{ route('staff.show', ['id' => $member->id]) }}" class="cell-primary cell-link">{{ $member->full_name }}</a>
                                    <div class="cell-sub">{{ $member->staff_id }} · {{ $member->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $member->position }}</td>
                        <td>
                            <div class="cell-primary">{{ $member->employment_type }}</div>
                            <div class="cell-sub">{{ $member->staff_category }}</div>
                        </td>
                        <td>
                            <span class="status-pill {{ str_replace(' ', '-', strtolower($member->employment_status)) }}">{{ $member->employment_status }}</span>
                        </td>
                        <td class="col-actions">
                            <a href="{{ route('staff.show', ['id' => $member->id]) }}" class="table-link">Profile</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <p>No staff assigned to this unit yet.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
