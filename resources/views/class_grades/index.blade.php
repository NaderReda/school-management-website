@extends('layouts.app')

@section('title', 'Classes Management')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-door-open text-warning"></i> Classes</h5>
        @auth
            @if(Auth::user()->role === 'admin')
            <a href="{{ route('class-grades.create') }}" class="btn btn-warning btn-sm"><i class="bi bi-plus-lg"></i> Add Class</a>
            @endif
        @endauth
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead><tr><th>Name</th><th>Level</th><th>Section</th><th>Teacher</th><th>Year</th><th>Actions</th></tr></thead>
                <tbody>
                    @forelse($classGrades as $class)
                    <tr>
                        <td class="fw-bold">{{ $class->name }}</td>
                        <td><span class="badge bg-primary">{{ $class->level }}</span></td>
                        <td>{{ $class->section ?? '-' }}</td>
                        <td>{{ $class->teacher?->first_name }} {{ $class->teacher?->last_name }}</td>
                        <td>{{ $class->academic_year }}</td>
                        <td>
                            <a href="{{ route('class-grades.show', $class) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                            @auth
                                @if(Auth::user()->role === 'admin')
                                <a href="{{ route('class-grades.edit', $class) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('class-grades.destroy', $class) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')"><i class="bi bi-trash"></i></button>
                                </form>
                                @endif
                            @endauth
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted">No classes found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $classGrades->links() }}
    </div>
</div>
@endsection
