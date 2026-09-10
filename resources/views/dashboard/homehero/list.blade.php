
@extends('dashboard.layouts.app')

@section('content')

<div class="row">

    <div class="col-sm-12">

        <div class="card">

            {{-- =========================
                 Card Header
            ========================= --}}
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">

                <div class="header-title">

                    <h4 class="card-title mb-0">
                        <i class="fa-solid fa-house me-2 text-primary"></i>
                        Home Hero Management
                    </h4>

                </div>

                <a href="{{ url('/homehero/create') }}"
                   class="btn btn-primary btn-sm d-flex align-items-center gap-2">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="16"
                         height="16"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>

                    </svg>

                    Create New

                </a>

            </div>


            {{-- =========================
                 Card Body
            ========================= --}}
            <div class="card-body p-4">

                @forelse($herosections as $hero)

                {{-- =========================
                     Hero Card
                ========================= --}}
                <div class="card border border-light shadow-sm mb-4">

                    <div class="card-body p-0">

                        <div class="row g-0">


                            {{-- =========================
                                 Image
                            ========================= --}}
                            <div class="col-md-2 d-flex align-items-center
                                        justify-content-center p-3 bg-light
                                        border-end">

                                @if($hero->hero_image)

                                    <img
                                        src="{{ asset('images/' . $hero->hero_image) }}"
                                        alt="Hero Image"
                                        class="rounded"
                                        style="width:120px;
                                               height:100px;
                                               object-fit:cover;">

                                @else

                                    <div class="text-center text-muted">

                                        <i class="fa-solid fa-image fa-2x mb-2"></i>

                                        <div class="small">
                                            No Image
                                        </div>

                                    </div>

                                @endif

                            </div>


                            {{-- =========================
                                 Hero Details
                            ========================= --}}
                            <div class="col-md-8 p-4">


                                {{-- Title + Status --}}
                                <div class="d-flex align-items-center
                                            gap-2 mb-3 flex-wrap">

                                    <h5 class="fw-bold mb-0">

                                        {{ $hero->title_line_1 }}

                                    </h5>


                                    @if($hero->title_line_2)

                                        <span class="text-muted fw-normal">

                                            / {{ $hero->title_line_2 }}

                                        </span>

                                    @endif


                                    @if($hero->status == 1)

                                        <span class="badge bg-success ms-1">
                                            Active
                                        </span>

                                    @else

                                        <span class="badge bg-danger ms-1">
                                            Inactive
                                        </span>

                                    @endif

                                </div>


                                {{-- Subtitle --}}
                                @if($hero->sub_title)

                                    <p class="fw-semibold text-primary mb-2">

                                        {{ $hero->sub_title }}

                                    </p>

                                @endif


                                {{-- Description --}}
                                <p class="text-muted small mb-3">

                                    {{ Str::limit($hero->description, 180) }}

                                </p>


                                {{-- =========================
                                     Meta Information
                                ========================= --}}
                                <div class="row g-3">


                                    {{-- Name 1 --}}
                                    <div class="col-sm-6">

                                        <div class="d-flex align-items-center gap-2">

                                            <i class="fa-solid fa-heading
                                                      text-primary"></i>

                                            <div>

                                                <span class="fw-semibold small">
                                                    Name 1:
                                                </span>

                                                <span class="text-muted small">
                                                    {{ $hero->title_line_1 ?? '—' }}
                                                </span>

                                            </div>

                                        </div>

                                    </div>


                                    {{-- Name 2 --}}
                                    <div class="col-sm-6">

                                        <div class="d-flex align-items-center gap-2">

                                            <i class="fa-solid fa-heading
                                                      text-warning"></i>

                                            <div>

                                                <span class="fw-semibold small">
                                                    Name 2:
                                                </span>

                                                <span class="text-muted small">
                                                    {{ $hero->title_line_2 ?? '—' }}
                                                </span>

                                            </div>

                                        </div>

                                    </div>


                                    {{-- Name 3 --}}
                                    <div class="col-sm-6">

                                        <div class="d-flex align-items-center gap-2">

                                            <i class="fa-solid fa-heading
                                                      text-info"></i>

                                            <div>

                                                <span class="fw-semibold small">
                                                    Name 3:
                                                </span>

                                                <span class="text-muted small">
                                                    {{ $hero->title_line_3 ?? '—' }}
                                                </span>

                                            </div>

                                        </div>

                                    </div>


                                    {{-- Name 4 --}}
                                    <div class="col-sm-6">

                                        <div class="d-flex align-items-center gap-2">

                                            <i class="fa-solid fa-heading
                                                      text-success"></i>

                                            <div>

                                                <span class="fw-semibold small">
                                                    Name 4:
                                                </span>

                                                <span class="text-muted small">
                                                    {{ $hero->title_line_4 ?? '—' }}
                                                </span>

                                            </div>

                                        </div>

                                    </div>


                                    {{-- Button Text --}}
                                    <div class="col-sm-6">

                                        <div class="d-flex align-items-center gap-2">

                                            <i class="fa-solid fa-link
                                                      text-primary"></i>

                                            <div>

                                                <span class="fw-semibold small">
                                                    Button:
                                                </span>

                                                <span class="text-muted small">
                                                    {{ $hero->button_text ?? '—' }}
                                                </span>

                                            </div>

                                        </div>

                                    </div>


                                    {{-- Created Date --}}
                                    <div class="col-sm-6">

                                        <div class="d-flex align-items-center gap-2">

                                            <i class="fa-solid fa-calendar
                                                      text-secondary"></i>

                                            <div>

                                                <span class="fw-semibold small">
                                                    Created:
                                                </span>

                                                <span class="text-muted small">

                                                    {{ $hero->created_at
                                                        ? $hero->created_at->format('Y-m-d')
                                                        : '—' }}

                                                </span>

                                            </div>

                                        </div>

                                    </div>


                                    {{-- Button Link --}}
                                    <div class="col-sm-6">

                                        <div class="d-flex align-items-center gap-2">

                                            <i class="fa-solid fa-arrow-up-right-from-square
                                                      text-warning"></i>

                                            <div class="text-truncate">

                                                <span class="fw-semibold small">
                                                    Link:
                                                </span>

                                                <span class="text-muted small">

                                                    {{ Str::limit(
                                                        $hero->button_link ?? '—',
                                                        40
                                                    ) }}

                                                </span>

                                            </div>

                                        </div>

                                    </div>


                                    {{-- Status --}}
                                    <div class="col-sm-6">

                                        <div class="d-flex align-items-center gap-2">

                                            <i class="fa-solid fa-circle-dot
                                                {{ $hero->status == 1
                                                    ? 'text-success'
                                                    : 'text-danger' }}">
                                            </i>

                                            <div>

                                                <span class="fw-semibold small">
                                                    Status:
                                                </span>

                                                <span class="text-muted small">

                                                    {{ $hero->status == 1
                                                        ? 'Active'
                                                        : 'Inactive' }}

                                                </span>

                                            </div>

                                        </div>

                                    </div>


                                </div>

                            </div>


                            {{-- =========================
                                 Actions
                            ========================= --}}
                            <div class="col-md-2 d-flex flex-column
                                        align-items-center justify-content-center
                                        gap-3 p-3 border-start bg-light">


                                {{-- Edit --}}
                                <a href="{{ route('homehero.edit', $hero->id) }}"
                                   class="btn btn-sm btn-outline-primary
                                          d-flex align-items-center gap-1
                                          w-100 justify-content-center">

                                    <svg width="16"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         xmlns="http://www.w3.org/2000/svg">

                                        <path
                                            d="M11.4925 2.78906H7.75349C4.67849
                                               2.78906 2.75049 4.96606 2.75049
                                               8.04806V16.3621C2.75049 19.4441
                                               4.66949 21.6211 7.75349
                                               21.6211H16.5775C19.6625
                                               21.6211 21.5815 19.4441
                                               21.5815 16.3621V12.3341"
                                            stroke="currentColor"
                                            stroke-width="1.5"/>

                                        <path
                                            fill-rule="evenodd"
                                            clip-rule="evenodd"
                                            d="M8.82812 10.921L16.3011
                                               3.44799C17.2321 2.51799
                                               18.7411 2.51799 19.6721
                                               3.44799L20.8891 4.66499
                                               C21.8201 5.59599 21.8201
                                               7.10599 20.8891 8.03599
                                               L13.3801 15.545C12.9731
                                               15.952 12.4211 16.181
                                               11.8451 16.181H8.09912
                                               L8.19312 12.401C8.20712
                                               11.845 8.43412 11.315
                                               8.82812 10.921Z"
                                            stroke="currentColor"
                                            stroke-width="1.5"/>

                                    </svg>

                                    Edit

                                </a>


                                {{-- Delete --}}
                                <form
                                    action="{{ route('homehero.destroy', $hero->id) }}"
                                    method="POST"
                                    class="d-inline w-100">

                                    @csrf

                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn btn-sm btn-outline-danger
                                               d-flex align-items-center gap-1
                                               w-100 justify-content-center"
                                        onclick="return confirm(
                                            'Delete this home hero item?'
                                        )">

                                        <svg width="16"
                                             viewBox="0 0 24 24"
                                             fill="none"
                                             xmlns="http://www.w3.org/2000/svg">

                                            <path
                                                d="M19.3248 9.46826C19.3248
                                                   9.46826 18.7818 16.2033
                                                   18.4668 19.0403C18.3168
                                                   20.3953 17.4798 21.1893
                                                   16.1088 21.2143C13.4998
                                                   21.2613 10.8878 21.2643
                                                   8.27979 21.2093C6.96079
                                                   21.1823 6.13779 20.3783
                                                   5.99079 19.0473C5.67379
                                                   16.1853 5.13379 9.46826
                                                   5.13379 9.46826"
                                                stroke="currentColor"
                                                stroke-width="1.5"/>

                                            <path
                                                d="M20.708 6.23975H3.75"
                                                stroke="currentColor"
                                                stroke-width="1.5"/>

                                            <path
                                                d="M17.4406 6.23973C16.6556
                                                   6.23973 15.9796 5.68473
                                                   15.8256 4.91573L15.5826
                                                   3.69973C15.4326 3.13873
                                                   14.9246 2.75073 14.3456
                                                   2.75073H10.1126C9.53358
                                                   2.75073 9.02558 3.13873
                                                   8.87558 3.69973L8.63258
                                                   4.91573C8.47858 5.68473
                                                   7.80258 6.23973 7.01758
                                                   6.23973"
                                                stroke="currentColor"
                                                stroke-width="1.5"/>

                                        </svg>

                                        Delete

                                    </button>

                                </form>


                            </div>

                        </div>

                    </div>

                </div>


                @empty


                {{-- =========================
                     Empty State
                ========================= --}}
                <div class="text-center py-5">

                    <i class="fa-solid fa-house fa-3x
                              text-muted mb-3"></i>

                    <h5 class="text-muted">
                        No Home Hero Items Found
                    </h5>

                    <p class="text-muted small mb-4">
                        Create your first home hero section.
                    </p>

                    <a href="{{ url('/homehero/create') }}"
                       class="btn btn-primary btn-sm">

                        + Create Now

                    </a>

                </div>


                @endforelse

            </div>

        </div>

    </div>

</div>

@endsection
