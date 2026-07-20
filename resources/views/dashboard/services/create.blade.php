@extends('dashboard.layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-sm-12 col-lg-8">

        <div class="card">

            <div class="card-header d-flex justify-content-between">
                <div class="header-title">
                    <h4 class="card-title">Add Service Section</h4>
                </div>
            </div>

            <div class="card-body">

                <form action="{{ route('services.store') }}" method="POST" enctype="multipart/form-data">

                    @csrf

                    {{-- name --}}
                    <div class="form-group">
                        <label class="form-label">
                           Sub Title
                        </label>

                        <input 
                            type="text" 
                            name="name"
                            class="form-control"
                            placeholder="Enter Sub Title"
                            value="{{ old('name') }}"
                        >

                        @error('name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    

                    {{-- description --}}
                    <div class="form-group">
                        <label class="form-label">
                            Description
                        </label>

                        <textarea 
                            name="description"
                            class="form-control"
                            rows="4"
                            placeholder="Enter homehero description">{{ old('description') }}</textarea>


                        @error('description')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror

                    </div>


                   


                    {{-- service_image --}}
                    <div class="form-group">
                        <label class="form-label">
                            Services Image
                        </label>

                        <input 
                            type="file"
                            name="service_image"
                            class="form-control"
                        >

                        @error('service_image')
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
                        Save Services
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