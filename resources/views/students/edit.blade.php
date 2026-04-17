@extends('layouts.app')

@section('title', 'Edit Student | '.config('app.name'))

@section('content')
    <section class="panel-card p-4 p-lg-5">
        <div class="d-flex justify-content-between align-items-start mb-4">
            <div>
                <span class="eyebrow">Student Registry</span>
                <h1 class="section-title mb-1">Edit Student</h1>
                <p class="text-secondary mb-0">Update the selected record while preserving data integrity.</p>
            </div>
            <a href="{{ route('students.index') }}" class="btn btn-sms-outline btn-sm">Back</a>
        </div>

        <form action="{{ route('students.update', $student) }}" method="POST" class="d-grid gap-4">
            @csrf
            @method('PUT')

            @include('students.partials.form', ['student' => $student])

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-sms-primary">Save Changes</button>
            </div>
        </form>
    </section>
@endsection
