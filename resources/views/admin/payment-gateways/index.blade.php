@extends('dashboard.layouts.app')

@section('content')

<div class="max-w-2xl mx-auto py-8">

    <h2 class="text-2xl font-extrabold mb-6">
        Payment Gateways
    </h2>


    {{-- Table Numbers --}}
    <div class="bg-white border border-gray-200 rounded-lg p-5 mb-6">

        <h3 class="text-lg font-bold mb-4">
            Restaurant Tables
        </h3>

        <div class="flex flex-wrap gap-3">

            @forelse($tables as $table)

                <div class="px-4 py-2 rounded-lg bg-blue-100 text-blue-700 font-semibold">
                    Table {{ $table->table_number }}
                </div>

            @empty

                <p class="text-gray-500">
                    No tables available.
                </p>

            @endforelse

        </div>

    </div>


    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-2 rounded-md mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 text-red-700 px-4 py-2 rounded-md mb-4">
            {{ session('error') }}
        </div>
    @endif


    {{-- Payment Gateways --}}
    <div class="space-y-4">

        @foreach($gateways as $slug => $setting)

            <div class="flex items-center justify-between border border-gray-200 rounded-lg p-4">

                <div>

                    <p class="font-bold">
                        {{ ucfirst($slug) }}
                    </p>

                    <p class="text-sm text-gray-500">
                        {{ $setting->isReadyToShow()
                            ? 'Live on website'
                            : ($setting->is_enabled
                                ? 'Enabled, but credentials incomplete'
                                : 'Hidden from customers') }}
                    </p>

                    @if(! $setting->isReadyToShow() && ! $setting->is_enabled)

                        <p class="text-xs text-red-400 mt-1">
                            &#9888; Credentials are incomplete. Please add the credentials first.
                        </p>

                    @endif

                </div>


                <div class="flex items-center gap-3">

                    <a
                        href="{{ route('admin.payment-gateways.edit', $slug) }}"
                        class="btn btn-primary btn-sm"
                    >
                        Edit
                    </a>


                    <form
                        action="{{ route('admin.payment-gateways.toggle', $slug) }}"
                        method="POST"
                    >

                        @csrf

                        <button
                            type="submit"
                            class="relative inline-flex h-7 w-14 items-center rounded-full transition
                            {{ $setting->is_enabled ? 'bg-orange-500' : 'bg-gray-300' }}"
                        >

                            <span
                                class="inline-block h-5 w-5 transform rounded-full bg-white transition
                                {{ $setting->is_enabled ? 'translate-x-8' : 'translate-x-1' }}"
                            >
                            </span>

                        </button>

                    </form>

                </div>

            </div>

        @endforeach

    </div>

</div>

@endsection