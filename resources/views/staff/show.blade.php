{{-- Staff Detail / Profile View --}}
@extends('layouts.app')

@section('title', $staff->full_name)

@section('content')

<div class="topbar">
    <div>
        <div class="crumb"><a href="{{ route('staff.index') }}">Staff Directory</a> / {{ $staff->staff_id }}</div>
        <h1>Staff profile</h1>
    </div>
    <div class="topbar-actions">
        <a href="{{ route('staff.index') }}" class="btn-subtle">← Directory</a>
        <a href="{{ route('staff.edit', ['id' => $staff->id]) }}" class="btn-amber">Edit record</a>
    </div>
</div>

{{-- ========== PROFILE HERO ========== --}}
<div class="hero-card">
    <div class="hero-grid">
        <div>
            <div class="hero-id">
                <div class="hero-avatar">{{ $staff->initials }}</div>
                <div>
                    <div class="hero-name">{{ $staff->full_name }}</div>
                    <div class="hero-role">{{ $staff->position }} · {{ $staff->unit }}</div>
                </div>
            </div>
            <div class="hero-meta">
                <div class="hero-meta-item">
                    <div class="k">Staff ID</div>
                    <div class="v">{{ $staff->staff_id }}</div>
                </div>
                <div class="hero-meta-item">
                    <div class="k">Employment type</div>
                    <div class="v">{{ $staff->employment_type }}</div>
                </div>
                <div class="hero-meta-item">
                    <div class="k">Date joined</div>
                    <div class="v">{{ $staff->date_joined }}</div>
                </div>
                <div class="hero-meta-item">
                    <div class="k">Status</div>
                    <div class="v">{{ $staff->employment_status }}</div>
                </div>
            </div>
        </div>

        <div class="unit-hero-cta">
            <div class="unit-coverage">
                <div class="ring-label">Work mode</div>
                <div class="ring-days">{{ $staff->work_mode }}</div>
                <div class="ring-sub">{{ $staff->staff_category }}</div>
            </div>
        </div>
    </div>
</div>

{{-- ========== DETAILS + LEAVE HISTORY ========== --}}
<div class="content-grid">
    <div class="left-col">
        <div class="card">
            <div class="card-head">
                <h2>Employment record</h2>
                <a href="{{ route('staff.edit', ['id' => $staff->id]) }}">Edit</a>
            </div>
            <div class="profile-body">
                <div class="pfield"><span class="k">Unit / Department</span><span class="v">{{ $staff->unit }}</span></div>
                <div class="pfield"><span class="k">Job position</span><span class="v">{{ $staff->position }}</span></div>
                <div class="pfield"><span class="k">Staff category</span><span class="v">{{ $staff->staff_category }}</span></div>
                <div class="pfield"><span class="k">Employment type</span><span class="v">{{ $staff->employment_type }}</span></div>
                <div class="pfield">
                    <span class="k">Status</span>
                    <span class="v"><span class="status-pill {{ str_replace(' ', '-', strtolower($staff->employment_status)) }}">{{ $staff->employment_status }}</span></span>
                </div>
                <div class="pfield"><span class="k">Email</span><span class="v">{{ $staff->email }}</span></div>
                <div class="pfield"><span class="k">Phone</span><span class="v">{{ $staff->phone }}</span></div>
            </div>
        </div>

        {{-- Archive / Deactivate (no hard delete) --}}
        <div class="card danger-zone-card">
            <div class="card-head">
                <h2>Archive staff record</h2>
            </div>
            <div class="profile-body">
                <p class="danger-copy">
                    Deactivating marks this staff member as <strong>Archived</strong> while preserving historical leave and unit records. Records are never permanently deleted.
                </p>
                <form method="POST" action="{{ route('staff.archive', ['id' => $staff->id]) }}">
                    @csrf
                    <button type="submit" class="btn-danger-outline">
                        {{ $staff->employment_status === 'Archived' ? 'Restore to Active' : 'Archive staff member' }}
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Leave history --}}
    <div class="card">
        <div class="card-head">
            <h2>Leave history</h2>
            <span class="head-note">{{ $staffLeave->count() }} {{ Str::plural('record', $staffLeave->count()) }}</span>
        </div>
        <div class="timeline">
            @forelse ($staffLeave as $leave)
                <div class="tl-item">
                    <div class="tl-dot-col">
                        <div class="tl-dot {{ strtolower($leave->status) }}"></div>
                        @if (!$loop->last)
                            <div class="tl-line"></div>
                        @endif
                    </div>
                    <div class="tl-body">
                        <div class="tl-top">
                            <div>
                                <div class="tl-type">{{ $leave->type }}</div>
                                <div class="tl-dates">{{ $leave->start_date }} – {{ $leave->end_date }} · {{ $leave->duration }} {{ Str::plural('day', $leave->duration) }}</div>
                            </div>
                            <span class="status-pill {{ strtolower($leave->status) }}">{{ $leave->status }}</span>
                        </div>
                        @if ($leave->comment)
                            <div class="tl-reason">{{ $leave->comment }}</div>
                        @endif
                    </div>
                </div>
            @empty
                <p class="timeline-empty">No leave requests recorded for this staff member.</p>
            @endforelse
        </div>
    </div>
</div>

@endsection
