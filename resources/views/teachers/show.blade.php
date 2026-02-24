@extends('layouts.app')

@section('title', 'Teacher Details')

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="bi bi-person-badge"></i> Teacher Information</h5>
            </div>
            <div class="card-body text-center">
                <div class="avatar-circle mx-auto mb-3">
                    <i class="bi bi-person-fill fs-1"></i>
                </div>
                <h4>{{ $teacher->first_name }} {{ $teacher->last_name }}</h4>
                <p class="text-muted">{{ $teacher->qualification ?? 'No qualification' }}</p>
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
                        <p><strong><i class="bi bi-envelope"></i> Email:</strong> {{ $teacher->email }}</p>
                        <p><strong><i class="bi bi-telephone"></i> Phone:</strong> {{ $teacher->phone ?? 'N/A' }}</p>
                        <p><strong><i class="bi bi-calendar"></i> Date of Birth:</strong> {{ $teacher->date_of_birth }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <p><strong><i class="bi bi-gender-ambiguous"></i> Gender:</strong> {{ ucfirst($teacher->gender) }}</p>
                        <p><strong><i class="bi bi-calendar-check"></i> Hire Date:</strong> {{ $teacher->hire_date }}</p>
                        <p><strong><i class="bi bi-geo-alt"></i> Address:</strong> {{ $teacher->address ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>
        </div>
        
        @if($teacher->courses->count() > 0)
        <div class="card mb-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="bi bi-book"></i> Assigned Courses</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Course</th>
                                <th>Code</th>
                                <th>Credits</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($teacher->courses as $course)
                            <tr>
                                <td>{{ $course->name }}</td>
                                <td>{{ $course->code }}</td>
                                <td>{{ $course->credits }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif
        
        <div class="d-flex justify-content-between">
            <a href="{{ route('teachers.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back to List</a>
            @auth
                @if(Auth::user()->role === 'admin')
                <div>
                    <a href="{{ route('teachers.edit', $teacher) }}" class="btn btn-warning"><i class="bi bi-pencil"></i> Edit</a>
                    <form action="{{ route('teachers.destroy', $teacher) }}" method="POST" class="d-inline">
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
    background-color: #e9ecef;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #6c757d;
}
</style>
@endsection
