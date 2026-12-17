{{-- Staff Profile Self-Service Edit --}}
@extends('layouts.app')

@section('title', 'My Profile')
@section('role', 'staff')

@section('content')

<div class="topbar">
    <div>
        <div class="crumb"><a href="{{ route('dashboard.staff') }}">Dashboard</a> / Profile</div>
        <h1>My profile</h1>
        <p class="topbar-sub">Keep your contact details current. Employment classification is managed by HR.</p>
    </div>
    <a href="{{ route('dashboard.staff') }}" class="btn-subtle">← Back to dashboard</a>
</div>

<div class="content-grid">
    {{-- Editable Contact Details --}}
    <div class="card">
        <div class="card-head">
            <h2>Contact &amp; personal details</h2>
        </div>
        <form method="POST" action="{{ route('profile.update') }}" class="form-body">
            @csrf
            <div class="form-grid two">
                <div class="form-field">
                    <label for="first_name">First name</label>
                    <input id="first_name" type="text" name="first_name" value="{{ old('first_name', $user->first_name) }}" required>
                </div>
                <div class="form-field">
                    <label for="last_name">Last name</label>
                    <input id="last_name" type="text" name="last_name" value="{{ old('last_name', $user->last_name) }}" required>
                </div>
                <div class="form-field">
                    <label for="phone">Phone number</label>
                    <input id="phone" type="tel" name="phone" value="{{ old('phone', $user->phone) }}">
                </div>
                <div class="form-field">
                    <label for="emergency_contact">Emergency contact</label>
                    <input id="emergency_contact" type="text" name="emergency_contact" value="{{ old('emergency_contact', $user->emergency_contact) }}">
                </div>
            </div>

            <div class="form-field">
                <label for="address">Residential address</label>
                <input id="address" type="text" name="address" value="{{ old('address', $user->address) }}">
            </div>

            <div class="form-footer">
                <a href="{{ route('dashboard.staff') }}" class="btn-subtle">Cancel</a>
                <button type="submit" class="btn-amber">Save profile</button>
            </div>
        </form>
    </div>

    {{-- Read-only HR-managed record --}}
    <div class="card">
        <div class="card-head">
            <h2>HR employment record</h2>
            <span class="head-note">Read-only</span>
        </div>
        <div class="profile-body">
            <div class="pfield"><span class="k">Staff ID</span><span class="v">{{ $user->staff_id }}</span></div>
            <div class="pfield"><span class="k">Work email</span><span class="v">{{ $user->email }}</span></div>
            <div class="pfield"><span class="k">Unit</span><span class="v">{{ $user->unit_name }}</span></div>
            <div class="pfield"><span class="k">Position</span><span class="v">{{ $user->position_title }}</span></div>
            <div class="pfield"><span class="k">Staff category</span><span class="v">{{ $user->staff_category }}</span></div>
            <div class="pfield"><span class="k">Employment type</span><span class="v">{{ $user->employment_type }}</span></div>
            <div class="pfield">
                <span class="k">Status</span>
                <span class="v"><span class="status-pill active">{{ $user->employment_status }}</span></span>
            </div>
            <div class="pfield"><span class="k">Date joined</span><span class="v">{{ $user->date_joined }}</span></div>
        </div>
    </div>
</div>

@endsection
