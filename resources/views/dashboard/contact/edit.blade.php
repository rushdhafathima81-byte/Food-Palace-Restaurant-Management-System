@extends('dashboard.layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-sm-12 col-lg-8">

        <div class="card">

            <div class="card-header d-flex justify-content-between">
                <div class="header-title">
                    <h4 class="card-title">Edit Contact Section</h4>
                </div>
            </div>

            <div class="card-body">

                <form action="{{ route('contact.update', $contactlist->id) }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    {{-- Title --}}
                    <div class="form-group mb-3">
                        <label class="form-label">Title</label>

                        <input
                            type="text"
                            name="title"
                            class="form-control"
                            placeholder="Enter Sub Title"
                            value="{{ old('title', $contactlist->sub_title) }}">

                        @error('title')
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
                            placeholder="Enter Description">{{ old('description', $contactlist->description) }}</textarea>

                        @error('description')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>



                    {{-- Location --}}
                    <div class="form-group mb-3">
                        <label class="form-label">Location</label>

                        <input
                            type="text"
                            name="location"
                            class="form-control"
                            placeholder="Enter Title Line 1"
                            value="{{ old('location', $contactlist->location) }}">

                        @error('location')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Street --}}
                    <div class="form-group mb-3">
                        <label class="form-label">Title Line 1</label>

                        <input
                            type="text"
                            name="street"
                            class="form-control"
                            placeholder="Enter Street"
                            value="{{ old('street', $contactlist->street) }}">

                        @error('street')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Call--}}
                    <div class="form-group mb-3">
                        <label class="form-label"> Call </label>

                        <input
                            type="text"
                            name="call"
                            class="form-control"
                            placeholder="Enter Call"
                            value="{{ old('call', $contactlist->call) }}">

                        @error('call')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- mobilenum --}}
                    <div class="form-group mb-3">
                        <label class="form-label">mobilenum</label>

                        <input
                            type="text"
                            name="mobilenum"
                            class="form-control"
                            placeholder="Enter Title Line 4"
                            value="{{ old('mobilenum', $contactlist->mobilenum) }}">

                        @error('mobilenum')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                     {{-- email --}}
                    <div class="form-group mb-3">
                        <label class="form-label">email</label>

                        <input
                            type="text"
                            name="email"
                            class="form-control"
                            placeholder="Enter email"
                            value="{{ old('email', $contactlist->email) }}">

                        @error('email')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                     {{-- eadrress --}}
                    <div class="form-group mb-3">
                        <label class="form-label">eadrress</label>

                        <input
                            type="text"
                            name="eadrress"
                            class="form-control"
                            placeholder="Enter Title Line 4"
                            value="{{ old('eadrress', $contactlist->eadrress) }}">

                        @error('eadrress')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Working Hours --}}
                    <div class="form-group mb-3">
                        <label class="form-label">Working Hours</label>

                        <textarea
                            name="working_hours"
                            class="form-control"
                            rows="3"
                            placeholder="Enter Working Hours">{{ old('working_hours', $contactlist->working_hours) }}</textarea>

                        @error('working_hours')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    

                    {{-- Current Image --}}
                    <div class="form-group mb-3">
                        <label class="form-label">Current Image</label>
                        <br>

                        @if($contactlist->contact_image)
                            <img src="{{ asset('images/'.$contactlist->contact_image) }}"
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
                            name="contact_image"
                            class="form-control">

                        <small class="text-muted">
                            Leave empty if you don't want to change the image.
                        </small>

                        @error('contact_image')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    

                    {{-- Status --}}
                    <div class="form-group mb-4">
                        <label class="form-label">Status</label>

                        <select name="status" class="form-control">
                            <option value="1" {{ $contactlist->status == 1 ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="0" {{ $contactlist->status == 0 ? 'selected' : '' }}>
                                Inactive
                            </option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Update Contact Page
                    </button>

                    <a href="{{ route('contact.list') }}" class="btn btn-danger">
                        Cancel
                    </a>

                </form>

            </div>

        </div>

    </div>
</div>

@endsection