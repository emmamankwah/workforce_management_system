{{-- Edit Staff Record --}}
@extends('layouts.app')

@section('title', 'Edit ' . $staff->full_name)

@section('content')

<div class="topbar">
    <div>
        <div class="crumb"><a href="{{ route('staff.index') }}">Staff Directory</a> / <a href="{{ route('staff.show', ['id' => $staff->id]) }}">{{ $staff->staff_id }}</a> / Edit</div>
        <h1>Edit {{ $staff->full_name }}</h1>
        <p class="topbar-sub">Update unit assignment, job title, employment classification, or status.</p>
    </div>
    <a href="{{ route('staff.show', ['id' => $staff->id]) }}" class="btn-subtle">← Back to profile</a>
</div>

<form method="POST" action="{{ route('staff.update', ['id' => $staff->id]) }}">
    @csrf
    @include('staff._form', ['staff' => $staff])
</form>

@endsection
