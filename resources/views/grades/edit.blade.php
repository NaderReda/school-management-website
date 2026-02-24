@extends('layouts.app')

@section('title', 'Edit Grade')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="bi bi-pen"></i> Edit Grade</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('grades.update', $grade) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Student <span class="text-danger">*</span></label>
                            <select name="student_id" class="form-select" required>
                                <option value="">Select Student</option>
                                @foreach($students as $student)
                                <option value="{{ $student->id }}" {{ $grade->student_id == $student->id ? 'selected' : '' }}>
                                    {{ $student->first_name }} {{ $student->last_name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Course <span class="text-danger">*</span></label>
                            <select name="course_id" class="form-select" required>
                                <option value="">Select Course</option>
                                @foreach($courses as $course)
                                <option value="{{ $course->id }}" {{ $grade->course_id == $course->id ? 'selected' : '' }}>{{ $course->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Score <span class="text-danger">*</span></label>
                            <input type="number" name="score" step="0.01" class="form-control" value="{{ $grade->score }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Letter Grade <span class="text-danger">*</span></label>
                            <input type="text" name="letter_grade" class="form-control" value="{{ $grade->letter_grade }}" required>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Semester <span class="text-danger">*</span></label>
                            <input type="text" name="semester" class="form-control" value="{{ $grade->semester }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Academic Year <span class="text-danger">*</span></label>
                            <input type="number" name="academic_year" class="form-control" value="{{ $grade->academic_year }}" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Comments</label>
                        <textarea name="comments" class="form-control" rows="2">{{ $grade->comments }}</textarea>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('grades.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Cancel</a>
                        <button type="submit" class="btn btn-success"><i class="bi bi-check-lg"></i> Update Grade</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
