@extends('dashboard.layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-sm-12 col-lg-8">

        <div class="card">

            <div class="card-header d-flex justify-content-between">
                <div class="header-title">
                    <h4 class="card-title">Edit AboutPage</h4>
                </div>
            </div>

            <div class="card-body">

                <form action="{{ route('about.update', $aboutitems->id) }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    {{-- name1 --}}
                    <div class="form-group mb-3">
                        <label class="form-label">
                             Name1
                        </label>

                        <input
                            type="text"
                            name="name1"
                            class="form-control"
                            placeholder="Enter  name1"
                            value="{{ old('name1', $aboutitems->name1) }}">

                        @error('name1')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                      {{-- name2 --}}
                    <div class="form-group mb-3">
                        <label class="form-label">
                             Name2
                        </label>

                        <input
                            type="text"
                            name="name2"
                            class="form-control"
                            placeholder="Enter  name1"
                            value="{{ old('name2', $aboutitems->name2) }}">

                        @error('name2')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>


                     {{-- Current Image --}}
                    <div class="form-group mb-3">
                        <label class="form-label">Current Image</label>
                        <br>

                        @if($aboutitems->items)
                            <img src="{{ asset('images/'.$aboutitems->image) }}"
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


                    {{-- description --}}
                    <div class="form-group mb-3">

                        <label class="form-label">
                            Description
                        </label>

                        <textarea
                            name="description"
                            class="form-control"
                            rows="4"
                            placeholder="Enter aboutitems description">{{ old('description', $aboutitems->description) }}</textarea>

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
                                {{ $aboutitems->status == 1 ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="0"
                                {{ $aboutitems->status == 0 ? 'selected' : '' }}>
                                Inactive
                            </option>

                        </select>

                    </div>


                    <button type="submit" class="btn btn-primary">
                        Update aboutitems
                    </button>

                    <a href="{{ route('about.list') }}"
                       class="btn btn-danger">
                        Cancel
                    </a>

                </form>

            </div>

        </div>

    </div>
</div>

@endsection