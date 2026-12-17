{{-- Units & Departments Management --}}
@extends('layouts.app')

@section('title', 'Units & Departments')

@section('content')

<div class="topbar">
    <div>
        <div class="crumb">Workforce / Organisation Structure</div>
        <h1>Units &amp; departments</h1>
        <p class="topbar-sub">Organise EN.AR Limited into functional units, assign unit heads, and inspect team rosters.</p>
    </div>
    <button type="button" class="btn-amber" data-modal-open="unit-modal">+ New unit</button>
</div>

{{-- ========== SUMMARY ========== --}}
<div class="stat-row">
    <div class="stat-card">
        <div class="stat-ic navy">⊞</div>
        <div>
            <div class="lbl">Total units</div>
            <div class="val">{{ $units->count() }}</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-ic moss">✓</div>
        <div>
            <div class="lbl">With assigned head</div>
            <div class="val">{{ $units->whereNotNull('head_name')->count() }} / {{ $units->count() }}</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-ic amber">Σ</div>
        <div>
            <div class="lbl">Assigned staff</div>
            <div class="val">{{ $units->sum('staff_count') }}</div>
        </div>
    </div>
</div>

{{-- ========== UNITS GRID ========== --}}
<div class="units-grid">
    @foreach ($units as $unit)
        <div class="card unit-card">
            <div class="unit-card-top">
                <div>
                    <span class="unit-code">{{ $unit->code }}</span>
                    <h2 class="unit-name">{{ $unit->name }}</h2>
                </div>
                <span class="status-pill active">Active</span>
            </div>

            <p class="unit-desc">{{ $unit->description }}</p>

            <div class="unit-meta">
                <div class="unit-meta-row">
                    <span class="k">Unit head</span>
                    <span class="v">{{ $unit->head_name ?? 'Unassigned' }}</span>
                </div>
                <div class="unit-meta-row">
                    <span class="k">Staff count</span>
                    <span class="v">{{ $unit->staff_count }} members</span>
                </div>
                <div class="unit-meta-row">
                    <span class="k">On leave</span>
                    <span class="v">{{ $unit->on_leave }} currently</span>
                </div>
            </div>

            <div class="unit-card-foot">
                <a href="{{ route('units.show', ['id' => $unit->id]) }}" class="table-link">View staff →</a>
                <button
                    type="button"
                    class="btn-subtle btn-xs"
                    data-modal-open="unit-modal"
                    data-unit-edit-name="{{ $unit->name }}"
                    data-unit-edit-code="{{ $unit->code }}"
                    data-unit-edit-head="{{ $unit->head_name ?? '' }}"
                    data-unit-edit-desc="{{ $unit->description }}"
                >Edit</button>
            </div>
        </div>
    @endforeach
</div>

{{-- ========== CREATE / EDIT UNIT MODAL ========== --}}
<div class="modal-overlay" id="unit-modal" hidden>
    <div class="modal-dialog" role="dialog" aria-modal="true" aria-labelledby="unit-modal-title">
        <div class="modal-head">
            <h2 id="unit-modal-title">Create unit</h2>
            <button type="button" class="modal-close" data-modal-close aria-label="Close modal">&times;</button>
        </div>
        <form method="POST" action="{{ route('units.store') }}" class="modal-body">
            @csrf
            <div class="form-grid two">
                <div class="form-field">
                    <label for="unit_name">Unit name <span class="req">*</span></label>
                    <input id="unit_name" type="text" name="name" placeholder="e.g. Operations" required>
                </div>
                <div class="form-field">
                    <label for="unit_code">Code <span class="req">*</span></label>
                    <input id="unit_code" type="text" name="code" placeholder="e.g. OPS-01" required>
                </div>
            </div>
            <div class="form-field">
                <label for="unit_head">Assign unit head</label>
                <select id="unit_head" name="head_name">
                    <option value="">Unassigned</option>
                    @foreach ($staffOptions as $person)
                        <option value="{{ $person }}">{{ $person }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-field">
                <label for="unit_desc">Description</label>
                <textarea id="unit_desc" name="description" rows="3" placeholder="Brief summary of this unit's scope..."></textarea>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn-subtle" data-modal-close>Cancel</button>
                <button type="submit" class="btn-amber">Save unit</button>
            </div>
        </form>
    </div>
</div>

@endsection
