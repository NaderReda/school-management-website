@extends('layouts.app')

@section('title', 'Class Details')

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0"><i class="bi bi-collection"></i> Class Information</h5>
            </div>
            <div class="card-body text-center">
                <div class="avatar-circle mx-auto mb-3" style="background-color: #ffc107;">
                    <i class="bi bi-collection-fill fs-1 text-dark"></i>
                </div>
                <h4>{{ $classGrade->name }}</h4>
                <span class="badge bg-info">Level {{ $classGrade->level }}</span>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0"><i class="bi bi-info-circle"></i> Details</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <p><strong><i class="bi bi-collection"></i> Name:</strong> {{ $classGrade->name }}</p>
                        <p><strong><i class="bi bi-sort-numeric-up"></i> Level:</strong> {{ $classGrade->level }}</p>
                        <p><strong><i class="bi bi-layout-text-window-reverse"></i> Section:</strong> {{ $classGrade->section ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <p><strong><i class="bi bi-calendar-range"></i> Academic Year:</strong> {{ $classGrade->academic_year }}</p>
                        <p><strong><i class="bi bi-people"></i> Max Students:</strong> {{ $classGrade->max_students }}</p>
                        <p><strong><i class="bi bi-person-badge"></i> Class Teacher:</strong> {{ $classGrade->teacher ? $classGrade->teacher->first_name . ' ' . $classGrade->teacher->last_name : 'Not assigned' }}</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="d-flex justify-content-between">
            <a href="{{ route('class-grades.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back to List</a>
            @auth
                @if(Auth::user()->role === 'admin')
                <div>
                    <a href="{{ route('class-grades.edit', $classGrade) }}" class="btn btn-warning"><i class="bi bi-pencil"></i> Edit</a>
                    <form action="{{ route('class-grades.destroy', $classGrade) }}" method="POST" class="d-inline">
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
