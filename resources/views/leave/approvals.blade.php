{{-- Leave Approval Queue (Unit Head / HR / Admin) --}}
@extends('layouts.app')

@section('title', 'Leave Approvals')

@section('content')

<div class="topbar">
    <div>
        <div class="crumb">Workforce / Leave Management</div>
        <h1>Leave approvals</h1>
        <p class="topbar-sub">Review incoming staff leave requests and record approval or rejection comments.</p>
    </div>
</div>

<div class="stat-row">
    <div class="stat-card">
        <div class="stat-ic amber">◔</div>
        <div>
            <div class="lbl">Pending review</div>
            <div class="val">{{ $requests->where('status', 'Pending')->count() }}</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-ic moss">✓</div>
        <div>
            <div class="lbl">Approved</div>
            <div class="val">{{ $requests->where('status', 'Approved')->count() }}</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-ic slate">✕</div>
        <div>
            <div class="lbl">Rejected</div>
            <div class="val">{{ $requests->where('status', 'Rejected')->count() }}</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-head card-head-wrap">
        <h2>Approval queue</h2>
        <div class="tab-bar" data-tab-filter="approval-queue" role="tablist">
            <button type="button" class="tab-btn is-active" data-tab-value="pending">Pending ({{ $requests->where('status', 'Pending')->count() }})</button>
            <button type="button" class="tab-btn" data-tab-value="approved">Approved ({{ $requests->where('status', 'Approved')->count() }})</button>
            <button type="button" class="tab-btn" data-tab-value="rejected">Rejected ({{ $requests->where('status', 'Rejected')->count() }})</button>
            <button type="button" class="tab-btn" data-tab-value="all">All ({{ $requests->count() }})</button>
        </div>
    </div>

    <div class="approval-list" id="approval-queue">
        @foreach ($requests as $req)
            <div
                class="approval-row stacked {{ strtolower($req->status) !== 'pending' ? 'is-hidden' : '' }}"
                data-tab-item="{{ strtolower($req->status) }}"
            >
                <div class="approval-main">
                    <div class="rt-avatar">{{ $req->initials }}</div>
                    <div class="approval-info">
                        <div class="approval-top">
                            <div>
                                <span class="rt-name">{{ $req->staff_name }}</span>
                                <span class="rt-mode">{{ $req->unit }}</span>
                            </div>
                            <span class="status-pill {{ strtolower($req->status) }}">{{ $req->status }}</span>
                        </div>
                        <div class="approval-meta">
                            <strong>{{ $req->type }}</strong> · {{ $req->start_date }} – {{ $req->end_date }}
                            ({{ $req->duration }} {{ Str::plural('day', $req->duration) }})
                            · Staff ID {{ $req->staff_id }}
                        </div>
                        @if ($req->reason)
                            <p class="approval-note"><strong>Request note:</strong> {{ $req->reason }}</p>
                        @endif
                        @if ($req->reviewer_comment)
                            <p class="approval-note is-reviewer"><strong>Decision comment:</strong> {{ $req->reviewer_comment }}</p>
                        @endif
                    </div>
                </div>

                @if ($req->status === 'Pending')
                    <form method="POST" action="{{ route('leave.decide', ['id' => $req->id]) }}" class="inline-review-form">
                        @csrf
                        <input
                            type="text"
                            name="comment"
                            class="inline-comment"
                            placeholder="Write approval or rejection comment..."
                            aria-label="Decision comment for {{ $req->staff_name }}"
                        >
                        <div class="approval-actions">
                            <button type="submit" name="decision" value="Approved" class="btn-sm btn-approve">Approve</button>
                            <button type="submit" name="decision" value="Rejected" class="btn-sm btn-reject">Reject</button>
                        </div>
                    </form>
                @endif
            </div>
        @endforeach
    </div>
</div>

@endsection
