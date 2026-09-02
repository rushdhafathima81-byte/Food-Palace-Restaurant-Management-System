@extends('dashboard.layouts.app')

@section('content')

<div class="row">
    <div class="col-sm-12">

        <div class="card">

            <div class="card-header d-flex justify-content-between flex-wrap">

                <div class="header-title">
                    <h4 class="card-title mb-0">Users &amp; Categories</h4>
                </div>

                <div>
                    <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-icon mt-3 mt-md-0">
                        <i class="btn-inner">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                        </i>
                        <span>Add New User</span>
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

                {{-- Search + Filters --}}
                <form method="GET" action="{{ route('admin.users') }}" class="mb-4">

                    <div class="row g-3">

                        <div class="col-md-4">
                            <input
                                type="text"
                                name="search"
                                class="form-control"
                                placeholder="Search by name, email or phone..."
                                value="{{ request('search') }}">
                        </div>

                        <div class="col-md-3">
                            <select name="role" class="form-control">
                                <option value="">All Categories</option>
                                @foreach($roles as $value => $label)
                                    <option value="{{ $value }}"
                                        {{ request('role') === $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <select name="status" class="form-control">
                                <option value="">All Statuses</option>
                                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                <option value="blocked" {{ request('status') === 'blocked' ? 'selected' : '' }}>Blocked</option>
                            </select>
                        </div>

                        <div class="col-md-2 d-flex gap-2">
                            <button type="submit" class="btn btn-primary w-100">Filter</button>
                            @if(request()->anyFilled(['search', 'role', 'status']))
                                <a href="{{ route('admin.users') }}" class="btn btn-secondary">Clear</a>
                            @endif
                        </div>

                    </div>

                </form>

                <div class="table-responsive">

                    <table class="table table-bordered align-middle">

                        <thead>
                            <tr>
                                <th width="60">ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th width="140">Category</th>
                                <th width="110">Status</th>
                                <th width="150">Joined</th>
                                <th width="160">Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($users as $user)
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td>{{ $user->full_name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->phone_number }}</td>
                                <td>
                                    <span class="badge bg-primary">
                                        {{ $roles[$user->role] ?? ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td>
                                    @if($user->status === 'active')
                                        <span class="badge bg-success">Active</span>
                                    @elseif($user->status === 'inactive')
                                        <span class="badge bg-warning">Inactive</span>
                                    @else
                                        <span class="badge bg-danger">Blocked</span>
                                    @endif
                                </td>
                                <td>{{ $user->created_at?->format('d M Y') }}</td>
                                <td>
                                    @if($user->status !== 'blocked')
                                        <form action="{{ route('admin.users.status', $user->id) }}"
                                            method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')

                                            @if($user->status === 'active')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    Disable
                                                </button>
                                            @else
                                                <button type="submit" class="btn btn-sm btn-outline-success">
                                                    Enable
                                                </button>
                                            @endif
                                        </form>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    No Users Found
                                </td>
                            </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

                <div class="d-flex justify-content-center mt-3">
                    {{ $users->links() }}
                </div>

            </div>

        </div>

    </div>
</div>

@endsection
