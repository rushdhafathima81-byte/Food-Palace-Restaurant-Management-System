@extends('dashboard.layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-sm-12 col-lg-8">

        <div class="card">

            <div class="card-header d-flex justify-content-between">
                <div class="header-title">
                    <h4 class="card-title">Add Category</h4>
                </div>
            </div>

            <div class="card-body">

                <form action="{{ route('categories.store') }}" method="POST" enctype="multipart/form-data">

                    @csrf

                    {{-- Category Name --}}
                    <div class="form-group">
                        <label class="form-label">
                            Category Name
                        </label>

                        <input 
                            type="text" 
                            name="name"
                            class="form-control"
                            placeholder="Enter category name"
                            value="{{ old('name') }}"
                        >

                        @error('name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>


                    {{-- Category Image --}}
                    <div class="form-group">
                        <label class="form-label">
                            Category Image
                        </label>

                        <input 
                            type="file"
                            name="image"
                            class="form-control"
                        >

                        @error('image')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>


                    {{-- Description --}}
                    <div class="form-group">
                        <label class="form-label">
                            Description
                        </label>

                        <textarea 
                            name="description"
                            class="form-control"
                            rows="4"
                            placeholder="Enter category description">{{ old('description') }}</textarea>


                        @error('description')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror

                    </div>


                    {{-- Status --}}
                    <div class="form-group">

                        <label class="form-label">
                            Status
                        </label>

                        <select name="status" class="form-control">

                            <option value="1">
                                Active
                            </option>

                            <option value="0">
                                Inactive
                            </option>

                        </select>

                    </div>


                    <button type="submit" class="btn btn-primary">
                        Save category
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