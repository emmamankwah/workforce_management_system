{{-- Job Positions Management --}}
@extends('layouts.app')

@section('title', 'Job Positions')

@section('content')

<div class="topbar">
    <div>
        <div class="crumb">Workforce / Job Titles</div>
        <h1>Job positions</h1>
        <p class="topbar-sub">Standardised job titles assignable to staff records across EN.AR Limited.</p>
    </div>
    <button type="button" class="btn-amber" data-modal-open="position-modal">+ Add position</button>
</div>

<div class="content-grid">
    {{-- Positions table --}}
    <div class="card" style="grid-column: 1 / -1;">
        <div class="card-head">
            <h2>Defined positions <span class="count-pill">{{ $positions->count() }}</span></h2>
            <span class="head-note">Grouped by primary unit &amp; staff category</span>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Position title</th>
                        <th>Default unit</th>
                        <th>Staff category</th>
                        <th>Assigned staff</th>
                        <th class="col-actions">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($positions as $pos)
                        <tr>
                            <td>
                                <div class="cell-primary">{{ $pos->title }}</div>
                                <div class="cell-sub">{{ $pos->code }}</div>
                            </td>
                            <td>{{ $pos->unit }}</td>
                            <td><span class="rt-mode">{{ $pos->category }}</span></td>
                            <td class="cell-mono">{{ $pos->assigned_count }}</td>
                            <td class="col-actions">
                                <button
                                    type="button"
                                    class="table-link-btn"
                                    data-modal-open="position-modal"
                                    data-pos-edit-title="{{ $pos->title }}"
                                    data-pos-edit-code="{{ $pos->code }}"
                                    data-pos-edit-unit="{{ $pos->unit }}"
                                    data-pos-edit-category="{{ $pos->category }}"
                                >Edit</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- ========== CREATE / EDIT POSITION MODAL ========== --}}
<div class="modal-overlay" id="position-modal" hidden>
    <div class="modal-dialog" role="dialog" aria-modal="true" aria-labelledby="position-modal-title">
        <div class="modal-head">
            <h2 id="position-modal-title">Add job position</h2>
            <button type="button" class="modal-close" data-modal-close aria-label="Close modal">&times;</button>
        </div>
        <form method="POST" action="{{ route('positions.store') }}" class="modal-body">
            @csrf
            <div class="form-grid two">
                <div class="form-field">
                    <label for="pos_title">Job title <span class="req">*</span></label>
                    <input id="pos_title" type="text" name="title" placeholder="e.g. Operations Officer" required>
                </div>
                <div class="form-field">
                    <label for="pos_code">Position code <span class="req">*</span></label>
                    <input id="pos_code" type="text" name="code" placeholder="e.g. POS-014" required>
                </div>
            </div>
            <div class="form-grid two">
                <div class="form-field">
                    <label for="pos_unit">Default unit</label>
                    <select id="pos_unit" name="unit">
                        @foreach ($units as $unitName)
                            <option value="{{ $unitName }}">{{ $unitName }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-field">
                    <label for="pos_category">Staff category</label>
                    <select id="pos_category" name="category">
                        @foreach (['Executive', 'Senior Staff', 'Junior Staff', 'Technical / Support', 'Intern'] as $cat)
                            <option value="{{ $cat }}">{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn-subtle" data-modal-close>Cancel</button>
                <button type="submit" class="btn-amber">Save position</button>
            </div>
        </form>
    </div>
</div>

@endsection
