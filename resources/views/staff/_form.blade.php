{{-- Shared Staff Create / Edit Form --}}
@php
    $isEdit = isset($staff) && $staff !== null;
@endphp

<div class="form-sections">
    {{-- Personal & Account Details --}}
    <div class="card">
        <div class="card-head">
            <h2>Personal &amp; contact details</h2>
            <span class="head-note">Basic identity and EN.AR work email</span>
        </div>
        <div class="form-body">
            <div class="form-grid two">
                <div class="form-field">
                    <label for="first_name">First name <span class="req">*</span></label>
                    <input
                        id="first_name"
                        type="text"
                        name="first_name"
                        value="{{ old('first_name', $staff->first_name ?? '') }}"
                        placeholder="e.g. Ama"
                        required
                    >
                </div>

                <div class="form-field">
                    <label for="last_name">Last name <span class="req">*</span></label>
                    <input
                        id="last_name"
                        type="text"
                        name="last_name"
                        value="{{ old('last_name', $staff->last_name ?? '') }}"
                        placeholder="e.g. Mensah"
                        required
                    >
                </div>

                <div class="form-field">
                    <label for="email">Work email <span class="req">*</span></label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email', $staff->email ?? '') }}"
                        placeholder="name@enar.local"
                        required
                    >
                </div>

                <div class="form-field">
                    <label for="phone">Phone number</label>
                    <input
                        id="phone"
                        type="tel"
                        name="phone"
                        value="{{ old('phone', $staff->phone ?? '') }}"
                        placeholder="+233 24 000 0000"
                    >
                </div>
            </div>
        </div>
    </div>

    {{-- Role & Classification --}}
    <div class="card">
        <div class="card-head">
            <h2>Unit, position &amp; classification</h2>
            <span class="head-note">Tracked separately for reporting and access control</span>
        </div>
        <div class="form-body">
            <div class="form-grid two">
                <div class="form-field">
                    <label for="staff_id">Staff ID <span class="req">*</span></label>
                    <input
                        id="staff_id"
                        type="text"
                        name="staff_id"
                        value="{{ old('staff_id', $staff->staff_id ?? 'EN-0058') }}"
                        placeholder="EN-0058"
                        required
                    >
                </div>

                <div class="form-field">
                    <label for="date_joined">Date joined <span class="req">*</span></label>
                    <input
                        id="date_joined"
                        type="date"
                        name="date_joined"
                        value="{{ old('date_joined', $staff->date_joined_iso ?? date('Y-m-d')) }}"
                        required
                    >
                </div>

                <div class="form-field">
                    <label for="unit">Unit / Department <span class="req">*</span></label>
                    <select id="unit" name="unit" required>
                        <option value="">Select unit...</option>
                        @foreach ($units as $unitName)
                            <option value="{{ $unitName }}" @selected(old('unit', $staff->unit ?? '') === $unitName)>{{ $unitName }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-field">
                    <label for="position">Job position <span class="req">*</span></label>
                    <select id="position" name="position" required>
                        <option value="">Select position...</option>
                        @foreach ($positions as $pos)
                            <option value="{{ $pos }}" @selected(old('position', $staff->position ?? '') === $pos)>{{ $pos }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-field">
                    <label for="staff_category">Staff category <span class="req">*</span></label>
                    <select id="staff_category" name="staff_category" required>
                        @foreach (['Executive', 'Senior Staff', 'Junior Staff', 'Technical / Support', 'Intern'] as $cat)
                            <option value="{{ $cat }}" @selected(old('staff_category', $staff->staff_category ?? 'Junior Staff') === $cat)>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-field">
                    <label for="employment_type">Employment type <span class="req">*</span></label>
                    <select id="employment_type" name="employment_type" required>
                        @foreach (['Permanent', 'Contract', 'Probation', 'Part-Time', 'Internship'] as $type)
                            <option value="{{ $type }}" @selected(old('employment_type', $staff->employment_type ?? 'Permanent') === $type)>{{ $type }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-field">
                    <label for="employment_status">Employment status <span class="req">*</span></label>
                    <select id="employment_status" name="employment_status" required>
                        @foreach (['Active', 'On Leave', 'Inactive', 'Archived'] as $status)
                            <option value="{{ $status }}" @selected(old('employment_status', $staff->employment_status ?? 'Active') === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-field">
                    <label for="work_mode">Work mode</label>
                    <select id="work_mode" name="work_mode">
                        @foreach (['On-site', 'Hybrid', 'Remote', 'Field'] as $mode)
                            <option value="{{ $mode }}" @selected(old('work_mode', $staff->work_mode ?? 'On-site') === $mode)>{{ $mode }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="form-footer">
        <a href="{{ $isEdit ? route('staff.show', ['id' => $staff->id]) : route('staff.index') }}" class="btn-subtle">Cancel</a>
        <button type="submit" class="btn-amber">{{ $isEdit ? 'Save changes' : 'Create staff record' }}</button>
    </div>
</div>
