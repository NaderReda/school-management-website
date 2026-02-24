@extends('layouts.app')

@section('title', 'Grade Details')

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="bi bi-award"></i> Grade Information</h5>
            </div>
            <div class="card-body text-center">
                <div class="avatar-circle mx-auto mb-3" style="background-color: #28a745;">
                    <i class="bi bi-award-fill fs-1 text-white"></i>
                </div>
                <h4>{{ $grade->letter_grade }}</h4>
                <span class="badge bg-primary">{{ $grade->score }} points</span>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="bi bi-info-circle"></i> Details</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <p><strong><i class="bi bi-person"></i> Student:</strong> {{ $grade->student->first_name }} {{ $grade->student->last_name }}</p>
                        <p><strong><i class="bi bi-book"></i> Course:</strong> {{ $grade->course->name }}</p>
                        <p><strong><i class="bi bi-star"></i> Score:</strong> {{ $grade->score }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <p><strong><i class="bi bi-award"></i> Letter Grade:</strong> {{ $grade->letter_grade }}</p>
                        <p><strong><i class="bi bi-calendar-range"></i> Semester:</strong> {{ $grade->semester }}</p>
                        <p><strong><i class="bi bi-calendar"></i> Academic Year:</strong> {{ $grade->academic_year }}</p>
                    </div>
                </div>
                @if($grade->comments)
                <div class="mt-3">
                    <p><strong><i class="bi bi-text-paragraph"></i> Comments:</strong></p>
                    <p class="text-muted">{{ $grade->comments }}</p>
                </div>
                @endif
            </div>
        </div>
        
        <div class="d-flex justify-content-between">
            <a href="{{ route('grades.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back to List</a>
            @auth
                @if(Auth::user()->role === 'admin')
                <div>
                    <a href="{{ route('grades.edit', $grade) }}" class="btn btn-warning"><i class="bi bi-pencil"></i> Edit</a>
                    <form action="{{ route('grades.destroy', $grade) }}" method="POST" class="d-inline">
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
