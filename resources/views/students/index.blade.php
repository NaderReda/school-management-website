@extends('layouts.app')

@section('title', 'Students Management')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-people text-primary"></i> Students</h5>
        @auth
            @if(Auth::user()->role === 'admin')
            <a href="{{ route('students.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Add Student</a>
            @endif
        @endauth
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('students.index') }}" class="mb-4">
            <div class="row g-3">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Search by name, email, or ID..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="class_grade_id" class="form-select">
                        <option value="">All Classes</option>
                        @foreach($classGrades as $class)
                        <option value="{{ $class->id }}" {{ request('class_grade_id') == $class->id ? 'selected' : '' }}>
                            {{ $class->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Filter</button>
                    <a href="{{ route('students.index') }}" class="btn btn-secondary">Reset</a>
                </div>
                <div class="col-md-2 text-end">
                    <div class="btn-group">
                        <button type="button" class="btn btn-success dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="bi bi-download"></i> Export
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('students.exportExcel', request()->query()) }}">Excel</a></li>
                            <li><a class="dropdown-item" href="{{ route('students.exportPdf', request()->query()) }}">PDF</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </form>
        
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Class</th>
                        <th>Parent</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                    <tr>
                        <td><span class="badge bg-secondary">{{ $student->student_id }}</span></td>
                        <td class="fw-bold">{{ $student->first_name }} {{ $student->last_name }}</td>
                        <td>{{ $student->email }}</td>
                        <td><span class="badge bg-info">{{ $student->classGrade?->name ?? 'N/A' }}</span></td>
                        <td>{{ $student->parent?->first_name }} {{ $student->parent?->last_name }}</td>
                        <td>
                            <a href="{{ route('students.show', $student) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                            @auth
                                @if(Auth::user()->role === 'admin')
                                <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('students.destroy', $student) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')"><i class="bi bi-trash"></i></button>
                                </form>
                                @endif
                            @endauth
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted">No students found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $students->appends(request()->query())->links() }}
    </div>
</div>
@endsection
