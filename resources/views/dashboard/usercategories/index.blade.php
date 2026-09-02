@extends('dashboard.layouts.app')

@section('content')

<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between flex-wrap">
                <div class="header-title">
                    <h4 class="card-title mb-0">Manage Categories</h4>
                </div>
                <div>
                    <a href="{{ route('admin.users') }}" class="btn btn-secondary mt-3 mt-md-0">
                        Back to Users
                    </a>
                </div>
            </div>

            <div class="card-body">

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <form method="POST" action="{{ route('admin.usercategories.store') }}" class="mb-4">
                    @csrf
                    <div class="row g-2">
                        <div class="col-md-8">
                            <input type="text" name="name" class="form-control"
                                placeholder="e.g. Chef, Cashier, Front Desk..."
                                value="{{ old('name') }}" required>
                            @error('name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary w-100">+ Add New Category</button>
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead>
                            <tr>
                                <th width="60">ID</th>
                                <th>Category Name</th>
                                <th>Slug (stored value)</th>
                                <th width="110">Status</th>
                                <th width="180">Created</th>
                                <th width="180">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categories as $category)
                            <tr>
                                <td>{{ $category->id }}</td>
                                <td>{{ $category->name }}</td>
                                <td><code>{{ $category->slug }}</code></td>
                                <td>
                                    @if($category->status === 'active')
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-warning">Inactive</span>
                                    @endif
                                </td>
                                <td>{{ $category->created_at?->format('d M Y') }}</td>
                                <td>
                                    <form action="{{ route('admin.usercategories.status', $category->id) }}"
                                        method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        @if($category->status === 'active')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Disable</button>
                                        @else
                                            <button type="submit" class="btn btn-sm btn-outline-success">Enable</button>
                                        @endif
                                    </form>

                                    <form action="{{ route('admin.usercategories.destroy', $category->id) }}"
                                        method="POST" class="d-inline"
                                        onsubmit="return confirm('Delete this category?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-secondary">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">No Categories Found</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>

@endsection