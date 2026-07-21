@extends('dashboard.layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-sm-12 col-lg-8">

        <div class="card">

            <div class="card-header d-flex justify-content-between">
                <div class="header-title">
                    <h4 class="card-title">Add Special Offer</h4>
                </div>
            </div>

            <div class="card-body">

                <form action="{{ route('specialoffers.store') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    {{-- Title --}}
                    <div class="form-group mb-3">
                        <label class="form-label">Offer Title</label>

                        <input
                            type="text"
                            name="title"
                            class="form-control"
                            placeholder="Enter offer title"
                            value="{{ old('title') }}">

                        @error('title')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Image --}}
                    <div class="form-group mb-3">
                        <label class="form-label">Offer Image</label>

                        <input
                            type="file"
                            name="image"
                            class="form-control">

                        @error('image')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div class="form-group mb-3">
                        <label class="form-label">Description</label>

                        <textarea
                            name="description"
                            rows="4"
                            class="form-control"
                            placeholder="Enter offer description">{{ old('description') }}</textarea>

                        @error('description')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Discount Type --}}
                    <div class="form-group mb-3">
                        <label class="form-label">Discount Type</label>

                        <select name="discount_type" class="form-control">

                            <option value="">Select Discount Type</option>

                            <option value="percentage"
                                {{ old('discount_type') == 'percentage' ? 'selected' : '' }}>
                                Percentage
                            </option>

                            <option value="fixed_amount"
                                {{ old('discount_type') == 'fixed_amount' ? 'selected' : '' }}>
                                Fixed Amount
                            </option>

                        </select>

                        @error('discount_type')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Discount Value --}}
                    <div class="form-group mb-3">
                        <label class="form-label">Discount Value</label>

                        <input
                            type="number"
                            step="0.01"
                            name="discount_value"
                            class="form-control"
                            placeholder="Enter discount value"
                            value="{{ old('discount_value') }}">

                        @error('discount_value')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Categories --}}
                    <div class="form-group mb-3">
                        <label class="form-label">Applicable Categories</label>

                        <select
                            name="categories[]"
                            class="form-control"
                            multiple>

                            @foreach($categories as $category)

                                <option value="{{ $category->id }}">
                                    {{ $category->name }}
                                </option>

                            @endforeach

                        </select>

                        <small class="text-muted">
                            Hold Ctrl to select multiple categories.
                        </small>

                    </div>

                    {{-- Menu Items --}}
                    <div class="form-group mb-3">
                        <label class="form-label">Applicable Menu Items</label>

                        <select
                            name="menu_items[]"
                            class="form-control"
                            multiple>

                            @foreach($menuitems as $item)

                                <option value="{{ $item->id }}">
                                    {{ $item->name }}
                                </option>

                            @endforeach

                        </select>

                        <small class="text-muted">
                            Hold Ctrl to select multiple menu items.
                        </small>

                    </div>

                    {{-- Start Date --}}
                    <div class="form-group mb-3">
                        <label class="form-label">Start Date</label>

                        <input
                            type="date"
                            name="start_date"
                            class="form-control"
                            value="{{ old('start_date') }}">

                        @error('start_date')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- End Date --}}
                    <div class="form-group mb-3">
                        <label class="form-label">End Date</label>

                        <input
                            type="date"
                            name="end_date"
                            class="form-control"
                            value="{{ old('end_date') }}">

                        @error('end_date')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Status --}}
                    <div class="form-group mb-4">
                        <label class="form-label">Status</label>

                        <select name="status" class="form-control">

                            <option value="active">Active</option>

                            <option value="inactive">Inactive</option>

                        </select>

                        @error('status')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Save Offer
                    </button>

                    <a href="{{ route('specialoffers.list') }}"
                       class="btn btn-danger">
                        Cancel
                    </a>

                </form>

            </div>

        </div>

    </div>
</div>

@endsection