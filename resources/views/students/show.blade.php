@extends('layouts.app')

@section('title', 'Student Detail | '.config('app.name'))

@section('content')
    <section class="panel-card p-4 p-lg-5">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <span class="eyebrow">Student Profile</span>
                <h1 class="section-title mb-1">{{ $student->full_name }}</h1>
                <p class="text-secondary mb-0">Student Number: {{ $student->student_number }}</p>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('students.index') }}" class="btn btn-sms-outline">Back to List</a>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('students.edit', $student) }}" class="btn btn-sms-primary">Edit Student</a>
                @endif
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <div class="detail-item">
                    <div class="label">Email</div>
                    <div class="value">{{ $student->email ?? '-' }}</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="detail-item">
                    <div class="label">Phone</div>
                    <div class="value">{{ $student->phone ?? '-' }}</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="detail-item">
                    <div class="label">Date of Birth</div>
                    <div class="value">{{ $student->date_of_birth->format('d M Y') }}</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="detail-item">
                    <div class="label">Enrollment Date</div>
                    <div class="value">{{ $student->enrollment_date->format('d M Y') }}</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="detail-item">
                    <div class="label">Gender</div>
                    <div class="value">{{ ucfirst($student->gender) }}</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="detail-item">
                    <div class="label">Status</div>
                    <div class="value">
                        <span class="status-badge status-{{ $student->status }}">{{ ucfirst($student->status) }}</span>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="detail-item">
                    <div class="label">Address</div>
                    <div class="value">{{ $student->address ?? '-' }}</div>
                </div>
            </div>
        </div>
    </section>
@endsection
