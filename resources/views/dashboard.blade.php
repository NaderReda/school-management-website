@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <a href="{{ route('students.index') }}" class="text-decoration-none">
            <div class="card stat-card h-100 border-0 shadow-sm" style="border-left: 4px solid #4f46e5;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-0">Students</p>
                            <h3 class="mb-0 fw-bold">{{ \App\Models\Student::count() }}</h3>
                        </div>
                        <div class="rounded-circle bg-primary bg-opacity-10 p-3">
                            <i class="bi bi-people text-primary fs-2"></i>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-3">
        <a href="{{ route('teachers.index') }}" class="text-decoration-none">
            <div class="card stat-card h-100 border-0 shadow-sm" style="border-left: 4px solid #10b981;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-0">Teachers</p>
                            <h3 class="mb-0 fw-bold">{{ \App\Models\Teacher::count() }}</h3>
                        </div>
                        <div class="rounded-circle bg-success bg-opacity-10 p-3">
                            <i class="bi bi-person-badge text-success fs-2"></i>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-3">
        <a href="{{ route('parents.index') }}" class="text-decoration-none">
            <div class="card stat-card h-100 border-0 shadow-sm" style="border-left: 4px solid #ef4444;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-0">Parents</p>
                            <h3 class="mb-0 fw-bold">{{ \App\Models\ParentModel::count() }}</h3>
                        </div>
                        <div class="rounded-circle bg-danger bg-opacity-10 p-3">
                            <i class="bi bi-person-heart text-danger fs-2"></i>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-3">
        <a href="{{ route('courses.index') }}" class="text-decoration-none">
            <div class="card stat-card h-100 border-0 shadow-sm" style="border-left: 4px solid #06b6d4;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-0">Courses</p>
                            <h3 class="mb-0 fw-bold">{{ \App\Models\Course::count() }}</h3>
                        </div>
                        <div class="rounded-circle bg-info bg-opacity-10 p-3">
                            <i class="bi bi-book text-info fs-2"></i>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0">
                <h5 class="mb-0"><i class="bi bi-door-open text-warning"></i> Recent Classes</h5>
            </div>
            <div class="card-body">
                @forelse(\App\Models\ClassGrade::latest()->take(5)->get() as $class)
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                    <span class="fw-bold">{{ $class->name }}</span>
                    <span class="badge bg-primary">{{ $class->level }}</span>
                </div>
                @empty
                <p class="text-muted">No classes found</p>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0">
                <h5 class="mb-0"><i class="bi bi-star text-warning"></i> Recent Grades</h5>
            </div>
            <div class="card-body">
                @forelse(\App\Models\Grade::latest()->take(5)->get() as $grade)
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                    <span>{{ $grade->student->first_name }} {{ $grade->student->last_name }}</span>
                    <span class="badge bg-{{ $grade->score >= 60 ? 'success' : 'danger' }}">{{ $grade->letter_grade }}</span>
                </div>
                @empty
                <p class="text-muted">No grades found</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
