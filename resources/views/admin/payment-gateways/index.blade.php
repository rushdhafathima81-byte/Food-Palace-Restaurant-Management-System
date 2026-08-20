@extends('dashboard.layouts.app')
@section('content')

<div class="max-w-2xl mx-auto py-8">

    <h2 class="text-2xl font-extrabold mb-6">Payment Gateways</h2>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-2 rounded-md mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="space-y-4">

        @foreach($gateways as $gateway)
        <div class="flex items-center justify-between border border-gray-200 rounded-lg p-4">

            <div>
                <p class="font-bold">{{ $gateway->name }}</p>
                <p class="text-sm text-gray-500">
                    {{ $gateway->is_enabled ? 'Currently visible to customers' : 'Hidden from customers' }}
                </p>
            </div>

            <form action="{{ route('admin.payment-gateways.toggle', $gateway->id) }}" method="POST">
                @csrf
                <button type="submit"
                    class="relative inline-flex h-7 w-14 items-center rounded-full transition
                    {{ $gateway->is_enabled ? 'bg-orange-500' : 'bg-gray-300' }}">
                    <span class="inline-block h-5 w-5 transform rounded-full bg-white transition
                        {{ $gateway->is_enabled ? 'translate-x-8' : 'translate-x-1' }}">
                    </span>
                </button>
            </form>

        </div>
        @endforeach

    </div>

</div>

@endsection