@extends('dashboard.layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-sm-12 col-lg-8">

        <div class="card">

            <div class="card-header d-flex justify-content-between">
                <div class="header-title">
                    <h4 class="card-title">Add Testimonial Section</h4>
                </div>
            </div>

            <div class="card-body">

                <form action="{{ route('testimonial.store') }}" method="POST" enctype="multipart/form-data">

                    @csrf

                    {{-- customer_name --}}
                    <div class="form-group">
                        <label class="form-label">
                           Customer Name
                        </label>

                        <input 
                            type="text" 
                            name="customer_name"
                            class="form-control"
                            placeholder="Enter customer_name"
                            value="{{ old('customer_name') }}"
                        >

                        @error('customer_name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                     {{-- location --}}
                    <div class="form-group">
                        <label class="form-label">
                           Location
                        </label>

                        <input 
                            type="text" 
                            name="location"
                            class="form-control"
                            placeholder="Enter Title Line 1"
                            value="{{ old('location') }}"
                        >

                        @error('location')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- review --}}
                    <div class="form-group">
                        <label class="form-label">
                           Review
                        </label>

                        <input 
                            type="text" 
                            name="review"
                            class="form-control"
                            placeholder="Enter review"
                            value="{{ old('review') }}"
                        >

                        @error('review')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- rating --}}
                    <div class="form-group">
                        <label class="form-label">
                           Rating
                        </label>

                        <input 
                            type="text" 
                            name="rating"
                            class="form-control"
                            placeholder="Enter rating"
                            value="{{ old('rating') }}"
                        >

                        @error('rating')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>


                     

                    


                    {{-- image --}}
                    <div class="form-group">
                        <label class="form-label">
                            Image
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
                        Save Homehero
                    </button>


                    <a href="#" 
                       class="btn btn-danger">
                        Cancel
                    </a>


                </form>

            </div>

        </div>

    </div>
</div>


@endsection