@extends('dashboard.layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-sm-12 col-lg-8">

        <div class="card">

            <div class="card-header d-flex justify-content-between">
                <div class="header-title">
                    <h4 class="card-title">Edit Menu Item</h4>
                </div>
            </div>

            <div class="card-body">

                <form action="{{ route('menuitem.update', $menuitem->id) }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    {{-- Menu Item Name --}}
                    <div class="form-group mb-3">
                        <label class="form-label">Menu Item Name</label>

                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            placeholder="Enter menu item name"
                            value="{{ old('name', $menuitem->name) }}">

                        @error('name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Price --}}
                    <div class="form-group mb-3">
                        <label class="form-label">Price</label>

                        <input
                            type="number"
                            step="0.01"
                            name="price"
                            class="form-control"
                            placeholder="Enter price"
                            value="{{ old('price', $menuitem->price) }}">

                        @error('price')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Category --}}
                    <div class="form-group mb-3">
                        <label class="form-label">Category</label>

                        <select name="category_id" class="form-control">

                            <option value="">Select Category</option>

                            @foreach($categories as $category)

                                <option value="{{ $category->id }}"
                                    {{ old('category_id', $menuitem->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>

                            @endforeach

                        </select>

                        @error('category_id')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Current Image --}}
                    <div class="form-group mb-3">

                        <label class="form-label">Current Image</label>

                        <br>

                        @if($menuitem->image)

                            <img src="{{ asset('dumy/'.$menuitem->image) }}"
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
                            name="image"
                            class="form-control">

                        <small class="text-muted">
                            Leave empty if you don't want to change the image.
                        </small>

                        @error('image')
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
                            placeholder="Enter description">{{ old('description', $menuitem->description) }}</textarea>

                        @error('description')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror

                    </div>

                    <div class="mb-3">
                        <label class="form-label">Show on Home Page</label>

                        <div class="form-check">
                            <input
                                class="form-check-input"
                                type="checkbox"
                                name="is_featured"
                                id="is_featured"
                                value="1"
                                {{ $menuitem->is_featured ? 'checked' : '' }}>

                            <label class="form-check-label" for="is_featured">
                                Show this item in "Our Delicious Items"
                            </label>
                        </div>
                    </div>

                    {{-- Status --}}
                    <div class="form-group mb-4">

                        <label class="form-label">Status</label>

                        <select name="status" class="form-control">

                            <option value="1"
                                {{ old('status', $menuitem->status) == 1 ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="0"
                                {{ old('status', $menuitem->status) == 0 ? 'selected' : '' }}>
                                Inactive
                            </option>

                        </select>

                    </div>

                    <button type="submit" class="btn btn-primary">
                        Update Menu Item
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