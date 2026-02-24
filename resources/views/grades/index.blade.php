@extends('layouts.app')

@section('title', 'Grades Management')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-star text-warning"></i> Grades</h5>
        @auth
            @if(Auth::user()->role === 'admin')
            <a href="{{ route('grades.create') }}" class="btn btn-warning btn-sm"><i class="bi bi-plus-lg"></i> Add Grade</a>
            @endif
        @endauth
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead><tr><th>Student</th><th>Course</th><th>Score</th><th>Grade</th><th>Semester</th><th>Year</th><th>Actions</th></tr></thead>
                <tbody>
                    @forelse($grades as $grade)
                    <tr>
                        <td class="fw-bold">{{ $grade->student->first_name }} {{ $grade->student->last_name }}</td>
                        <td>{{ $grade->course->name }}</td>
                        <td>{{ $grade->score }}</td>
                        <td><span class="badge bg-{{ $grade->score >= 60 ? 'success' : 'danger' }}">{{ $grade->letter_grade }}</span></td>
                        <td>{{ $grade->semester }}</td>
                        <td>{{ $grade->academic_year }}</td>
                        <td>
                            <a href="{{ route('grades.show', $grade) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                            @auth
                                @if(Auth::user()->role === 'admin')
                                <a href="{{ route('grades.edit', $grade) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('grades.destroy', $grade) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')"><i class="bi bi-trash"></i></button>
                                </form>
                                @endif
                            @endauth
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted">No grades found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $grades->links() }}
    </div>
</div>
@endsection
