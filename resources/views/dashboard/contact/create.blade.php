@extends('dashboard.layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-sm-12 col-lg-8">

        <div class="card">

            <div class="card-header d-flex justify-content-between">
                <div class="header-title">
                    <h4 class="card-title">Add contactdetails</h4>
                </div>
            </div>

            <div class="card-body">

                <form action="{{ route('contact.store') }}" method="POST" enctype="multipart/form-data">

                    @csrf

                    {{-- title --}}
                    <div class="form-group">
                        <label class="form-label">
                           Title
                        </label>

                        <input 
                            type="text" 
                            name="title"
                            class="form-control"
                            placeholder="Enter Title"
                            value="{{ old('title') }}"
                        >

                        @error('title')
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
                            placeholder="Enter contact description">{{ old('description') }}</textarea>


                        @error('description')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror

                    </div>

                     

                    {{-- contact_image --}}
                    <div class="form-group">
                        <label class="form-label">
                            Contact Image
                        </label>

                        <input 
                            type="file"
                            name="contact_image"
                            class="form-control"
                        >

                        @error('contact_image')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    
                     {{-- location --}}
                    <div class="form-group">
                        <label class="form-label">
                           Contact
                        </label>

                        <input 
                            type="text" 
                            name="location"
                            class="form-control"
                            placeholder="Enter Location"
                            value="{{ old('location') }}"
                        >

                        @error('location')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                     {{-- street --}}
                    <div class="form-group">
                        <label class="form-label">
                           Street
                        </label>

                        <input 
                            type="text" 
                            name="street"
                            class="form-control"
                            placeholder="street"
                            value="{{ old('street') }}"
                        >

                        @error('street')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>


                    <div class="form-group">
                        <label class="form-label">
                            Call
                        </label>

                        <input
                            type="text"
                            name="call"
                            class="form-control"
                            placeholder="Enter Call"
                            value="{{ old('call') }}"
                        >

                        @error('call')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                     {{-- mobilenum --}}
                    <div class="form-group">
                        <label class="form-label">
                            Mobile Num
                        </label>

                        <input 
                            type="text" 
                            name="mobilenum"
                            class="form-control"
                            placeholder="Enter Mobile Num"
                            value="{{ old('mobilenum') }}"
                        >

                        @error('mobilenum')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                     {{-- email --}}
                    <div class="form-group">
                        <label class="form-label">
                           Email
                        </label>

                        <input 
                            type="text" 
                            name="email"
                            class="form-control"
                            placeholder="Enter Email"
                            value="{{ old('email') }}"
                        >

                        @error('email')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                     {{-- eadrress --}}
                    <div class="form-group">
                        <label class="form-label">
                           Eaddress
                        </label>

                        <input 
                            type="text" 
                            name="eadrress"
                            class="form-control"
                            placeholder="Enter Eaddress "
                            value="{{ old('eadrress') }}"
                        >

                        @error('eadrress')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Working Hours --}}
                    <div class="form-group">
                        <label class="form-label">
                            Working Hours
                        </label>

                        <textarea
                            name="working_hours"
                            class="form-control"
                            rows="3"
                            placeholder="Enter Working Hours">{{ old('working_hours') }}</textarea>

                        @error('working_hours')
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
                        Save Contact Details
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