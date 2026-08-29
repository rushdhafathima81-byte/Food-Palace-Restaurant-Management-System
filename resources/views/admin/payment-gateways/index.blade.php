@extends('dashboard.layouts.app')

@section('content')

<div class="max-w-2xl mx-auto py-8">

    <h2 class="text-2xl font-extrabold mb-6">
        Payment Gateways
    </h2>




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