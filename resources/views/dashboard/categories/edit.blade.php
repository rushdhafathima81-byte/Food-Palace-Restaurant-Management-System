@extends('dashboard.layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-sm-12 col-lg-8">

        <div class="card">

            <div class="card-header d-flex justify-content-between">
                <div class="header-title">
                    <h4 class="card-title">Edit Category</h4>
                </div>
            </div>

            <div class="card-body">

                <form action="{{ route('categories.update', $category->id) }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    {{-- Category Name --}}
                    <div class="form-group mb-3">
                        <label class="form-label">
                            Category Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            placeholder="Enter category name"
                            value="{{ old('name', $category->name) }}">

                        @error('name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>


                    {{-- Current Image --}}
                    <div class="form-group mb-3">

                        <label class="form-label">
                            Current Image
                        </label>

                        <br>

                        @if($category->image)

                            <img src="{{ asset('uploads/categories/'.$category->image) }}"
                                 width="120"
                                 class="img-thumbnail">

                        @else

                            <img src="{{ asset('images/no-image.png') }}"
                                 width="120"
                                 class="img-thumbnail">

                        @endif

                    </div>


                    {{-- New Image --}}
                    <div class="form-group mb-3">

                        <label class="form-label">
                            Change Image
                        </label>

                        <input
                            type="file"
                            name="image"
                            class="form-control">

                        <small class="text-muted">
                            Leave empty if you don't want to change the image.
                        </small>

                        @error('image')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror

                    </div>


                    {{-- Description --}}
                    <div class="form-group mb-3">

                        <label class="form-label">
                            Description
                        </label>

                        <textarea
                            name="description"
                            class="form-control"
                            rows="4"
                            placeholder="Enter category description">{{ old('description', $category->description) }}</textarea>

                        @error('description')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror

                    </div>


                    {{-- Status --}}
                    <div class="form-group mb-4">

                        <label class="form-label">
                            Status
                        </label>

                        <select name="status" class="form-control">

                            <option value="1"
                                {{ $category->status == 1 ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="0"
                                {{ $category->status == 0 ? 'selected' : '' }}>
                                Inactive
                            </option>

                        </select>

                    </div>


                    <button type="submit" class="btn btn-primary">
                        Update Category
                    </button>

                    <a href="{{ route('categories.list') }}"
                       class="btn btn-danger">
                        Cancel
                    </a>

                </form>

            </div>

        </div>

    </div>
</div>

@endsection