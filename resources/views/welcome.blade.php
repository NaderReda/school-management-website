@extends('layouts.app')

@section('title', 'Welcome')

@section('content')
<div class="text-center py-5">
    <div class="mb-4">
        <i class="bi bi-school" style="font-size: 80px; color: #4f46e5;"></i>
    </div>
    <h1 class="display-4 fw-bold text-dark mb-3">School Management System</h1>
    <p class="lead text-muted mb-4">Manage your school efficiently with our comprehensive system</p>
    
    @auth
    <div class="row justify-content-center g-3">
        <div class="col-md-2">
            <a href="{{ route('students.index') }}" class="text-decoration-none">
                <div class="card stat-card p-4 bg-primary text-white">
                    <i class="bi bi-people fs-1 mb-2"></i>
                    <h5>Students</h5>
                </div>
            </a>
        </div>
        <div class="col-md-2">
            <a href="{{ route('teachers.index') }}" class="text-decoration-none">
                <div class="card stat-card p-4 bg-success text-white">
                    <i class="bi bi-person-badge fs-1 mb-2"></i>
                    <h5>Teachers</h5>
                </div>
            </a>
        </div>
        <div class="col-md-2">
            <a href="{{ route('parents.index') }}" class="text-decoration-none">
                <div class="card stat-card p-4 bg-danger text-white">
                    <i class="bi bi-person-heart fs-1 mb-2"></i>
                    <h5>Parents</h5>
                </div>
            </a>
        </div>
        <div class="col-md-2">
            <a href="{{ route('class-grades.index') }}" class="text-decoration-none">
                <div class="card stat-card p-4 bg-warning text-dark">
                    <i class="bi bi-door-open fs-1 mb-2"></i>
                    <h5>Classes</h5>
                </div>
            </a>
        </div>
        <div class="col-md-2">
            <a href="{{ route('courses.index') }}" class="text-decoration-none">
                <div class="card stat-card p-4 bg-info text-white">
                    <i class="bi bi-book fs-1 mb-2"></i>
                    <h5>Courses</h5>
                </div>
            </a>
        </div>
    </div>
    <a href="{{ route('dashboard') }}" class="btn btn-lg btn-primary mt-4 px-5"><i class="bi bi-arrow-right"></i> Go to Dashboard</a>
    @else
    <div class="mt-4">
        <a href="{{ route('login') }}" class="btn btn-primary btn-lg px-5 me-2"><i class="bi bi-box-arrow-in-right"></i> Login</a>
        <a href="{{ route('register') }}" class="btn btn-outline-primary btn-lg px-5"><i class="bi bi-person-plus"></i> Register</a>
    </div>
    @endauth
</div>
@endsection
