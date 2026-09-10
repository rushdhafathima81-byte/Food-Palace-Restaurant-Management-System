@extends('dashboard.layouts.app')

@section('content')

<div class="row">


<div class="col-sm-12">

    <div class="card">

        {{-- Header --}}
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap">

            <div class="header-title">
                <h4 class="card-title mb-0">
                    <i class="fa-solid fa-comments me-2 text-primary"></i>
                    Testimonials
                </h4>

                <small class="text-muted">
                    Manage customer testimonials and reviews
                </small>
            </div>

            <div>
                <a
                    href="{{ url('/testimonial/create') }}"
                    class="btn btn-primary btn-sm d-flex align-items-center gap-2 mt-lg-0 mt-3"
                >
                    <i class="fa-solid fa-plus"></i>
                    Create
                </a>
            </div>

        </div>


        {{-- Body --}}
        <div class="card-body">

            <div class="row g-4">

                @forelse($testimonial as $test)

                    {{-- Testimonial Card --}}
                    <div class="col-12 col-md-6 col-xl-4">

                        <div class="card border shadow-sm h-100">

                            {{-- Image + Customer --}}
                            <div class="card-body">

                                <div class="d-flex align-items-center mb-3">

                                    {{-- Customer Image --}}
                                    <div class="me-3">

                                        @if($test->image)

                                            <img
                                                src="{{ asset('images/' . $test->image) }}"
                                                alt="{{ $test->customer_name }}"
                                                class="rounded-circle"
                                                style="
                                                    width:65px;
                                                    height:65px;
                                                    object-fit:cover;
                                                "
                                            >

                                        @else

                                            <div
                                                class="rounded-circle bg-light d-flex align-items-center justify-content-center"
                                                style="
                                                    width:65px;
                                                    height:65px;
                                                "
                                            >
                                                <i class="fa-solid fa-user text-muted fs-4"></i>
                                            </div>

                                        @endif

                                    </div>


                                    {{-- Customer Details --}}
                                    <div class="flex-grow-1">

                                        <h5 class="fw-bold mb-1">
                                            {{ $test->customer_name }}
                                        </h5>

                                        <div class="text-muted small">
                                            <i class="fa-solid fa-location-dot me-1 text-primary"></i>
                                            {{ $test->location }}
                                        </div>

                                    </div>


                                    {{-- Status --}}
                                    <div>

                                        @if($test->status == 1)

                                            <span class="badge bg-success">
                                                Active
                                            </span>

                                        @else

                                            <span class="badge bg-danger">
                                                Inactive
                                            </span>

                                        @endif

                                    </div>

                                </div>


                                {{-- Rating --}}
                                <div class="mb-3">

                                    <span class="text-warning">

                                        @for($i = 1; $i <= 5; $i++)

                                            @if($i <= $test->rating)

                                                <i class="fa-solid fa-star"></i>

                                            @else

                                                <i class="fa-regular fa-star"></i>

                                            @endif

                                        @endfor

                                    </span>

                                    <span class="text-muted small ms-2">
                                        {{ $test->rating }}/5
                                    </span>

                                </div>


                                {{-- Review --}}
                                <div
                                    class="bg-light rounded p-3 mb-3"
                                    style="min-height:100px;"
                                >

                                    <i class="fa-solid fa-quote-left text-primary mb-2"></i>

                                    <p class="text-muted small mb-0">
                                        {{ $test->review }}
                                    </p>

                                </div>


                                {{-- Created Date --}}
                                <div class="d-flex align-items-center text-muted small mb-3">

                                    <i class="fa-regular fa-calendar me-2"></i>

                                    @if($test->created_at)
                                        {{ $test->created_at->format('Y-m-d') }}
                                    @else
                                        —
                                    @endif

                                </div>


                                {{-- Actions --}}
                                <div class="d-flex gap-2 pt-3 border-top">

                                    {{-- Edit --}}
                                    <a
                                        href="{{ route('testimonial.edit', $test->id) }}"
                                        class="btn btn-outline-primary btn-sm flex-grow-1"
                                    >
                                        <i class="fa-solid fa-pen-to-square me-1"></i>
                                        Edit
                                    </a>


                                    {{-- Delete --}}
                                    <form
                                        action="{{ route('testimonial.destroy', $test->id) }}"
                                        method="POST"
                                        class="flex-grow-1 delete-form"
                                    >

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn btn-outline-danger btn-sm w-100"
                                            onclick="return confirm('Are you sure you want to delete this testimonial?')"
                                        >
                                            <i class="fa-solid fa-trash me-1"></i>
                                            Delete
                                        </button>

                                    </form>

                                </div>

                            </div>

                        </div>

                    </div>

                @empty

                    {{-- Empty State --}}
                    <div class="col-12">

                        <div class="text-center py-5">

                            <div
                                class="d-flex align-items-center justify-content-center rounded-circle bg-light mx-auto mb-3"
                                style="width:80px;height:80px;"
                            >
                                <i class="fa-solid fa-comments text-muted fs-2"></i>
                            </div>

                            <h5 class="fw-bold">
                                No Testimonials Found
                            </h5>

                            <p class="text-muted small mb-3">
                                There are no customer testimonials available.
                            </p>

                            <a
                                href="{{ url('/testimonial/create') }}"
                                class="btn btn-primary btn-sm"
                            >
                                <i class="fa-solid fa-plus me-1"></i>
                                Create Testimonial
                            </a>

                        </div>

                    </div>

                @endforelse

            </div>

        </div>

    </div>

</div>


</div>

@endsection
