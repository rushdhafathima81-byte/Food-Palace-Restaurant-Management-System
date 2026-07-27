@extends('dashboard.layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-sm-12 col-lg-8">

        <div class="card">

            <div class="card-header d-flex justify-content-between">
                <div class="header-title">
                    <h4 class="card-title">Edit Menu Hero</h4>
                </div>
            </div>

            <div class="card-body">

                <form action="{{ route('menuhero.update', $menuheros->id) }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    {{-- Menu Hero Name --}}
                    <div class="form-group mb-3">
                        <label class="form-label">
                            Menu Hero Name
                        </label>

                        <input
                            type="text"
                            name="sub_title"
                            class="form-control"
                            placeholder="Enter menu hero sub title"
                            value="{{ old('sub_title', $menuheros->sub_title) }}">

                        @error('sub_title')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    

                    {{-- title_line_1 --}}
                    <div class="form-group mb-3">
                        <label class="form-label">
                            Title Line 1
                        </label>

                        <input
                            type="text"
                            name="title_line_1"
                            class="form-control"
                            placeholder="Enter title line 1"
                            value="{{ old('title_line_1', $menuheros->title_line_1) }}">

                        @error('title_line_1')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Current Image --}}
                    <div class="form-group mb-3">

                        <label class="form-label">
                            Current Image
                        </label>

                        <br>

                        @if($menuheros->menuhero_image)

                            <img src="{{ asset('dumy/'.$menuheros->menuhero_image) }}"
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
                            name="menuhero_image"
                            class="form-control">

                        <small class="text-muted">
                            Leave empty if you don't want to change the image.
                        </small>

                        @error('menuhero_image')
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
                            placeholder="Enter menu hero description">{{ old('description', $menuheros->description) }}</textarea>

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
                                {{ $menuheros->status == 1 ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="0"
                                {{ $menuheros->status == 0 ? 'selected' : '' }}>
                                Inactive
                            </option>

                        </select>

                    </div>


                    <button type="submit" class="btn btn-primary">
                        Update Category
                    </button>

                    <a href="{{ route('menuhero.list') }}"
                       class="btn btn-danger">
                        Cancel
                    </a>

                </form>

            </div>

        </div>

    </div>
</div>

@endsection