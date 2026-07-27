@extends('dashboard.layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-sm-12 col-lg-8">

        <div class="card">

            <div class="card-header d-flex justify-content-between">
                <div class="header-title">
                    <h4 class="card-title">Add Menu Hero</h4>
                </div>
            </div>

            <div class="card-body">

                <form action="{{ route('menuhero.store') }}" method="POST" enctype="multipart/form-data">

                    @csrf

                    {{-- Menu Hero Name --}}
                    <div class="form-group">
                        <label class="form-label">
                            Menu Hero Name
                        </label>

                        <input 
                            type="text" 
                            name="sub_title"
                            class="form-control"
                            placeholder="Enter menu hero sub title"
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


                    {{-- Menu Hero Image --}}
                    <div class="form-group">
                        <label class="form-label">
                            Menu Hero Image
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


                    {{-- Description --}}
                    <div class="form-group">
                        <label class="form-label">
                            Description
                        </label>

                        <textarea 
                            name="description"
                            class="form-control"
                            rows="4"
                            placeholder="Enter menu hero description">{{ old('description') }}</textarea>


                        @error('description')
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
                        Save menu hero
                    </button>


                    <a href="{{ route('menuhero.list') }}" 
                       class="btn btn-danger">
                        Cancel
                    </a>


                </form>

            </div>

        </div>

    </div>
</div>


@endsection