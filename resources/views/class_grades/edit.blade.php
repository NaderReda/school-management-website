@extends('layouts.app')

@section('title', 'Edit Class')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card shadow">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0"><i class="bi bi-pen"></i> Edit Class</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('class-grades.update', $classGrade) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Class Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ $classGrade->name }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Level <span class="text-danger">*</span></label>
                            <input type="number" name="level" class="form-control" value="{{ $classGrade->level }}" required>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Section</label>
                            <input type="text" name="section" class="form-control" value="{{ $classGrade->section }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Academic Year <span class="text-danger">*</span></label>
                            <input type="number" name="academic_year" class="form-control" value="{{ $classGrade->academic_year }}" required>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Max Students</label>
                            <input type="number" name="max_students" class="form-control" value="{{ $classGrade->max_students }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Class Teacher</label>
                            <select name="teacher_id" class="form-select">
                                <option value="">Select Teacher</option>
                                @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}" {{ $classGrade->teacher_id == $teacher->id ? 'selected' : '' }}>
                                    {{ $teacher->first_name }} {{ $teacher->last_name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('class-grades.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Cancel</a>
                        <button type="submit" class="btn btn-warning"><i class="bi bi-check-lg"></i> Update Class</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
