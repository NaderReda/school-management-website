@extends('layouts.app')

@section('title', 'Attendance Details')

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0"><i class="bi bi-calendar-check"></i> Attendance Information</h5>
            </div>
            <div class="card-body text-center">
                <div class="avatar-circle mx-auto mb-3" style="background-color: #ffc107;">
                    <i class="bi bi-calendar-check-fill fs-1 text-dark"></i>
                </div>
                <h4 class="text-capitalize">{{ $attendance->status }}</h4>
                <p class="text-muted">{{ \Carbon\Carbon::parse($attendance->date)->format('F d, Y') }}</p>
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
                        <p><strong><i class="bi bi-person"></i> Student:</strong> {{ $attendance->student->first_name }} {{ $attendance->student->last_name }}</p>
                        <p><strong><i class="bi bi-book"></i> Course:</strong> {{ $attendance->course->name }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <p><strong><i class="bi bi-calendar"></i> Date:</strong> {{ \Carbon\Carbon::parse($attendance->date)->format('F d, Y') }}</p>
                        <p>
                            <strong><i class="bi bi-info-circle"></i> Status:</strong>
                            @switch($attendance->status)
                                @case('present')
                                    <span class="badge bg-success">Present</span>
                                    @break
                                @case('absent')
                                    <span class="badge bg-danger">Absent</span>
                                    @break
                                @case('late')
                                    <span class="badge bg-warning text-dark">Late</span>
                                    @break
                                @case('excused')
                                    <span class="badge bg-info">Excused</span>
                                    @break
                            @endswitch
                        </p>
                    </div>
                </div>
                @if($attendance->notes)
                <div class="mt-3">
                    <p><strong><i class="bi bi-text-paragraph"></i> Notes:</strong></p>
                    <p class="text-muted">{{ $attendance->notes }}</p>
                </div>
                @endif
            </div>
        </div>
        
        <div class="d-flex justify-content-between">
            <a href="{{ route('attendances.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back to List</a>
            @auth
                @if(Auth::user()->role === 'admin')
                <div>
                    <a href="{{ route('attendances.edit', $attendance) }}" class="btn btn-warning"><i class="bi bi-pencil"></i> Edit</a>
                    <form action="{{ route('attendances.destroy', $attendance) }}" method="POST" class="d-inline">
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
