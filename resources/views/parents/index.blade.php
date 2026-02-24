@extends('layouts.app')

@section('title', 'Parents Management')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-person-heart text-danger"></i> Parents</h5>
        @auth
            @if(Auth::user()->role === 'admin')
            <a href="{{ route('parents.create') }}" class="btn btn-danger btn-sm"><i class="bi bi-plus-lg"></i> Add Parent</a>
            @endif
        @endauth
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('parents.index') }}" class="mb-4">
            <div class="row g-3">
                <div class="col-md-6">
                    <input type="text" name="search" class="form-control" placeholder="Search by name, email, or phone..." value="{{ request('search') }}">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Filter</button>
                    <a href="{{ route('parents.index') }}" class="btn btn-secondary">Reset</a>
                </div>
                <div class="col-md-2 text-end">
                    <div class="btn-group">
                        <button type="button" class="btn btn-success dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="bi bi-download"></i> Export
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('parents.exportExcel', request()->query()) }}">Excel</a></li>
                            <li><a class="dropdown-item" href="{{ route('parents.exportPdf', request()->query()) }}">PDF</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </form>
        
        <div class="table-responsive">
            <table class="table table-hover">
                <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Relationship</th><th>Actions</th></tr></thead>
                <tbody>
                    @forelse($parents as $parent)
                    <tr>
                        <td class="fw-bold">{{ $parent->first_name }} {{ $parent->last_name }}</td>
                        <td>{{ $parent->email }}</td>
                        <td>{{ $parent->phone }}</td>
                        <td><span class="badge bg-warning text-dark">{{ $parent->relationship }}</span></td>
                        <td>
                            <a href="{{ route('parents.show', $parent) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                            @auth
                                @if(Auth::user()->role === 'admin')
                                <a href="{{ route('parents.edit', $parent) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('parents.destroy', $parent) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')"><i class="bi bi-trash"></i></button>
                                </form>
                                @endif
                            @endauth
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted">No parents found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $parents->appends(request()->query())->links() }}
    </div>
</div>
@endsection
