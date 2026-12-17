{{-- Submit Leave Request (auto-calculates duration live) --}}
@extends('layouts.app')

@section('title', 'Request Leave')
@section('role', 'staff')

@section('content')

<div class="topbar">
    <div>
        <div class="crumb"><a href="{{ route('leave.index') }}">My Leave</a> / New Request</div>
        <h1>Request leave</h1>
        <p class="topbar-sub">Pick your leave type and dates. Duration is calculated automatically before submission.</p>
    </div>
    <a href="{{ route('leave.index') }}" class="btn-subtle">← My leave history</a>
</div>

<div class="content-grid">
    {{-- Request Form --}}
    <div class="card">
        <div class="card-head">
            <h2>Leave request details</h2>
            <span class="head-note">Routed to your Unit Head &amp; HR</span>
        </div>

        <form method="POST" action="{{ route('leave.store') }}" class="form-body" data-leave-calculator>
            @csrf

            <div class="form-field">
                <label for="leave_type">Leave type <span class="req">*</span></label>
                <select id="leave_type" name="leave_type" required data-leave-type>
                    @foreach ($leaveBalances as $key => $info)
                        <option
                            value="{{ $key }}"
                            data-remaining="{{ $info['remaining'] }}"
                            @selected(old('leave_type', 'Annual') === $key)
                        >
                            {{ $info['label'] }} ({{ $info['remaining'] }} days remaining)
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-grid two">
                <div class="form-field">
                    <label for="start_date">Start date <span class="req">*</span></label>
                    <input
                        id="start_date"
                        type="date"
                        name="start_date"
                        value="{{ old('start_date') }}"
                        required
                        data-leave-start
                    >
                </div>
                <div class="form-field">
                    <label for="end_date">End date <span class="req">*</span></label>
                    <input
                        id="end_date"
                        type="date"
                        name="end_date"
                        value="{{ old('end_date') }}"
                        required
                        data-leave-end
                    >
                </div>
            </div>

            <input type="hidden" name="duration_days" value="0" data-leave-days-input>

            <div class="duration-box" data-leave-summary>
                <div>
                    <div class="duration-label">Estimated working days</div>
                    <div class="duration-value" data-leave-days-display>Select start &amp; end dates</div>
                </div>
                <div class="duration-note" data-leave-balance-note>Weekends are excluded automatically.</div>
            </div>

            <div class="form-field">
                <label for="reason">Reason / handover notes</label>
                <textarea
                    id="reason"
                    name="reason"
                    rows="4"
                    placeholder="Share brief context or who is covering urgent duties while you are away..."
                >{{ old('reason') }}</textarea>
            </div>

            <div class="form-footer">
                <a href="{{ route('leave.index') }}" class="btn-subtle">Cancel</a>
                <button type="submit" class="btn-amber">Submit leave request</button>
            </div>
        </form>
    </div>

    {{-- Sidebar Policy & Balances --}}
    <div class="left-col">
        <div class="card">
            <div class="card-head">
                <h2>Available balances</h2>
            </div>
            <div class="profile-body">
                @foreach ($leaveBalances as $key => $info)
                    <div class="pfield">
                        <span class="k">{{ $info['label'] }}</span>
                        <span class="v">{{ $info['remaining'] }} / {{ $info['allocated'] }} days</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card">
            <div class="card-head">
                <h2>Approval workflow</h2>
            </div>
            <div class="profile-body">
                <ol class="workflow-steps">
                    <li><strong>Submit request:</strong> Your duration and balance are verified automatically.</li>
                    <li><strong>Unit Head review:</strong> Your unit head reviews coverage and adds a decision comment.</li>
                    <li><strong>Final status:</strong> Approved or rejected status reflects immediately on your dashboard.</li>
                </ol>
            </div>
        </div>
    </div>
</div>

@endsection
