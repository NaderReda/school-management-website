@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="bi bi-book"></i> Course Information</h5>
            </div>
            <div class="card-body text-center">
                <div class="avatar-circle mx-auto mb-3" style="background-color: #17a2b8;">
                    <i class="bi bi-book-fill fs-1 text-white"></i>
                </div>
                <h4>{{ $course->name }}</h4>
                <span class="badge bg-secondary">{{ $course->code }}</span>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="bi bi-info-circle"></i> Details</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <p><strong><i class="bi bi-hash"></i> Course Code:</strong> {{ $course->code }}</p>
                        <p><strong><i class="bi bi-star"></i> Credits:</strong> {{ $course->credits }}</p>
                        <p><strong><i class="bi bi-people"></i> Class:</strong> {{ $course->classGrade?->name ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <p><strong><i class="bi bi-person-badge"></i> Teacher:</strong> {{ $course->teacher ? $course->teacher->first_name . ' ' . $course->teacher->last_name : 'Not assigned' }}</p>
                    </div>
                </div>
                @if($course->description)
                <div class="mt-3">
                    <p><strong><i class="bi bi-text-paragraph"></i> Description:</strong></p>
                    <p class="text-muted">{{ $course->description }}</p>
                </div>
                @endif
            </div>
        </div>
        
        <div class="d-flex justify-content-between">
            <a href="{{ route('courses.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back to List</a>
            @auth
                @if(Auth::user()->role === 'admin')
                <div>
                    <a href="{{ route('courses.edit', $course) }}" class="btn btn-warning"><i class="bi bi-pencil"></i> Edit</a>
                    <form action="{{ route('courses.destroy', $course) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')"><i class="bi bi-trash"></i> Delete</button>
                    </form>
                </div>
                @endif
            @endauth
        </div>
    </div>
</div>

<style>
.avatar-circle {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}
</style>
@endsection
