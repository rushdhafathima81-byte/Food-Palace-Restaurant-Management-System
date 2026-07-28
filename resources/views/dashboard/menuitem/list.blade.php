@extends('dashboard.layouts.app')

@section('content')

<div class="row">
    <div class="col-sm-12">

        <div class="card">

            <div class="card-header d-flex justify-content-between flex-wrap">

                <div class="header-title">
                    <h4 class="card-title mb-0">Menu Items</h4>
                </div>

                <div>
                    <a href="{{ route('menuitem.create') }}" class="btn btn-primary btn-icon mt-3 mt-md-0">
                        <i class="btn-inner">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                        </i>
                        <span>Create</span>
                    </a>
                </div>

            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered align-middle">

                        <thead>

                            <tr>
                                <th>ID</th>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Description</th>
                                <th>Show on Home</th>                                
                                <th>Status</th>
                                <th>Created Date</th>
                                <th>Actions</th>
                            </tr>

                        </thead>

                        <tbody>

                            @forelse($menuitem as $item)

                            <tr>

                                <td>{{ $item->id }}</td>

                                <td>

                                    @if($item->image)
                                        <img src="{{ asset('dumy/'.$item->image) }}"
                                            width="60"
                                            height="60"
                                            class="rounded border">
                                    @else
                                        <span class="text-muted">No Image</span>
                                    @endif

                                </td>

                                <td>{{ $item->name }}</td>

                                <td>
                                    {{ $item->category->name ?? '-' }}
                                    <!-- {{ $item->category ?? '-' }}                                </td> -->

                                </td>

                                <td>
                                    Rs. {{ number_format($item->price,2) }}
                                </td>

                                <td>
                                    {{ Str::limit($item->description,50) }}
                                </td>

                                <td>
                                    <div class="form-check form-switch">
                                        <input
                                            class="form-check-input feature-toggle"
                                            type="checkbox"
                                            data-id="{{ $item->id }}"
                                            {{ $item->is_featured ? 'checked' : '' }}>
                                    </div>
                                </td>

                                <td>

                                    @if($item->status)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif

                                </td>

                                <td>
                                    {{ $item->created_at->format('d M Y') }}
                                </td>

                                <td>

                                    <!-- Edit -->
                                    <a href="{{ route('menuitem.edit',$item->id) }}"
                                        class="btn btn-sm btn-icon text-primary"
                                        data-bs-toggle="tooltip"
                                        title="Edit">

                                        <span class="btn-inner">

                                            <svg class="icon-20"
                                                width="20"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                xmlns="http://www.w3.org/2000/svg">

                                                <path d="M11.4925 2.78906H7.75349C4.67849 2.78906 2.75049 4.96606 2.75049 8.04806V16.3621C2.75049 19.4441 4.66949 21.6211 7.75349 21.6211H16.5775C19.6625 21.6211 21.5815 19.4441 21.5815 16.3621V12.3341"
                                                    stroke="currentColor"
                                                    stroke-width="1.5"/>

                                                <path fill-rule="evenodd"
                                                    clip-rule="evenodd"
                                                    d="M8.82812 10.921L16.3011 3.44799C17.2321 2.51799 18.7411 2.51799 19.6721 3.44799L20.8891 4.66499C21.8201 5.59599 21.8201 7.10599 20.8891 8.03599L13.3801 15.545C12.9731 15.952 12.4211 16.181 11.8451 16.181H8.09912L8.19312 12.401C8.20712 11.845 8.43412 11.315 8.82812 10.921Z"
                                                    stroke="currentColor"
                                                    stroke-width="1.5"/>

                                            </svg>

                                        </span>

                                    </a>

                                    <!-- Delete -->
                                    <form action="{{ route('menuitem.destroy',$item->id) }}"
                                        method="POST"
                                        class="delete-form d-inline">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="btn btn-sm btn-icon text-danger"

                                            <span class="btn-inner">

                                                <svg class="icon-20"
                                                    width="20"
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">

                                                    <path d="M19.3248 9.46826C19.3248 9.46826 18.7818 16.2033 18.4668 19.0403C18.3168 20.3953 17.4798 21.1893 16.1088 21.2143C13.4998 21.2613 10.8878 21.2643 8.27979 21.2093C6.96079 21.1823 6.13779 20.3783 5.99079 19.0473C5.67379 16.1853 5.13379 9.46826 5.13379 9.46826"
                                                        stroke="currentColor"
                                                        stroke-width="1.5"/>

                                                    <path d="M20.708 6.23975H3.75"
                                                        stroke="currentColor"
                                                        stroke-width="1.5"/>

                                                    <path d="M17.4406 6.23973C16.6556 6.23973 15.9796 5.68473 15.8256 4.91573L15.5826 3.69973C15.4326 3.13873 14.9246 2.75073 14.3456 2.75073H10.1126C9.53358 2.75073 9.02558 3.13873 8.87558 3.69973L8.63258 4.91573C8.47858 5.68473 7.80258 6.23973 7.01758 6.23973"
                                                        stroke="currentColor"
                                                        stroke-width="1.5"/>

                                                </svg>

                                            </span>

                                        </button>

                                    </form>

                                </td>

                            </tr>

                            @empty

                            <tr>
                                <td colspan="9" class="text-center">
                                    No Menu Items Found
                                </td>
                            </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>
</div>

<script>
    document.querySelectorAll('.feature-toggle').forEach(toggle => {

        toggle.addEventListener('change', function () {

            fetch(`/menuitems/${this.dataset.id}/toggle-featured`, {

                method: 'POST',

                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }

            })
            .then(response => response.json())
            .then(data => {

                console.log(data);

            })
            .catch(error => {

                console.log(error);

            });

        });

    });
</script>

@endsection
<!-- <script>
document.querySelectorAll('.feature-toggle').forEach(toggle => {

    toggle.addEventListener('change', function () {

        fetch(`/menuitems/${this.dataset.id}/toggle-featured`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        });

    });

});
</script> -->