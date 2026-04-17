@extends('layouts.app')

@section('title', 'Login | '.config('app.name'))

@section('content')
    <div class="row g-4 justify-content-center align-items-stretch">
        <div class="col-lg-6">
            <section class="panel-card h-100 p-4 p-lg-5">
                <span class="eyebrow">School Management System</span>
                <h1 class="hero-title mt-3 mb-3">Lead Your School Data with Clarity.</h1>
                <p class="text-secondary mb-4">
                    This dashboard centralizes student records with secure role-based access, clean CRUD workflows, and API-ready data operations.
                </p>
                <div class="feature-list">
                    <div class="feature-item">
                        <span class="dot"></span>
                        <span>Bootstrap + Blade responsive interface</span>
                    </div>
                    <div class="feature-item">
                        <span class="dot"></span>
                        <span>Role-based authentication with guarded actions</span>
                    </div>
                    <div class="feature-item">
                        <span class="dot"></span>
                        <span>Validated student data and RESTful APIs</span>
                    </div>
                </div>
            </section>
        </div>

        <div class="col-lg-5">
            <section class="panel-card p-4 p-lg-5 h-100 d-flex flex-column justify-content-center">
                <h2 class="section-title mb-1">Sign In</h2>
                <p class="text-secondary mb-4">Use your staff account to continue.</p>

                <form action="{{ route('login.store') }}" method="POST" class="d-grid gap-3">
                    @csrf
                    <div>
                        <label for="email" class="form-label">Email</label>
                        <input
                            type="email"
                            name="email"
                            id="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email') }}"
                            required
                            autofocus
                        >
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="form-label">Password</label>
                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control @error('password') is-invalid @enderror"
                            required
                        >
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="1" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label" for="remember">Remember this device</label>
                    </div>

                    <button type="submit" class="btn btn-sms-primary mt-2">Login</button>
                </form>

                <div class="small text-secondary mt-4">
                    Seeded default users are documented in README.
                </div>
            </section>
        </div>
    </div>
@endsection
