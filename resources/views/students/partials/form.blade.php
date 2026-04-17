@php
    $student = $student ?? null;
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label" for="student_number">Student Number</label>
        <input
            type="text"
            id="student_number"
            name="student_number"
            value="{{ old('student_number', $student?->student_number) }}"
            class="form-control @error('student_number') is-invalid @enderror"
            required
        >
        @error('student_number')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label" for="status">Status</label>
        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
            @foreach (['active' => 'Active', 'inactive' => 'Inactive', 'graduated' => 'Graduated'] as $value => $label)
                <option value="{{ $value }}" {{ old('status', $student?->status ?? 'active') === $value ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label" for="first_name">First Name</label>
        <input
            type="text"
            id="first_name"
            name="first_name"
            value="{{ old('first_name', $student?->first_name) }}"
            class="form-control @error('first_name') is-invalid @enderror"
            required
        >
        @error('first_name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label" for="last_name">Last Name</label>
        <input
            type="text"
            id="last_name"
            name="last_name"
            value="{{ old('last_name', $student?->last_name) }}"
            class="form-control @error('last_name') is-invalid @enderror"
            required
        >
        @error('last_name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label" for="email">Email</label>
        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email', $student?->email) }}"
            class="form-control @error('email') is-invalid @enderror"
        >
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label" for="phone">Phone</label>
        <input
            type="text"
            id="phone"
            name="phone"
            value="{{ old('phone', $student?->phone) }}"
            class="form-control @error('phone') is-invalid @enderror"
        >
        @error('phone')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label" for="date_of_birth">Date of Birth</label>
        <input
            type="date"
            id="date_of_birth"
            name="date_of_birth"
            value="{{ old('date_of_birth', $student?->date_of_birth?->format('Y-m-d')) }}"
            class="form-control @error('date_of_birth') is-invalid @enderror"
            required
        >
        @error('date_of_birth')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label" for="enrollment_date">Enrollment Date</label>
        <input
            type="date"
            id="enrollment_date"
            name="enrollment_date"
            value="{{ old('enrollment_date', $student?->enrollment_date?->format('Y-m-d') ?? now()->format('Y-m-d')) }}"
            class="form-control @error('enrollment_date') is-invalid @enderror"
            required
        >
        @error('enrollment_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label" for="gender">Gender</label>
        <select id="gender" name="gender" class="form-select @error('gender') is-invalid @enderror" required>
            @foreach (['male' => 'Male', 'female' => 'Female', 'other' => 'Other'] as $value => $label)
                <option value="{{ $value }}" {{ old('gender', $student?->gender ?? 'male') === $value ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        @error('gender')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label class="form-label" for="address">Address</label>
        <textarea
            id="address"
            name="address"
            rows="3"
            class="form-control @error('address') is-invalid @enderror"
        >{{ old('address', $student?->address) }}</textarea>
        @error('address')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
