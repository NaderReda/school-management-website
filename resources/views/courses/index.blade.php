@extends('layouts.app')

@section('title', 'Courses Management')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-book text-info"></i> Courses</h5>
        @auth
            @if(Auth::user()->role === 'admin')
            <a href="{{ route('courses.create') }}" class="btn btn-info btn-sm"><i class="bi bi-plus-lg"></i> Add Course</a>
            @endif
        @endauth
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('courses.index') }}" class="mb-4">
            <div class="row g-3">
                <div class="col-md-6">
                    <input type="text" name="search" class="form-control" placeholder="Search by name or code..." value="{{ request('search') }}">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Filter</button>
                    <a href="{{ route('courses.index') }}" class="btn btn-secondary">Reset</a>
                </div>
                <div class="col-md-2 text-end">
                    <div class="btn-group">
                        <button type="button" class="btn btn-success dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="bi bi-download"></i> Export
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('courses.exportExcel', request()->query()) }}">Excel</a></li>
                            <li><a class="dropdown-item" href="{{ route('courses.exportPdf', request()->query()) }}">PDF</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </form>
        
        <div class="table-responsive">
            <table class="table table-hover">
                <thead><tr><th>Name</th><th>Code</th><th>Credits</th><th>Teacher</th><th>Class</th><th>Actions</th></tr></thead>
                <tbody>
                    @forelse($courses as $course)
                    <tr>
                        <td class="fw-bold">{{ $course->name }}</td>
                        <td><span class="badge bg-secondary">{{ $course->code }}</span></td>
                        <td>{{ $course->credits }}</td>
                        <td>{{ $course->teacher?->first_name }} {{ $course->teacher?->last_name }}</td>
                        <td><span class="badge bg-info">{{ $course->classGrade?->name }}</span></td>
                        <td>
                            <a href="{{ route('courses.show', $course) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                            @auth
                                @if(Auth::user()->role === 'admin')
                                <a href="{{ route('courses.edit', $course) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('courses.destroy', $course) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')"><i class="bi bi-trash"></i></button>
                                </form>
                                @endif
                            @endauth
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted">No courses found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $courses->appends(request()->query())->links() }}
    </div>
</div>
@endsection
