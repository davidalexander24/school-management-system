@extends('layouts.app')

@section('title', 'Dashboard | '.config('app.name'))

@section('content')
    <section class="hero-banner panel-card p-4 p-lg-5 mb-4">
        <div class="d-flex flex-column flex-lg-row justify-content-between gap-3 align-items-lg-end">
            <div>
                <span class="eyebrow">Overview</span>
                <h1 class="hero-title mt-2 mb-2">Welcome back, {{ auth()->user()->name }}.</h1>
                <p class="mb-0 text-secondary">Track student progress, manage enrollment records, and maintain data consistency.</p>
            </div>
            <div>
                <a href="{{ route('students.index') }}" class="btn btn-sms-primary">Open Student Registry</a>
            </div>
        </div>
    </section>

    <section class="row g-3 g-lg-4 mb-4">
        <div class="col-6 col-lg-3">
            <article class="metric-card panel-card p-3 p-lg-4">
                <div class="metric-label">Total Students</div>
                <div class="metric-value">{{ number_format($metrics['total']) }}</div>
            </article>
        </div>
        <div class="col-6 col-lg-3">
            <article class="metric-card panel-card p-3 p-lg-4">
                <div class="metric-label">Active</div>
                <div class="metric-value text-success">{{ number_format($metrics['active']) }}</div>
            </article>
        </div>
        <div class="col-6 col-lg-3">
            <article class="metric-card panel-card p-3 p-lg-4">
                <div class="metric-label">Graduated</div>
                <div class="metric-value text-primary">{{ number_format($metrics['graduated']) }}</div>
            </article>
        </div>
        <div class="col-6 col-lg-3">
            <article class="metric-card panel-card p-3 p-lg-4">
                <div class="metric-label">Inactive</div>
                <div class="metric-value text-warning-emphasis">{{ number_format($metrics['inactive']) }}</div>
            </article>
        </div>
    </section>

    <section class="panel-card p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="section-title mb-0">Recently Added Students</h2>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('students.create') }}" class="btn btn-sms-outline btn-sm">Add Student</a>
            @endif
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Student Number</th>
                        <th>Name</th>
                        <th>Status</th>
                        <th>Enrollment Date</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($latestStudents as $student)
                        <tr>
                            <td>{{ $student->student_number }}</td>
                            <td>{{ $student->full_name }}</td>
                            <td>
                                <span class="status-badge status-{{ $student->status }}">{{ ucfirst($student->status) }}</span>
                            </td>
                            <td>{{ $student->enrollment_date->format('d M Y') }}</td>
                            <td class="text-end">
                                <a href="{{ route('students.show', $student) }}" class="btn btn-sm btn-outline-dark">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-secondary">No student records yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
