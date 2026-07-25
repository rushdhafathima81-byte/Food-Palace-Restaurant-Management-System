@extends('dashboard.layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-sm-12 col-lg-8">

        <div class="card">

            <div class="card-header d-flex justify-content-between">
                <div class="header-title">
                    <h4 class="card-title">Add MenuheroSection</h4>
                </div>
            </div>

            <div class="card-body">

                <form action="{{ route('menuhero.store') }}" method="POST" enctype="multipart/form-data">

                    @csrf

                    {{-- sub_title --}}
                    <div class="form-group">
                        <label class="form-label">
                           Sub Title
                        </label>

                        <input 
                            type="text" 
                            name="sub_title"
                            class="form-control"
                            placeholder="Enter Sub Title"
                            value="{{ old('sub_title') }}"
                        >

                        @error('name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                     {{-- title_line_1 --}}
                    <div class="form-group">
                        <label class="form-label">
                           Title Line 1
                        </label>

                        <input 
                            type="text" 
                            name="title_line_1"
                            class="form-control"
                            placeholder="Enter Title Line 1"
                            value="{{ old('title_line_1') }}"
                        >

                        @error('name')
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
                            placeholder="Enter homehero description">{{ old('description') }}</textarea>


                        @error('description')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror

                    </div>                    

                    
                    {{-- menuhero_image --}}
                    <div class="form-group">
                        <label class="form-label">
                            Menuhero Image
                        </label>

                        <input 
                            type="file"
                            name="menuhero_image"
                            class="form-control"
                        >

                        @error('menuhero_image')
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
                        Save Menuhero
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