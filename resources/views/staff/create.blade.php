{{-- Add Staff Record --}}
@extends('layouts.app')

@section('title', 'Add Staff')

@section('content')

<div class="topbar">
    <div>
        <div class="crumb"><a href="{{ route('staff.index') }}">Staff Directory</a> / Add Staff</div>
        <h1>Register new staff member</h1>
        <p class="topbar-sub">Create a centralized record with unit, position, and employment classification.</p>
    </div>
    <a href="{{ route('staff.index') }}" class="btn-subtle">← Back to directory</a>
</div>

<form method="POST" action="{{ route('staff.store') }}">
    @csrf
    @include('staff._form', ['staff' => null])
</form>

@endsection
