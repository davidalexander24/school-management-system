@extends('layouts.app')

@section('title', 'Add Student | '.config('app.name'))

@section('content')
    <section class="panel-card p-4 p-lg-5">
        <div class="d-flex justify-content-between align-items-start mb-4">
            <div>
                <span class="eyebrow">Student Registry</span>
                <h1 class="section-title mb-1">Add New Student</h1>
                <p class="text-secondary mb-0">Fill in all required fields to create a new record.</p>
            </div>
            <a href="{{ route('students.index') }}" class="btn btn-sms-outline btn-sm">Back</a>
        </div>

        <form action="{{ route('students.store') }}" method="POST" class="d-grid gap-4">
            @csrf

            @include('students.partials.form', ['student' => $student])

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-sms-primary">Create Student</button>
            </div>
        </form>
    </section>
@endsection
