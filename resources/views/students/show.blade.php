@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-person-badge"></i> Student Information</h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <div class="avatar-circle mx-auto mb-3">
                        <i class="bi bi-person-fill fs-1"></i>
                    </div>
                    <h4>{{ $student->first_name }} {{ $student->last_name }}</h4>
                    <span class="badge bg-info fs-6">{{ $student->classGrade?->name ?? 'No Class' }}</span>
                </div>
                <hr>
                <p><strong><i class="bi bi-hash"></i> Student ID:</strong> {{ $student->student_id }}</p>
                <p><strong><i class="bi bi-envelope"></i> Email:</strong> {{ $student->email ?? 'N/A' }}</p>
                <p><strong><i class="bi bi-telephone"></i> Phone:</strong> {{ $student->phone ?? 'N/A' }}</p>
                <p><strong><i class="bi bi-calendar"></i> Date of Birth:</strong> {{ $student->date_of_birth }}</p>
                <p><strong><i class="bi bi-gender-ambiguous"></i> Gender:</strong> {{ ucfirst($student->gender) }}</p>
                <p><strong><i class="bi bi-geo-alt"></i> Address:</strong> {{ $student->address ?? 'N/A' }}</p>
                <p><strong><i class="bi bi-calendar-check"></i> Enrollment:</strong> {{ $student->enrollment_date }}</p>
            </div>
        </div>
        
        <div class="card mb-4">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0"><i class="bi bi-people"></i> Parent/Guardian</h5>
            </div>
            <div class="card-body">
                @if($student->parent)
                <p><strong>Name:</strong> {{ $student->parent->first_name }} {{ $student->parent->last_name }}</p>
                <p><strong>Email:</strong> {{ $student->parent->email ?? 'N/A' }}</p>
                <p><strong>Phone:</strong> {{ $student->parent->phone ?? 'N/A' }}</p>
                <p><strong>Occupation:</strong> {{ $student->parent->occupation ?? 'N/A' }}</p>
                <a href="{{ route('parents.show', $student->parent) }}" class="btn btn-sm btn-outline-primary">View Parent</a>
                @else
                <p class="text-muted">No parent/guardian assigned</p>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="bi bi-award"></i> Grades</h5>
            </div>
            <div class="card-body">
                @if($student->grades->count() > 0)
                <div class="table-responsive">
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th>Course</th>
                                <th>Score</th>
                                <th>Grade</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($student->grades as $grade)
                            <tr>
                                <td>{{ $grade->course?->name ?? 'N/A' }}</td>
                                <td>{{ $grade->score }}</td>
                                <td>
                                    @php
                                        $score = (float) $grade->score;
                                        $badgeClass = match(true) {
                                            $score >= 90 => 'bg-success',
                                            $score >= 80 => 'bg-info',
                                            $score >= 70 => 'bg-primary',
                                            $score >= 60 => 'bg-warning',
                                            default => 'bg-danger'
                                        };
                                    @endphp
                                    <span class="badge {{ $badgeClass }}">{{ $grade->letter_grade }}</span>
                                </td>
                                <td>{{ $grade->created_at->format('M d, Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <p class="text-muted text-center">No grades recorded yet</p>
                @endif
            </div>
        </div>
        
        <div class="card mb-4">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0"><i class="bi bi-calendar-check"></i> Attendance</h5>
            </div>
            <div class="card-body">
                @if($student->attendances->count() > 0)
                @php
                    $present = $student->attendances->where('status', 'present')->count();
                    $absent = $student->attendances->where('status', 'absent')->count();
                    $late = $student->attendances->where('status', 'late')->count();
                    $total = $student->attendances->count();
                    $attendanceRate = $total > 0 ? round(($present + $late) / $total * 100) : 0;
                @endphp
                <div class="row text-center mb-3">
                    <div class="col">
                        <div class="fs-4 fw-bold text-success">{{ $present }}</div>
                        <small class="text-muted">Present</small>
                    </div>
                    <div class="col">
                        <div class="fs-4 fw-bold text-danger">{{ $absent }}</div>
                        <small class="text-muted">Absent</small>
                    </div>
                    <div class="col">
                        <div class="fs-4 fw-bold text-warning">{{ $late }}</div>
                        <small class="text-muted">Late</small>
                    </div>
                    <div class="col">
                        <div class="fs-4 fw-bold text-primary">{{ $attendanceRate }}%</div>
                        <small class="text-muted">Rate</small>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Course</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($student->attendances->take(10) as $attendance)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($attendance->date)->format('M d, Y') }}</td>
                                <td>{{ $attendance->course?->name ?? 'N/A' }}</td>
                                <td>
                                    @switch($attendance->status)
                                        @case('present')
                                            <span class="badge bg-success">Present</span>
                                            @break
                                        @case('absent')
                                            <span class="badge bg-danger">Absent</span>
                                            @break
                                        @case('late')
                                            <span class="badge bg-warning">Late</span>
                                            @break
                                    @endswitch
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @if($student->attendances->count() > 10)
                    <p class="text-muted text-center">Showing last 10 records of {{ $student->attendances->count() }} total</p>
                    @endif
                </div>
                @else
                <p class="text-muted text-center">No attendance records yet</p>
                @endif
            </div>
        </div>
        
        <div class="d-flex justify-content-between">
            <a href="{{ route('students.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back to List</a>
            @auth
                @if(Auth::user()->role === 'admin')
                <div>
                    <a href="{{ route('students.edit', $student) }}" class="btn btn-warning"><i class="bi bi-pencil"></i> Edit</a>
                    <form action="{{ route('students.destroy', $student) }}" method="POST" class="d-inline">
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
