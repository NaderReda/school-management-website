@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card shadow">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="bi bi-book-pen"></i> Edit Course</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('courses.update', $course) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Course Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ $course->name }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Course Code <span class="text-danger">*</span></label>
                            <input type="text" name="code" class="form-control" value="{{ $course->code }}" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3">{{ $course->description }}</textarea>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Credits <span class="text-danger">*</span></label>
                            <input type="number" name="credits" class="form-control" value="{{ $course->credits }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Class <span class="text-danger">*</span></label>
                            <select name="class_grade_id" class="form-select" required>
                                <option value="">Select Class</option>
                                @foreach($classGrades as $class)
                                <option value="{{ $class->id }}" {{ $course->class_grade_id == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Teacher</label>
                        <select name="teacher_id" class="form-select">
                            <option value="">Select Teacher</option>
                            @foreach($teachers as $teacher)
                            <option value="{{ $teacher->id }}" {{ $course->teacher_id == $teacher->id ? 'selected' : '' }}>
                                {{ $teacher->first_name }} {{ $teacher->last_name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('courses.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Cancel</a>
                        <button type="submit" class="btn btn-info"><i class="bi bi-check-lg"></i> Update Course</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
