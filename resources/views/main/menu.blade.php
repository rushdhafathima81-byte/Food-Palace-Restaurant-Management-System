@extends('main.layouts.app')
@section('content')

<style>
.scrollbar-hide::-webkit-scrollbar {
    display: none;
}

.scrollbar-hide {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
</style>

{{-- ============================= HERO SECTION ============================= --}}
@if($menuheros)
<section class="relative w-full h-130 md:h-140 overflow-hidden">
    <img src="{{ $menuheros->getImage() }}"
         alt="Fantastic Food"
         class="absolute inset-0 w-full h-full object-cover">
    <div class="absolute inset-0 bg-black/40"></div>

    <div class="relative z-10 h-full flex flex-col justify-center px-6 md:px-16 max-w-3xl">
        <h1 class="text-white font-extrabold text-4xl md:text-6xl leading-tight mb-4">
            {{ $menuheros->sub_title }},<br class="hidden md:block"> {{ $menuheros->title_line_1 }}
        </h1>
        <p class="text-white/90 text-base md:text-lg max-w-xl">
            {{ $menuheros->description }}
        </p>
    </div>
</section>

@else

<section class="flex items-center justify-center h-96 bg-gray-100">
    <h2 class="text-center text-red-500 text-2xl font-bold">
        No records found
    </h2>
</section>

@endif

{{-- ============================= OFFERS HEADER + SEARCH + CATEGORY TABS + FILTERED MENU (all share one Alpine state) ============================= --}}
<div 
    x-data="{
        active:'All',
        offerMenu:false,
        search:'',
        menuItems:@js($menuItems),
        offers:@js($specialOffers),
        combos:@js($comboMeals),

        hasItems(){
            if(this.active=='All'){
                return (
                    this.menuItems.length > 0 ||
                    this.offers.length > 0 ||
                    this.combos.length > 0
                );
            }

            if(this.active=='Special Offers'){
                return this.offers.length > 0;
            }

            if(this.active=='Combo Meals'){
                return this.combos.length > 0;
            }

            return this.menuItems.some(item => 
                item.category.name == this.active &&
                (
                    item.name.toLowerCase().includes(this.search.toLowerCase()) ||
                    (item.description ?? '').toLowerCase().includes(this.search.toLowerCase())
                )
            );
        }
    }"
>
    <section class="py-5 bg-white">
        <div class="max-w-7xl mx-auto px-6 md:px-10 flex flex-col md:flex-row items-center justify-between gap-4 mb-6">
            <h2 class="text-2xl md:text-3xl font-extrabold text-gray-900">
                Browse Our Menu 
            </h2>

            <input
                type="text"
                x-model="search"
                placeholder="Search menu..."
                class="w-full pl-11 pr-4 py-3 rounded-full border border-gray-200 focus:outline-none focus:ring-2 focus:ring-orange-500">
        </div>

        <div class="sticky top-20 z-40 bg-orange-500 shadow-md">
            <div class="max-w-7xl mx-auto">
                <div class="overflow-x-auto scrollbar-hide">
                    <ul class="flex items-center gap-2 px-4 py-3 min-w-max">

                        <li class="flex-shrink-0">
                            <button
                                @click="active='All'"
                                :class="active=='All'
                                    ? 'bg-white text-orange-500 shadow'
                                    : 'text-white hover:bg-white/20'"
                                class="px-5 py-2 rounded-full transition duration-200">
                                All
                            </button>
                        </li>

                        <li
                            x-data="{ open:false }"
                            class="relative overflow-visible flex-shrink-0">
                            <button
                                @click="open=!open"
                                @click.outside="open=false"
                                :class="active=='Special Offers' || active=='Combo Meals'
                                    ? 'bg-white text-orange-500 shadow'
                                    : 'text-white hover:bg-white/20'"
                                class="px-5 py-2 rounded-full transition duration-200">
                                Offers ▼
                            </button>

                            <div x-show="open"
                                 x-cloak
                                 x-transition
                                 class="absolute left-0 top-full mt-2
                                    w-60
                                    bg-white
                                    rounded-xl
                                    shadow-2xl
                                    border
                                    z-[9999]">
                                <button
                                    @click="active='Special Offers';open=false"
                                    class="block w-full text-left px-5 py-3 hover:bg-orange-100 transition">
                                    Special Offers
                                </button>

                                <button
                                    @click="active='Combo Meals';open=false"
                                    class="block w-full text-left px-5 py-3 hover:bg-orange-100 transition">
                                    Combo Meals
                                </button>
                            </div>
                        </li>

                        @foreach($categories as $category)
                            <li class="flex-shrink-0">
                                <button
                                    @click="active=@js($category->name)"
                                    :class="active==@js($category->name)
                                        ? 'bg-white text-orange-500 shadow'
                                        : 'text-white hover:bg-white/20'"
                                    class="px-5 py-2 rounded-full transition duration-200">
                                    {{ $category->name }}
                                </button>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="py-10 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6 md:px-10">

            <div x-transition>
                <h2 class="text-3xl font-bold mb-8"
                    x-show="active=='All' || (!['Special Offers','Combo Meals'].includes(active))"
                    x-text="
                        active=='All' 
                        ? 'Our All Menu'
                        : active + ' Menu'
                    ">
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($menuItems as $item)
                        <div
                            x-show="
                                (active=='All' || active==@js($item->category->name ?? ''))
                                &&
                                (
                                    @js(strtolower($item->name ?? '')).includes(search.toLowerCase())
                                    ||
                                    @js(strtolower($item->description ?? '')).includes(search.toLowerCase())
                                )
                            "
                            x-transition
                            class="bg-white rounded-2xl shadow-md hover:shadow-xl transition p-4 flex items-center justify-between gap-4">

                            <div class="flex-1">
                                <h3 class="text-lg font-bold text-gray-900">
                                    {{ $item->name }}
                                </h3>

                                <p class="text-gray-500 text-sm mt-2 line-clamp-3">
                                    {{ $item->description }}
                                </p>

                                <div class="mt-3 flex items-center gap-3">
                                    <span class="text-orange-500 font-bold text-xl">
                                        Rs.{{ $item->price }}
                                    </span>

                                    @if($item->category)
                                        <span class="text-xs bg-orange-100 text-orange-600 px-3 py-1 rounded-full">
                                            {{ $item->category->name }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="relative w-32 h-32 shrink-0 rounded-xl overflow-hidden">
                                @if($item->image)
                                    <img 
                                        src="{{ asset('dumy/'.$item->image) }}"
                                        class="w-full h-full object-cover">
                                @else
                                    <img 
                                        src="{{ asset('images/no-image.png') }}"
                                        class="w-full h-full object-cover">
                                @endif

                               <!-- href="{{ route('productdetails') }}" -->


                                <a
                                    href="{{ route('productdetails', $item->id) }}"
                                    class="absolute bottom-2 right-2 
                                    bg-gray-900 hover:bg-orange-500
                                    text-white w-9 h-9 rounded-full
                                    flex items-center justify-center">
                                    +
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if($specialOffers->count())
                    <div 
                        x-show="
                            (active=='All' || active=='Special Offers')
                        "
                        x-transition
                        class="mt-20">
                        <h2 class="text-3xl font-bold mb-2">
                            Special Offers
                        </h2>

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($specialOffers as $offer)
                                <div
                                    x-show="
                                        @js(strtolower($offer->title ?? '')).includes(search.toLowerCase())
                                        ||
                                        @js(strtolower($offer->description ?? '')).includes(search.toLowerCase())
                                    "
                                    x-transition
                                    class="bg-white rounded-2xl shadow-md hover:shadow-xl transition p-4 flex items-center justify-between gap-4">

                                    <div class="flex-1">
                                        <h3 class="text-lg font-bold text-gray-900">
                                            {{ $offer->title }}
                                        </h3>

                                        <p class="text-gray-500 text-sm mt-2 line-clamp-3">
                                            {{ $offer->description }}
                                        </p>

                                        @if($offer->categories->count())
                                            <div class="mt-3 flex gap-2 flex-wrap">
                                                @foreach($offer->categories as $category)
                                                    <span class="text-xs bg-orange-100 text-orange-600 px-3 py-1 rounded-full">
                                                        {{ $category->name }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif

                                        @if($offer->menuItems->count())
                                            <p class="text-sm text-gray-600 mt-3">
                                                Applies to:
                                                @foreach($offer->menuItems as $item)
                                                    <span class="font-semibold">
                                                        {{ $item->name }}
                                                    </span>
                                                    @if(!$loop->last), @endif
                                                @endforeach
                                            </p>
                                        @endif

                                        <div class="mt-3 flex items-center gap-3">
                                            <span class="text-orange-500 font-bold text-xl">
                                                @if($offer->discount_type == 'percentage')
                                                    {{ $offer->discount_value }}% OFF
                                                @else
                                                    Rs. {{ $offer->discount_value }} OFF
                                                @endif
                                            </span>

                                            <span class="text-xs bg-green-100 text-green-600 px-3 py-1 rounded-full">
                                                Offer
                                            </span>
                                        </div>

                                        <p class="text-gray-400 text-xs mt-3">
                                            {{ \Carbon\Carbon::parse($offer->start_date)->format('d M Y') }}
                                            -
                                            {{ \Carbon\Carbon::parse($offer->end_date)->format('d M Y') }}
                                        </p>
                                    </div>

                                    <div class="relative w-32 h-32 shrink-0 rounded-xl overflow-hidden">
                                        @if($offer->image)
                                            <img 
                                                src="{{ asset('dumy/'.$offer->image) }}"
                                                class="w-full h-full object-cover">
                                        @else
                                            <img 
                                                src="{{ asset('images/no-image.png') }}"
                                                class="w-full h-full object-cover">
                                        @endif

                                        <a
                                            href="{{ route('productdetails', $item->id) }}"
                                            class="absolute bottom-2 right-2 
                                            bg-gray-900 hover:bg-orange-500
                                            text-white w-9 h-9 rounded-full
                                            flex items-center justify-center">
                                            +
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if($comboMeals->count())
                    <div
                        x-show="
                            (active=='All' || active=='Combo Meals')
                        "
                        x-transition
                        class="mt-20">
                        <h2 class="text-3xl font-bold mb-2">
                            Combo Meals     
                        </h2>

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($comboMeals as $combo)
                                <div
                                    x-show="
                                        @js(strtolower($combo->name ?? '')).includes(search.toLowerCase())
                                        ||
                                        @js(strtolower($combo->description ?? '')).includes(search.toLowerCase())
                                    "
                                    x-transition
                                    class="bg-white rounded-2xl shadow-md hover:shadow-xl transition p-4 flex items-center justify-between gap-4">

                                    <div class="flex-1">
                                        <h3 class="text-lg font-bold text-gray-900">
                                            {{ $combo->name }}
                                        </h3>

                                        <p class="text-gray-500 text-sm mt-2 line-clamp-3">
                                            {{ $combo->description }}
                                        </p>

                                        @if($combo->menuItems->count())
                                            <p class="text-sm text-gray-600 mt-3">
                                                Applies to:
                                                @foreach($combo->menuItems as $item)
                                                    <span class="font-semibold">
                                                        {{ $item->name }}
                                                    </span>
                                                    @if(!$loop->last), @endif
                                                @endforeach
                                            </p>
                                        @endif

                                        <div class="mt-3 flex items-center gap-3">
                                            <span class="text-orange-500 font-bold text-xl">
                                                Rs.{{ $combo->price }}
                                            </span>
                                        </div>

                                        <p class="text-gray-400 text-xs mt-3">
                                            {{ \Carbon\Carbon::parse($combo->start_date)->format('d M Y') }}
                                            -
                                            {{ \Carbon\Carbon::parse($combo->end_date)->format('d M Y') }}
                                        </p>
                                    </div>

                                    <div class="relative w-32 h-32 shrink-0 rounded-xl overflow-hidden">
                                        @if($combo->image)
                                            <img 
                                                src="{{ asset('dumy/'.$combo->image) }}"
                                                class="w-full h-full object-cover">
                                        @else
                                            <img 
                                                src="{{ asset('images/no-image.png') }}"
                                                class="w-full h-full object-cover">
                                        @endif

                                        <a
                                            href="{{ route('productdetails', $item->id) }}"
                                            class="absolute bottom-2 right-2 
                                            bg-gray-900 hover:bg-orange-500
                                            text-white w-9 h-9 rounded-full
                                            flex items-center justify-center">
                                            +
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <div
        x-show="!hasItems()"
        x-transition
        class="text-center py-20">
        <h2 class="text-2xl font-bold text-gray-700">
            No Items Found
        </h2>
        <p class="text-gray-500 mt-2">
            No menu items available in this category.
        </p>
    </div>
</div>

@endsection