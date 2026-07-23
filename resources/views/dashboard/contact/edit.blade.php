@extends('dashboard.layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-sm-12 col-lg-8">

        <div class="card">

            <div class="card-header d-flex justify-content-between">
                <div class="header-title">
                    <h4 class="card-title">Edit Home Hero Section</h4>
                </div>
            </div>

            <div class="card-body">

                <form action="{{ route('homehero.update', $herosections->id) }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    {{-- Sub Title --}}
                    <div class="form-group mb-3">
                        <label class="form-label">Sub Title</label>

                        <input
                            type="text"
                            name="sub_title"
                            class="form-control"
                            placeholder="Enter Sub Title"
                            value="{{ old('sub_title', $herosections->sub_title) }}">

                        @error('sub_title')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Title Line 1 --}}
                    <div class="form-group mb-3">
                        <label class="form-label">Title Line 1</label>

                        <input
                            type="text"
                            name="title_line_1"
                            class="form-control"
                            placeholder="Enter Title Line 1"
                            value="{{ old('title_line_1', $herosections->title_line_1) }}">

                        @error('title_line_1')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Title Line 2 --}}
                    <div class="form-group mb-3">
                        <label class="form-label">Title Line 1</label>

                        <input
                            type="text"
                            name="title_line_2"
                            class="form-control"
                            placeholder="Enter Title Line 2"
                            value="{{ old('title_line_2', $herosections->title_line_1) }}">

                        @error('title_line_2')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Title Line 3--}}
                    <div class="form-group mb-3">
                        <label class="form-label">Title Line 3</label>

                        <input
                            type="text"
                            name="title_line_3"
                            class="form-control"
                            placeholder="Enter Title Line 3"
                            value="{{ old('title_line_3', $herosections->title_line_3) }}">

                        @error('title_line_3')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Title Line 4 --}}
                    <div class="form-group mb-3">
                        <label class="form-label">Title Line 4</label>

                        <input
                            type="text"
                            name="title_line_4"
                            class="form-control"
                            placeholder="Enter Title Line 4"
                            value="{{ old('title_line_1', $herosections->title_line_4) }}">

                        @error('title_line_4')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div class="form-group mb-3">
                        <label class="form-label">Description</label>

                        <textarea
                            name="description"
                            class="form-control"
                            rows="4"
                            placeholder="Enter Description">{{ old('description', $herosections->description) }}</textarea>

                        @error('description')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Button Text --}}
                    <div class="form-group mb-3">
                        <label class="form-label">Button Text</label>

                        <input
                            type="text"
                            name="button_text"
                            class="form-control"
                            placeholder="Enter Button Text"
                            value="{{ old('button_text', $herosections->button_text) }}">

                        @error('button_text')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Button Link --}}
                    <div class="form-group mb-3">
                        <label class="form-label">Button Link</label>

                        <input
                            type="url"
                            name="button_link"
                            class="form-control"
                            placeholder="https://example.com"
                            value="{{ old('button_link', $herosections->button_link) }}">

                        @error('button_link')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Current Image --}}
                    <div class="form-group mb-3">
                        <label class="form-label">Current Image</label>
                        <br>

                        @if($herosections->hero_image)
                            <img src="{{ asset('images/'.$herosections->hero_image) }}"
                                 width="120"
                                 class="img-thumbnail">
                        @else
                            <img src="{{ asset('images/no-image.png') }}"
                                 width="120"
                                 class="img-thumbnail">
                        @endif
                    </div>

                    {{-- Change Image --}}
                    <div class="form-group mb-3">
                        <label class="form-label">Change Image</label>

                        <input
                            type="file"
                            name="hero_image"
                            class="form-control">

                        <small class="text-muted">
                            Leave empty if you don't want to change the image.
                        </small>

                        @error('hero_image')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Status --}}
                    <div class="form-group mb-4">
                        <label class="form-label">Status</label>

                        <select name="status" class="form-control">
                            <option value="1" {{ $herosections->status == 1 ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="0" {{ $herosections->status == 0 ? 'selected' : '' }}>
                                Inactive
                            </option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Update Home Hero
                    </button>

                    <a href="{{ route('homehero.list') }}" class="btn btn-danger">
                        Cancel
                    </a>

                </form>

            </div>

        </div>

    </div>
</div>

@endsection