
@extends('dashboard.layouts.app')

@section('content')

<div class="container-fluid py-4">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="mb-1">
                Restaurant Tables & QR Codes
            </h2>

            <p class="text-muted mb-0">
                Manage restaurant tables and their QR codes
            </p>
        </div>


        {{-- Create Button --}}
        <a href="{{ route('admin.tables.create') }}"
           class="btn btn-primary">

            + Create Table

        </a>

    </div>


    {{-- Success Message --}}
    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show">

            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

    @endif


    {{-- Error Message --}}
    @if(session('error'))

        <div class="alert alert-danger alert-dismissible fade show">

            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

    @endif


    {{-- Tables --}}
    <div class="row g-4">

        @forelse($tables as $table)

            @php

                $url = rtrim(config('app.url'), '/')
                    . '/dine-in/table/'
                    . urlencode($table->table_number);

            @endphp


            {{-- Table Card --}}
            <div class="col-xl-3 col-lg-4 col-md-6">

                <div class="card h-100 shadow-sm border-0">

                    <div class="card-body text-center">


                        {{-- Table Number --}}
                        <h4 class="mb-3">

                            Table {{ $table->table_number }}

                        </h4>


                        {{-- QR Code --}}
                        <div class="mb-3">

                            {!! QrCode::size(160)->generate($url) !!}

                        </div>


                        {{-- QR URL --}}
                        <p class="text-muted small"
                           style="word-break: break-all;">

                            {{ $url }}

                        </p>


                        {{-- Status --}}
                        <div class="mb-3">

                            @if($table->status === 'available')

                                <span class="badge bg-success px-3 py-2">

                                    Available

                                </span>

                            @elseif($table->status === 'occupied')

                                <span class="badge bg-danger px-3 py-2">

                                    Occupied

                                </span>

                            @else

                                <span class="badge bg-secondary px-3 py-2">

                                    {{ ucfirst($table->status) }}

                                </span>

                            @endif

                        </div>


                        {{-- Action Buttons --}}
                        <div class="d-flex justify-content-center flex-wrap gap-2">


                            {{-- Download QR --}}
                            <a href="{{ route('admin.tables.qr.download', $table->id) }}"
                               class="btn btn-outline-primary btn-sm">

                                Download QR

                            </a>


                            {{-- Edit --}}
                            <a href="{{ route('admin.tables.edit', $table->id) }}"
                               class="btn btn-outline-warning btn-sm">

                                Edit

                            </a>


                            {{-- Delete --}}
                            <form action="{{ route('admin.tables.destroy', $table->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete Table {{ $table->table_number }}?');">

                                @csrf

                                @method('DELETE')


                                <button type="submit"
                                        class="btn btn-outline-danger btn-sm">

                                    Delete

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            </div>


        @empty

            {{-- No Tables --}}
            <div class="col-12">

                <div class="card shadow-sm border-0">

                    <div class="card-body text-center py-5">

                        <h5>
                            No Tables Found
                        </h5>

                        <p class="text-muted">
                            Create your first restaurant table.
                        </p>


                        <a href="{{ route('admin.tables.create') }}"
                           class="btn btn-primary">

                            + Create Table

                        </a>

                    </div>

                </div>

            </div>

        @endforelse

    </div>

</div>

@endsection

