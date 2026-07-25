@extends('dashboard.layouts.app')

@section('content')

<div class="row justify-content-center">

    <div class="col-sm-12 col-lg-8">

        <div class="card">

            <div class="card-header d-flex justify-content-between">

                <div class="header-title">
                    <h4 class="card-title">
                        Edit Combo Meal
                    </h4>
                </div>

            </div>

            <div class="card-body">

                <form action="{{ route('combomeals.update', $combomeal->id) }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    {{-- Combo Meal Name --}}
                    <div class="form-group mb-3">

                        <label class="form-label">
                            Combo Meal Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            placeholder="Enter combo meal name"
                            value="{{ old('name', $combomeal->name) }}">

                        @error('name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror

                    </div>

                    {{-- Price --}}
                    <div class="form-group mb-3">

                        <label class="form-label">
                            Price
                        </label>

                        <input
                            type="number"
                            step="0.01"
                            name="price"
                            class="form-control"
                            placeholder="Enter price"
                            value="{{ old('price', $combomeal->price) }}">

                        @error('price')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror

                    </div>

                    {{-- Menu Items --}}
                    <div class="form-group mb-3">

                        <label class="form-label">
                            Menu Items
                        </label>

                        <select
                            name="menu_items[]"
                            class="form-control"
                            multiple>

                            @foreach($menuitems as $item)

                                <option value="{{ $item->id }}"
                                    {{ $combomeal->menuItems->contains($item->id) ? 'selected' : '' }}>

                                    {{ $item->name }}

                                </option>

                            @endforeach

                        </select>

                        <small class="text-muted">
                            Hold Ctrl to select multiple menu items.
                        </small>

                        @error('menu_items')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror

                    </div>

                    {{-- Current Image --}}
                    <div class="form-group mb-3">

                        <label class="form-label">
                            Current Image
                        </label>

                        <br>

                        @if($combomeal->image)

                            <img src="{{ asset('dumy/'.$combomeal->image) }}"
                                 width="120"
                                 class="img-thumbnail">

                        @else

                            <span class="text-muted">
                                No Image
                            </span>

                        @endif

                    </div>

                    {{-- Change Image --}}
                    <div class="form-group mb-3">

                        <label class="form-label">
                            Change Image
                        </label>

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

                        <label class="form-label">
                            Description
                        </label>

                        <textarea
                            name="description"
                            rows="4"
                            class="form-control"
                            placeholder="Enter description">{{ old('description', $combomeal->description) }}</textarea>

                        @error('description')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror

                    </div>

                    {{-- Start Date --}}
                    <div class="form-group mb-3">

                        <label class="form-label">
                            Start Date
                        </label>

                        <input
                            type="date"
                            name="start_date"
                            class="form-control"
                            value="{{ old('start_date', $combomeal->start_date) }}">

                        @error('start_date')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror

                    </div>

                    {{-- End Date --}}
                    <div class="form-group mb-3">

                        <label class="form-label">
                            End Date
                        </label>

                        <input
                            type="date"
                            name="end_date"
                            class="form-control"
                            value="{{ old('end_date', $combomeal->end_date) }}">

                        @error('end_date')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror

                    </div>

                    {{-- Status --}}
                    <div class="form-group mb-4">

                        <label class="form-label">
                            Status
                        </label>

                        <select
                            name="status"
                            class="form-control">

                            <option value="active"
                                {{ old('status', $combomeal->status) == 'active' ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="inactive"
                                {{ old('status', $combomeal->status) == 'inactive' ? 'selected' : '' }}>
                                Inactive
                            </option>

                        </select>

                        @error('status')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror

                    </div>

                    <button
                        type="submit"
                        class="btn btn-primary">

                        Update Combo Meal

                    </button>

                    <a href="{{ route('combomeals.list') }}"
                       class="btn btn-danger">

                        Cancel

                    </a>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection