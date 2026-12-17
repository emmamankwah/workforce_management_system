{{-- Unit Head dashboard: unit roster and unit-scoped leave approvals --}}
@extends('layouts.app')

@section('title', 'Unit Head Dashboard')
@section('role', 'headunit')

@section('content')

{{-- ========== HERO CARD ========== --}}
<div class="hero-card">
    <div class="hero-grid">
        <div>
            <div class="admin-hero-crumb">Dashboard / Unit Head</div>
            <div class="hero-id">
                <div class="hero-avatar">{{ $unitHead->initials }}</div>
                <div>
                    <div class="hero-name">{{ $unit->name }} Unit</div>
                    <div class="hero-role">Led by {{ $unitHead->full_name }} · {{ $unit->code }}</div>
                </div>
            </div>
            <div class="hero-meta">
                <div class="hero-meta-item">
                    <div class="k">Unit headcount</div>
                    <div class="v">{{ $unitStaff->count() }} staff</div>
                </div>
                <div class="hero-meta-item">
                    <div class="k">Present today</div>
                    <div class="v">{{ $presentCount }} active</div>
                </div>
                <div class="hero-meta-item">
                    <div class="k">On leave</div>
                    <div class="v">{{ $onLeaveCount }} away</div>
                </div>
                <div class="hero-meta-item">
                    <div class="k">Pending reviews</div>
                    <div class="v">{{ $pendingRequests->count() }} requests</div>
                </div>
            </div>
        </div>

        <div class="unit-hero-cta">
            <div class="unit-coverage">
                <div class="ring-label">Unit coverage</div>
                <div class="ring-days">{{ $coveragePct }}%</div>
                <div class="ring-sub">{{ $presentCount }} of {{ $unitStaff->count() }} staff available</div>
            </div>
            <a href="{{ route('leave.approvals') }}" class="btn-amber">Review leave queue</a>
        </div>
    </div>
</div>

{{-- ========== UNIT STATS ========== --}}
<div class="stat-row">
    <div class="stat-card">
        <div class="stat-ic amber">◔</div>
        <div>
            <div class="lbl">Awaiting my review</div>
            <div class="val">{{ $pendingRequests->count() }} {{ Str::plural('request', $pendingRequests->count()) }}</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-ic moss">✓</div>
        <div>
            <div class="lbl">Active team members</div>
            <div class="val">{{ $presentCount }} staff</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-ic slate">⚑</div>
        <div>
            <div class="lbl">Scheduled leave</div>
            <div class="val">{{ $onLeaveCount }} {{ Str::plural('member', $onLeaveCount) }}</div>
        </div>
    </div>
</div>

{{-- ========== LEAVE APPROVALS + UNIT ROSTER ========== --}}
<div class="content-grid">
    {{-- Pending leave requests for this unit --}}
    <div class="card">
        <div class="card-head">
            <h2>Unit leave requests</h2>
            <a href="{{ route('leave.approvals') }}">All reviews</a>
        </div>
        <div class="approval-list">
            @forelse ($pendingRequests as $req)
                <div class="approval-row stacked">
                    <div class="approval-main">
                        <div class="rt-avatar">{{ $req->initials }}</div>
                        <div class="approval-info">
                            <div class="approval-top">
                                <span class="rt-name">{{ $req->staff_name }}</span>
                                <span class="status-pill pending">Pending</span>
                            </div>
                            <div class="approval-meta">
                                <strong>{{ $req->type }}</strong> · {{ $req->start_date }} – {{ $req->end_date }}
                                ({{ $req->duration }} {{ Str::plural('day', $req->duration) }})
                            </div>
                            @if ($req->reason)
                                <p class="approval-note">{{ $req->reason }}</p>
                            @endif
                        </div>
                    </div>

                    <form method="POST" action="{{ route('leave.decide', ['id' => $req->id]) }}" class="inline-review-form">
                        @csrf
                        <input
                            type="text"
                            name="comment"
                            class="inline-comment"
                            placeholder="Add optional reviewer note..."
                            aria-label="Reviewer comment for {{ $req->staff_name }}"
                        >
                        <div class="approval-actions">
                            <button type="submit" name="decision" value="Approved" class="btn-sm btn-approve">Approve</button>
                            <button type="submit" name="decision" value="Rejected" class="btn-sm btn-reject">Reject</button>
                        </div>
                    </form>
                </div>
            @empty
                <div class="empty-state">
                    <div class="empty-icon">✓</div>
                    <p>No pending leave requests in {{ $unit->name }}.</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Unit staff roster --}}
    <div class="card">
        <div class="card-head">
            <h2>{{ $unit->name }} staff roster</h2>
            <a href="{{ route('staff.index') }}">Open directory</a>
        </div>
        <div class="recent-table">
            @foreach ($unitStaff as $member)
                <a href="{{ route('staff.show', ['id' => $member->id]) }}" class="rt-row rt-row-link">
                    <div class="rt-id">
                        <div class="rt-avatar">{{ $member->initials }}</div>
                        <div>
                            <div class="rt-name">{{ $member->full_name }}</div>
                            <div class="rt-role">{{ $member->position }} · {{ $member->staff_id }}</div>
                        </div>
                    </div>
                    <div class="rt-right">
                        <span class="status-pill {{ str_replace(' ', '-', strtolower($member->employment_status)) }}">{{ $member->employment_status }}</span>
                        <span class="rt-mode">{{ $member->employment_type }}</span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</div>

@endsection
