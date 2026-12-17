{{-- Staff Leave History --}}
@extends('layouts.app')

@section('title', 'My Leave')
@section('role', 'staff')

@section('content')

<div class="topbar">
    <div>
        <div class="crumb"><a href="{{ route('dashboard.staff') }}">Dashboard</a> / My Leave</div>
        <h1>My leave history</h1>
        <p class="topbar-sub">Track your leave balances and review the status of every submitted request.</p>
    </div>
    <a href="{{ route('leave.create') }}" class="btn-amber">+ Request leave</a>
</div>

{{-- ========== BALANCE CARDS ========== --}}
<div class="stat-row four">
    @foreach ($leaveByType as $type)
        @php $remaining = max(0, $type->allocated - $type->used); @endphp
        <div class="stat-card">
            <div class="stat-ic {{ $type->icon_tone }}">{{ $type->icon }}</div>
            <div>
                <div class="lbl">{{ $type->name }} leave</div>
                <div class="val">{{ $remaining }} <span class="val-unit">left</span></div>
                <div class="delta">{{ $type->used }} of {{ $type->allocated }} days used</div>
            </div>
        </div>
    @endforeach
</div>

{{-- ========== HISTORY TABLE WITH STATUS TABS ========== --}}
<div class="card">
    <div class="card-head card-head-wrap">
        <h2>Submitted requests</h2>
        <div class="tab-bar" data-tab-filter="staff-leave-list" role="tablist">
            <button type="button" class="tab-btn is-active" data-tab-value="all">All ({{ $leaveRequests->count() }})</button>
            <button type="button" class="tab-btn" data-tab-value="pending">Pending ({{ $leaveRequests->where('status', 'Pending')->count() }})</button>
            <button type="button" class="tab-btn" data-tab-value="approved">Approved ({{ $leaveRequests->where('status', 'Approved')->count() }})</button>
            <button type="button" class="tab-btn" data-tab-value="rejected">Rejected ({{ $leaveRequests->where('status', 'Rejected')->count() }})</button>
        </div>
    </div>

    <div class="table-wrap">
        <table class="data-table" id="staff-leave-list">
            <thead>
                <tr>
                    <th>Leave type</th>
                    <th>Dates</th>
                    <th>Duration</th>
                    <th>Status</th>
                    <th>Reviewer note</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($leaveRequests as $leave)
                    <tr data-tab-item="{{ strtolower($leave->status) }}">
                        <td>
                            <div class="cell-primary">{{ $leave->type }}</div>
                            <div class="cell-sub">Submitted {{ $leave->submitted_at }}</div>
                        </td>
                        <td>{{ $leave->start_date }} – {{ $leave->end_date }}</td>
                        <td class="cell-mono">{{ $leave->duration }} {{ Str::plural('day', $leave->duration) }}</td>
                        <td><span class="status-pill {{ strtolower($leave->status) }}">{{ $leave->status }}</span></td>
                        <td class="cell-note">{{ $leave->comment ?: '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <p>You have not submitted any leave requests yet.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
