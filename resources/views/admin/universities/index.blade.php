{{-- resources/views/admin/universities/index.blade.php --}}
@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="page-title">Manage Universities</h4>
                <div class="page-title-right">
                    <a href="{{ route('admin.universities.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add University
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Advanced Search -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-4">
                            <input type="text" name="search" class="form-control" placeholder="Search universities..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-3">
                            <select name="country" class="form-select">
                                <option value="">All Countries</option>
                                @foreach($countries as $country)
                                    <option value="{{ $country->code }}" {{ request('country') == $country->code ? 'selected' : '' }}>
                                        {{ $country->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="has_courses" class="form-select">
                                <option value="">All Universities</option>
                                <option value="yes" {{ request('has_courses') == 'yes' ? 'selected' : '' }}>With Courses</option>
                                <option value="no" {{ request('has_courses') == 'no' ? 'selected' : '' }}>Without Courses</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search"></i> Search
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Universities List -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Country</th>
                                    <th>City</th>
                                    <th>Courses</th>
                                    <th>Status</th>
                                    <th>Joined</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($universities as $university)
                                <tr>
                                    <td>
                                        <strong>{{ $university->university_name }}</strong>
                                        @if($university->website)
                                            <br><small><a href="{{ $university->website }}" target="_blank">{{ $university->website }}</a></small>
                                        @endif
                                    </td>
                                    <td>{{ $university->country }}</td>
                                    <td>{{ $university->city }}</td>
                                    <td>
                                        <span class="badge bg-info">{{ $university->courses->count() }}</span>
                                        @foreach($university->courses->take(3) as $course)
                                            <span class="badge bg-secondary">{{ $course->name }}</span>
                                        @endforeach
                                        @if($university->courses->count() > 3)
                                            <span class="badge bg-secondary">+{{ $university->courses->count() - 3 }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $university->user->is_active ? 'success' : 'danger' }}">
                                            {{ $university->user->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td>{{ $university->created_at->diffForHumans() }}</td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ route('admin.universities.edit', $university) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete({{ $university->id }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            <form id="delete-form-{{ $university->id }}" action="{{ route('admin.universities.destroy', $university) }}" method="POST" style="display: none;">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="d-flex justify-content-center">
                        {{ $universities->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function confirmDelete(id) {
    if (confirm('Are you sure you want to delete this university?')) {
        document.getElementById('delete-form-' + id).submit();
    }
}
</script>
@endsection