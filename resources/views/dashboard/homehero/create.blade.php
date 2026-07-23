@extends('dashboard.layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-sm-12 col-lg-8">

        <div class="card">

            <div class="card-header d-flex justify-content-between">
                <div class="header-title">
                    <h4 class="card-title">Add HomeheroSection</h4>
                </div>
            </div>

            <div class="card-body">

                <form action="{{ route('homehero.store') }}" method="POST" enctype="multipart/form-data">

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

                        @error('sub_title')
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

                        @error('title_line_1')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                     {{-- title_line_2 --}}
                    <div class="form-group">
                        <label class="form-label">
                           Title Line 2
                        </label>

                        <input 
                            type="text" 
                            name="title_line_2"
                            class="form-control"
                            placeholder="Enter Title Line 1"
                            value="{{ old('title_line_2') }}"
                        >

                        @error('title_line_2')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                     {{-- title_line_3 --}}
                    <div class="form-group">
                        <label class="form-label">
                           Title Line 3
                        </label>

                        <input 
                            type="text" 
                            name="title_line_3"
                            class="form-control"
                            placeholder="Enter Title Line 3"
                            value="{{ old('title_line_3') }}"
                        >

                        @error('title_line_3')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                     {{-- title_line_4 --}}
                    <div class="form-group">
                        <label class="form-label">
                           Title Line 4
                        </label>

                        <input 
                            type="text" 
                            name="title_line_4"
                            class="form-control"
                            placeholder="Enter Title Line 1"
                            value="{{ old('title_line_4') }}"
                        >

                        @error('title_line_4')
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

                     {{-- button_text --}}
                    <div class="form-group">
                        <label class="form-label">
                           Button Text
                        </label>

                        <input 
                            type="text" 
                            name="button_text"
                            class="form-control"
                            placeholder="Enter Button Text"
                            value="{{ old('button_text') }}"
                        >

                        @error('name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- button_link --}}
                    <div class="form-group">
                        <label class="form-label">
                            Button Link
                        </label>

                        <input 
                            type="url" 
                            name="button_link"
                            class="form-control"
                            placeholder=""
                            value="{{ old('button_link') }}"
                        >

                        @error('button_link')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>


                    {{-- hero_image --}}
                    <div class="form-group">
                        <label class="form-label">
                            Hero Image
                        </label>

                        <input 
                            type="file"
                            name="hero_image"
                            class="form-control"
                        >

                        @error('hero_image')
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