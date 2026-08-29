@extends('dashboard.layouts.app')

@section('content')

<div class="container-fluid py-4">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="mb-1">Edit Restaurant Table</h2>

            <p class="text-muted mb-0">
                Update table details and status
            </p>
        </div>

        <a href="{{ route('admin.tables.index') }}"
           class="btn btn-secondary">

            ← Back to Tables

        </a>

    </div>


    {{-- Validation Errors --}}
    @if($errors->any())

        <div class="alert alert-danger">

            <strong>Please fix the following errors:</strong>

            <ul class="mb-0 mt-2">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif


    {{-- Edit Table Card --}}
    <div class="row justify-content-center">

        <div class="col-lg-7 col-md-9">

            <div class="card shadow-sm border-0">

                <div class="card-header bg-white py-3">

                    <h5 class="mb-0">
                        Table Details
                    </h5>

                </div>


                <div class="card-body p-4">

                    {{-- Update Form --}}
                    <form action="{{ route('admin.tables.update', $table->id) }}"
                          method="POST">

                        @csrf
                        @method('PUT')


                        {{-- Table Number --}}
                        <div class="mb-4">

                            <label for="table_number"
                                   class="form-label fw-semibold">

                                Table Number

                            </label>

                            <input type="text"
                                   name="table_number"
                                   id="table_number"
                                   class="form-control @error('table_number') is-invalid @enderror"
                                   value="{{ old('table_number', $table->table_number) }}"
                                   placeholder="Enter table number"
                                   required>

                            @error('table_number')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>


                        {{-- Status --}}
                        <div class="mb-4">

                            <label for="status"
                                   class="form-label fw-semibold">

                                Status

                            </label>

                            <select name="status"
                                    id="status"
                                    class="form-select @error('status') is-invalid @enderror"
                                    required>

                                <option value="available"
                                    {{ old('status', $table->status) === 'available' ? 'selected' : '' }}>

                                    Available

                                </option>

                                <option value="occupied"
                                    {{ old('status', $table->status) === 'occupied' ? 'selected' : '' }}>

                                    Occupied

                                </option>

                            </select>

                            @error('status')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>


                        {{-- Current QR URL --}}
                        @php
                            $url = rtrim(config('app.url'), '/')
                                . '/dine-in/table/'
                                . urlencode($table->table_number);
                        @endphp

                        <div class="mb-4">

                            <label class="form-label fw-semibold">

                                QR Code URL

                            </label>

                            <div class="bg-light border rounded p-3">

                                <small class="text-muted"
                                       style="word-break: break-all;">

                                    {{ $url }}

                                </small>

                            </div>

                            <small class="text-muted">
                                The QR URL is generated automatically from the table number.
                            </small>

                        </div>


                        {{-- Buttons --}}
                        <div class="d-flex justify-content-between align-items-center">

                            <a href="{{ route('admin.tables.index') }}"
                               class="btn btn-light border">

                                Cancel

                            </a>


                            <button type="submit"
                                    class="btn btn-primary">

                                Update Table

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection

