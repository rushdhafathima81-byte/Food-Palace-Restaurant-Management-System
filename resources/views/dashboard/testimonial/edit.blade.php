@extends('dashboard.layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-sm-12 col-lg-8">

        <div class="card">

            <div class="card-header d-flex justify-content-between">
                <div class="header-title">
                    <h4 class="card-title">Edit Testimonial</h4>
                </div>
            </div>

            <div class="card-body">

                <form action="{{ route('testimonial.update', $testimonial->id) }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    {{-- customer_name --}}
                    <div class="form-group mb-3">
                        <label class="form-label">
                            Customer_Name
                        </label>

                        <input
                            type="text"
                            name="name1"
                            class="form-control"
                            placeholder="Enter  name1"
                            value="{{ old('customer_name', $testimonial->customer_name) }}">

                        @error('customer_name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                      {{-- location --}}
                    <div class="form-group mb-3">
                        <label class="form-label">
                             Location
                        </label>

                        <input
                            type="text"
                            name="location"
                            class="form-control"
                            placeholder="Enter  location"
                            value="{{ old('location', $testimonial->name2) }}">

                        @error('location')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>


                     {{-- Current Image --}}
                    <div class="form-group mb-3">
                        <label class="form-label">Current Image</label>
                        <br>

                        @if($testimonial->test)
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


                    {{-- review --}}
                    <div class="form-group mb-3">

                        <label class="form-label">
                            Review
                        </label>

                        <textarea
                            name="review"
                            class="form-control"
                            rows="4"
                            placeholder="Enter  review">{{ old('review', $testimonial->review) }}</textarea>

                        @error('review')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror

                    </div>

                     {{-- rating --}}
                    <div class="form-group mb-3">
                        <label class="form-label">
                             Rating
                        </label>

                        <input
                            type="text"
                            name="rating"
                            class="form-control"
                            placeholder="Enter  location"
                            value="{{ old('rating', $testimonial->rating) }}">

                        @error('rating')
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
                                {{ $testimonial->status == 1 ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="0"
                                {{ $testimonial->status == 0 ? 'selected' : '' }}>
                                Inactive
                            </option>

                        </select>

                    </div>


                    <button type="submit" class="btn btn-primary">
                        Update testimonial
                    </button>

                    <a href="{{ route('testimonial.list') }}"
                       class="btn btn-danger">
                        Cancel
                    </a>

                </form>

            </div>

        </div>

    </div>
</div>

@endsection