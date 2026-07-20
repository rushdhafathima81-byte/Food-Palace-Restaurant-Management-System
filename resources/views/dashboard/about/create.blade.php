@extends('dashboard.layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-sm-12 col-lg-8">

        <div class="card">

            <div class="card-header d-flex justify-content-between">
                <div class="header-title">
                    <h4 class="card-title">Add AboutPage</h4>
                </div>
            </div>

            <div class="card-body">

                <form action="{{ route('about.store') }}" method="POST" enctype="multipart/form-data">

                    @csrf

                    {{-- name1 --}}
                    <div class="form-group">
                        <label class="form-label">
                           Name1
                        </label>

                        <input 
                            type="text" 
                            name="name1"
                            class="form-control"
                            placeholder="Enter Name"
                            value="{{ old('name1') }}"
                        >

                        @error('name1')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                     {{-- name2 --}}
                    <div class="form-group">
                        <label class="form-label">
                           Name 2
                        </label>

                        <input 
                            type="text" 
                            name="name2"
                            class="form-control"
                            placeholder="Enter Title Line 1"
                            value="{{ old('name2') }}"
                        >

                        @error('name2')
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