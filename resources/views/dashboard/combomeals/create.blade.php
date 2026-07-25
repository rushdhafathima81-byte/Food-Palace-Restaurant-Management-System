@extends('dashboard.layouts.app')

@section('content')

<div class="row justify-content-center">

    <div class="col-sm-12 col-lg-8">

        <div class="card">

            <div class="card-header d-flex justify-content-between">

                <div class="header-title">
                    <h4 class="card-title">
                        Add Combo Meal
                    </h4>
                </div>

            </div>

            <div class="card-body">

                <form action="{{ route('combomeals.store') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    {{-- Combo Name --}}
                    <div class="form-group mb-3">

                        <label class="form-label">
                            Combo Meal Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            placeholder="Enter combo meal name"
                            value="{{ old('name') }}">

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
                            value="{{ old('price') }}">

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

                                <option value="{{ $item->id }}">

                                    {{ $item->name }}

                                </option>

                            @endforeach

                        </select>

                        <small class="text-muted">

                            Hold Ctrl to select multiple menu items.

                        </small>

                    </div>


                    {{-- Image --}}
                    <div class="form-group mb-3">

                        <label class="form-label">
                            Image
                        </label>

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

                        <label class="form-label">
                            Description
                        </label>

                        <textarea
                            name="description"
                            rows="4"
                            class="form-control">{{ old('description') }}</textarea>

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
                            value="{{ old('start_date') }}">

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
                            value="{{ old('end_date') }}">

                    </div>


                    {{-- Status --}}
                    <div class="form-group mb-4">

                        <label class="form-label">
                            Status
                        </label>

                        <select
                            name="status"
                            class="form-control">

                            <option value="active">

                                Active

                            </option>

                            <option value="inactive">

                                Inactive

                            </option>

                        </select>

                    </div>


                    <button
                        type="submit"
                        class="btn btn-primary">

                        Save Combo Meal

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