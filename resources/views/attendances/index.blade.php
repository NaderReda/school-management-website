@extends('layouts.app')

@section('title', 'Attendance Management')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-calendar-check text-success"></i> Attendance</h5>
        @auth
            @if(Auth::user()->role === 'admin')
            <a href="{{ route('attendances.create') }}" class="btn btn-success btn-sm"><i class="bi bi-plus-lg"></i> Add Attendance</a>
            @endif
        @endauth
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead><tr><th>Student</th><th>Course</th><th>Date</th><th>Status</th><th>Notes</th><th>Actions</th></tr></thead>
                <tbody>
                    @forelse($attendances as $attendance)
                    <tr>
                        <td class="fw-bold">{{ $attendance->student->first_name }} {{ $attendance->student->last_name }}</td>
                        <td>{{ $attendance->course->name }}</td>
                        <td>{{ $attendance->date }}</td>
                        <td>
                            @if($attendance->status == 'present')
                            <span class="badge bg-success">Present</span>
                            @elseif($attendance->status == 'absent')
                            <span class="badge bg-danger">Absent</span>
                            @elseif($attendance->status == 'late')
                            <span class="badge bg-warning">Late</span>
                            @else
                            <span class="badge bg-info">Excused</span>
                            @endif
                        </td>
                        <td>{{ $attendance->notes ?? '-' }}</td>
                        <td>
                            <a href="{{ route('attendances.show', $attendance) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                            @auth
                                @if(Auth::user()->role === 'admin')
                                <a href="{{ route('attendances.edit', $attendance) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('attendances.destroy', $attendance) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')"><i class="bi bi-trash"></i></button>
                                </form>
                                @endif
                            @endauth
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted">No attendance records found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $attendances->links() }}
    </div>
</div>
@endsection
