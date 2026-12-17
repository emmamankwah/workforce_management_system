{{-- HR / Admin Officer dashboard: operations, leave queue, and roster health --}}
@extends('layouts.app')

@section('title', 'HR Dashboard')
@section('role', 'hr')

@section('content')

{{-- ========== HERO BANNER ========== --}}
<div class="admin-hero hr-hero">
    <div class="admin-hero-glow"></div>
    <div class="admin-hero-inner">
        <div class="admin-hero-top">
            <div>
                <div class="admin-hero-crumb">Dashboard / HR &amp; Admin Officer</div>
                <h1 class="admin-hero-title">People &amp; records desk</h1>
                <p class="admin-hero-sub">Maintain staff records, manage units and positions, and keep leave reviews moving.</p>
            </div>
            <div class="hero-actions">
                <a href="{{ route('units.index') }}" class="btn-hero-ghost">Manage units</a>
                <a href="{{ route('staff.create') }}" class="btn-amber">+ Register staff</a>
            </div>
        </div>
        <div class="admin-hero-chips">
            <div class="ah-chip"><span class="k">On leave today</span><span class="v">{{ $onLeaveToday }}</span></div>
            <div class="ah-chip"><span class="k">Pending leave</span><span class="v">{{ $pendingLeave->count() }}</span></div>
            <div class="ah-chip"><span class="k">Active units</span><span class="v">{{ $units->count() }}</span></div>
            <div class="ah-chip"><span class="k">Job positions</span><span class="v">{{ $positionsCount }}</span></div>
        </div>
    </div>
</div>

{{-- ========== KEY STATS ========== --}}
<div class="stat-row four">
    <div class="stat-card">
        <div class="stat-ic moss">✓</div>
        <div>
            <div class="lbl">Active staff</div>
            <div class="val">{{ $activeStaff }}</div>
            <div class="delta">Of {{ $totalStaff }} total records</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-ic amber">◔</div>
        <div>
            <div class="lbl">Pending leave</div>
            <div class="val">{{ $pendingLeave->count() }}</div>
            <div class="delta">Needs HR or unit review</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-ic navy">⊞</div>
        <div>
            <div class="lbl">Units staffed</div>
            <div class="val">{{ $units->count() }}</div>
            <div class="delta">{{ $unitsWithHead }} with assigned head</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-ic slate">⚑</div>
        <div>
            <div class="lbl">Probation / Contract</div>
            <div class="val">{{ $nonPermanentCount }}</div>
            <div class="delta">Fixed-term &amp; interns</div>
        </div>
    </div>
</div>

{{-- ========== LEAVE QUEUE + EMPLOYMENT TYPE BREAKDOWN ========== --}}
<div class="content-grid">
    {{-- Employment type breakdown --}}
    <div class="left-col">
        <div class="card">
            <div class="card-head">
                <h2>Employment types</h2>
                <a href="{{ route('staff.index') }}">Filter roster</a>
            </div>
            <div class="breakdown-body">
                @foreach ($byEmploymentType as $row)
                    @php $pct = $totalStaff > 0 ? round($row->total / $totalStaff * 100) : 0; @endphp
                    <div class="bd-row">
                        <div class="bd-top">
                            <span class="name">{{ $row->name }}</span>
                            <span class="days">{{ $row->total }} · {{ $pct }}%</span>
                        </div>
                        <div class="bd-track">
                            <div class="bd-fill {{ $row->color }} bd-pct-{{ min(100, max(0, (int) $pct)) }}"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card">
            <div class="card-head">
                <h2>Quick HR actions</h2>
            </div>
            <div class="quick-actions-list">
                <a href="{{ route('staff.create') }}" class="qa-item">
                    <div>
                        <div class="qa-title">Add new staff record</div>
                        <div class="qa-sub">Assign unit, position, category, and status</div>
                    </div>
                    <span class="qa-arrow">→</span>
                </a>
                <a href="{{ route('units.index') }}" class="qa-item">
                    <div>
                        <div class="qa-title">Update unit heads</div>
                        <div class="qa-sub">Review department ownership and rosters</div>
                    </div>
                    <span class="qa-arrow">→</span>
                </a>
                <a href="{{ route('positions.index') }}" class="qa-item">
                    <div>
                        <div class="qa-title">Manage job positions</div>
                        <div class="qa-sub">Standardise titles before hiring</div>
                    </div>
                    <span class="qa-arrow">→</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Pending leave approval queue --}}
    <div class="card">
        <div class="card-head">
            <h2>Pending leave requests</h2>
            <a href="{{ route('leave.approvals') }}">Open full queue</a>
        </div>
        <div class="approval-list">
            @forelse ($pendingLeave as $req)
                <div class="approval-row">
                    <div class="approval-main">
                        <div class="rt-avatar">{{ $req->initials }}</div>
                        <div class="approval-info">
                            <div class="approval-top">
                                <span class="rt-name">{{ $req->staff_name }}</span>
                                <span class="rt-mode">{{ $req->unit }}</span>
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
                    <div class="approval-actions">
                        <form method="POST" action="{{ route('leave.decide', ['id' => $req->id]) }}">
                            @csrf
                            <input type="hidden" name="decision" value="Approved">
                            <button type="submit" class="btn-sm btn-approve">Approve</button>
                        </form>
                        <form method="POST" action="{{ route('leave.decide', ['id' => $req->id]) }}">
                            @csrf
                            <input type="hidden" name="decision" value="Rejected">
                            <button type="submit" class="btn-sm btn-reject">Reject</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <div class="empty-icon">✓</div>
                    <p>All leave requests are up to date.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

{{-- ========== UNITS SUMMARY ========== --}}
<div class="card">
    <div class="card-head">
        <h2>Units &amp; department snapshot</h2>
        <a href="{{ route('units.index') }}">View all units</a>
    </div>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Unit</th>
                    <th>Unit head</th>
                    <th>Headcount</th>
                    <th>On leave</th>
                    <th>Status</th>
                    <th class="col-actions">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($units as $unit)
                    <tr>
                        <td>
                            <div class="cell-primary">{{ $unit->name }}</div>
                            <div class="cell-sub">{{ $unit->code }}</div>
                        </td>
                        <td>{{ $unit->head_name ?? 'Unassigned' }}</td>
                        <td class="cell-mono">{{ $unit->staff_count }}</td>
                        <td class="cell-mono">{{ $unit->on_leave }}</td>
                        <td><span class="status-pill active">Active</span></td>
                        <td class="col-actions">
                            <a href="{{ route('units.show', ['id' => $unit->id]) }}" class="table-link">Inspect</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
