@extends('layouts.app')

@section('title', 'Students | '.config('app.name'))

@section('content')
    <section class="panel-card p-4 p-lg-5">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
            <div>
                <span class="eyebrow">Student Registry</span>
                <h1 class="section-title mb-1">Manage Student Records</h1>
                <p class="text-secondary mb-0">Structured data operations with role-protected actions.</p>
            </div>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('students.create') }}" class="btn btn-sms-primary">Add Student</a>
            @endif
        </div>

        <form method="GET" action="{{ route('students.index') }}" class="row g-2 mb-4">
            <div class="col-md-9">
                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    class="form-control"
                    placeholder="Search by number, name, or email"
                >
            </div>
            <div class="col-md-3 d-grid">
                <button type="submit" class="btn btn-sms-outline">Search</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Number</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Enrolled</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($students as $student)
                        <tr>
                            <td>{{ $student->student_number }}</td>
                            <td>{{ $student->full_name }}</td>
                            <td>{{ $student->email ?? '-' }}</td>
                            <td>
                                <span class="status-badge status-{{ $student->status }}">{{ ucfirst($student->status) }}</span>
                            </td>
                            <td>{{ $student->enrollment_date->format('d M Y') }}</td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm" role="group" aria-label="Student actions">
                                    <a href="{{ route('students.show', $student) }}" class="btn btn-outline-dark">View</a>
                                    @if (auth()->user()->isAdmin())
                                        <a href="{{ route('students.edit', $student) }}" class="btn btn-outline-primary">Edit</a>
                                        <form action="{{ route('students.destroy', $student) }}" method="POST" onsubmit="return confirm('Delete this student?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger">Delete</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-secondary py-4">No students found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $students->links() }}
        </div>
    </section>
@endsection
