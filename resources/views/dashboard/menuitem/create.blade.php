@extends('dashboard.layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-sm-12 col-lg-8">

        <div class="card">

            <div class="card-header d-flex justify-content-between">
                <div class="header-title">
                    <h4 class="card-title">Add MenuItem</h4>
                </div>
            </div>

            <div class="card-body">

                <form action="{{ route('menuitem.store') }}" method="POST" enctype="multipart/form-data">

                    @csrf

                    {{-- MenuItem Name --}}
                    <div class="form-group">
                        <label class="form-label">
                            MenuItem Name
                        </label>

                        <input 
                            type="text" 
                            name="name"
                            class="form-control"
                            placeholder="Enter menuitem name"
                            value="{{ old('name') }}"
                        >

                        @error('name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    {{-- Price --}}
                    <div class="form-group">
                        <label class="form-label">
                            Price
                        </label>

                        <input 
                            type="number"
                            step="0.01"
                            name="price"
                            class="form-control"
                            placeholder="Enter price"
                            value="{{ old('price') }}"
                        >

                        @error('price')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Category --}}
                    <div class="form-group">

                        <label class="form-label">
                            Category
                        </label>

                        <select name="category_id" class="form-control">

                            <option value="">
                                Select Category
                            </option>

                            @foreach($categories as $category)

                                <option 
                                    value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}
                                >
                                    {{ $category->name }}
                                </option>

                            @endforeach

                        </select>


                        @error('category_id')
                            <span class="text-danger">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>


                    {{-- MenuItem Image --}}
                    <div class="form-group">
                        <label class="form-label">
                            MenuItem Image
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


                    {{-- Description --}}
                    <div class="form-group">
                        <label class="form-label">
                            Description
                        </label>

                        <textarea 
                            name="description"
                            class="form-control"
                            rows="4"
                            placeholder="Enter menuitem description">{{ old('description') }}</textarea>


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
                        Save MenuItem
                    </button>


                    <a href="{{ route('menuitem.list') }}" 
                       class="btn btn-danger">
                        Cancel
                    </a>


                </form>

            </div>

        </div>

    </div>
</div>


@endsection