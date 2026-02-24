@extends('layouts.app')

@section('title', 'Parent Details')

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0"><i class="bi bi-person-heart"></i> Parent Information</h5>
            </div>
            <div class="card-body text-center">
                <div class="avatar-circle mx-auto mb-3">
                    <i class="bi bi-person-fill fs-1"></i>
                </div>
                <h4>{{ $parent->first_name }} {{ $parent->last_name }}</h4>
                <span class="badge bg-warning text-dark">{{ $parent->relationship }}</span>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0"><i class="bi bi-info-circle"></i> Details</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <p><strong><i class="bi bi-envelope"></i> Email:</strong> {{ $parent->email ?? 'N/A' }}</p>
                        <p><strong><i class="bi bi-telephone"></i> Phone:</strong> {{ $parent->phone }}</p>
                        <p><strong><i class="bi bi-briefcase"></i> Occupation:</strong> {{ $parent->occupation ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <p><strong><i class="bi bi-geo-alt"></i> Address:</strong> {{ $parent->address ?? 'N/A' }}</p>
                        <p><strong><i class="bi bi-heart"></i> Relationship:</strong> {{ $parent->relationship }}</p>
                    </div>
                </div>
            </div>
        </div>
        
        @if($parent->students->count() > 0)
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-people"></i> Children</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Student ID</th>
                                <th>Name</th>
                                <th>Class</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($parent->students as $student)
                            <tr>
                                <td>{{ $student->student_id }}</td>
                                <td>{{ $student->first_name }} {{ $student->last_name }}</td>
                                <td>{{ $student->classGrade?->name ?? 'N/A' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif
        
        <div class="d-flex justify-content-between">
            <a href="{{ route('parents.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back to List</a>
            @auth
                @if(Auth::user()->role === 'admin')
                <div>
                    <a href="{{ route('parents.edit', $parent) }}" class="btn btn-warning"><i class="bi bi-pencil"></i> Edit</a>
                    <form action="{{ route('parents.destroy', $parent) }}" method="POST" class="d-inline">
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
