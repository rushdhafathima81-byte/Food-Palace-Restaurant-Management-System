@extends('main.layouts.app')
@section('content')

{{-- ============================= HERO SECTION ============================= --}}
<section class="relative w-full h-130 md:h-140 overflow-hidden">
    <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?q=80&w=1600&auto=format&fit=crop"
         alt="Fantastic Food"
         class="absolute inset-0 w-full h-full object-cover">
    <div class="absolute inset-0 bg-black/40"></div>

    <div class="relative z-10 h-full flex flex-col justify-center px-6 md:px-16 max-w-3xl">
        <h1 class="text-white font-extrabold text-4xl md:text-6xl leading-tight mb-4">
            In the perfect space,<br class="hidden md:block"> fantastic food
        </h1>
        <p class="text-white/90 text-base md:text-lg max-w-xl">
            Fantastic food deserves a space that enhances its flavors, where every detail is crafted to delight and inspire.
        </p>
    </div>
</section>

{{-- ============================= CATEGORY TAB LABELS (just labels; matching is done by 'category' field on each item below) ============================= --}}
<div x-data="{active:'All', offerMenu:false}">
    
    <section class="py-5 bg-white">

        {{-- Search --}}
        <div class="max-w-7xl mx-auto px-6">

            <div class="relative max-w-md ml-auto">

                <span class="absolute inset-y-0 left-4 flex items-center text-gray-400">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="h-5 w-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M21 21l-4.35-4.35m1.35-5.65a7 7 0 11-14 0 7 7 0 0114 0z"/>

                    </svg>

                </span>

                <input
                    type="text"
                    placeholder="Search Menu..."
                    class="w-full pl-11 pr-4 py-3 rounded-full border border-gray-200 focus:ring-2 focus:ring-orange-500">

            </div>

        </div>


        {{-- Category Navigation --}}
        <div class="sticky top-0 z-40 bg-orange-500 shadow-md overflow-visible">

            <div class="max-w-7xl mx-auto px-4 md:px-8">

                <div class="overflow-x-auto scrollbar-hide">

                    <ul class="flex gap-3 py-3 whitespace-nowrap text-sm md:text-base font-semibold">

                        {{-- ALL OPTION --}}
                        <li>
                            <button 
                                type="button"
                                @click="active='All'"
                                :class="active === 'All'
                                ? 'bg-white text-orange-500 px-5 py-2 rounded-full shadow'
                                : 'text-white hover:bg-white/20 px-5 py-2 rounded-full transition'">

                                All

                            </button>
                        </li>
                        {{-- OFFERS DROPDOWN --}}
                        <li x-data="{open:false}" class="overflow-visible">

                            <button
                                type="button"
                                @click="open=!open"
                                class="text-white hover:bg-white/20 px-5 py-2 rounded-full transition">

                                Offers ▼

                            </button>


                            <div 
                                x-show="open"
                                x-transition
                                @click.outside="open=false"
                                class="absolute top-full left-0 mt-2 z-50 bg-white rounded-xl shadow-lg w-48 p-3">


                                <button
                                    @click="active='Special Offers';open=false"
                                    class="block w-full text-left px-3 py-2 hover:bg-orange-100 rounded">

                                    Special Offers

                                </button>


                                <button
                                    @click="active='Combo Meals';open=false"
                                    class="block w-full text-left px-3 py-2 hover:bg-orange-100 rounded">

                                    Combo Meals

                                </button>


                            </div>

                        </li>


                        {{-- DATABASE CATEGORIES --}}
                        @foreach($categories as $category)

                        <li>

                            <button
                                type="button"
                                @click="active='{{ $category->name }}'"
                                :class="active === '{{ $category->name }}'
                                ? 'bg-white text-orange-500 px-5 py-2 rounded-full shadow'
                                : 'text-white hover:bg-white/20 px-5 py-2 rounded-full transition'">

                                {{ $category->name }}

                            </button>

                        </li>

                        @endforeach


                        


                    </ul>

                </div>

            </div>

        </div>

    </section>

{{-- ============================= MENU DATA (single source, each item tagged with its category) ============================= --}}


{{-- ============================= OFFERS HEADER + SEARCH + CATEGORY TABS + FILTERED MENU (all share one Alpine state) ============================= --}}
<div 
x-data="{
    active:'Offers',
    items: {{ Illuminate\Support\Js::from(
        $menuItems->map(function($item){

            return [
                'title' => $item->name,
                'desc' => $item->description,
                'price' => $item->price,
                'img' => asset('dumy/'.$item->image),
                'category' => $item->category->name ?? '',
                'is_offer' => $item->specialOffers->count() > 0
            ];

        })
    ) }}
}">
    {{-- ---- Header + Search ---- --}}
    <section class="py-5 bg-white">
        <div class="max-w-7xl mx-auto px-6 md:px-10 flex flex-col md:flex-row items-center justify-between gap-4 mb-6">
            <h2 class="text-2xl md:text-3xl font-extrabold text-gray-900">
                All Offers from <span class="text-gray-900">Food Palace</span>
            </h2>

    </section>
    

{{-- ---- Reusable card markup (built once, reused wherever items are looped, so it isn't duplicated) ---- --}}
@php
    $cardMarkup = <<<'HTML'
        <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition p-4 flex items-center justify-between gap-4"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95">
            <div class="flex-1">
                <h3 class="font-bold text-gray-900 text-base mb-1" x-text="item.title"></h3>
                <p class="text-gray-500 text-xs leading-relaxed mb-3 line-clamp-3" x-text="item.desc"></p>
                <span class="text-orange-500 font-bold text-lg" x-text="'$' + item.price"></span>
            </div>
            <div class="relative size-28 md:size-32 shrink-0 rounded-xl overflow-hidden bg-orange-50">
                <img :src="item.img" :alt="item.title" class="w-full h-full object-cover">
                <button type="button"
                    class="absolute bottom-2 right-2 bg-gray-900 hover:bg-orange-500 transition text-white w-8 h-8 rounded-full flex items-center justify-center shadow-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                </button>
            </div>
        </div>
    HTML;
@endphp

{{-- ---- Item grid: 'Offers' groups items by category (Burgers heading -> its offers, Cold drinks heading -> its offers, like the original design). Any other tab shows one flat grid for that category. ---- --}}
<section class="py-10 bg-white">
    <div class="max-w-7xl mx-auto px-6 md:px-10">

        {{-- OFFERS VIEW: grouped by category --}}
        <template x-if="active === 'Offers'">
            <div>
                <template x-for="cat in [...new Set(items.filter(i => i.is_offer).map(i => i.category))]" :key="cat">
                    <div class="mb-12">
                        <h2 class="text-3xl font-extrabold text-orange-500 mb-6" x-text="cat"></h2>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <template x-for="item in items.filter(i => i.is_offer && i.category === cat)" :key="item.title + item.img">
                                {!! $cardMarkup !!}
                            </template>
                        </div>
                    </div>
                </template>
            </div>
        </template>

        {{-- SINGLE CATEGORY VIEW: Burgers / Cold drinks / Fries / etc --}}
        <template x-if="active !== 'Offers'">
            <div>
                <h2 class="text-3xl font-extrabold text-orange-500 mb-6" x-text="active"></h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <template x-for="item in items.filter(i => i.category === active)" :key="item.title + item.img">
                        {!! $cardMarkup !!}
                    </template>

                    {{-- shown only when the chosen category has zero items --}}
                    <p class="text-gray-400 text-sm col-span-full text-center py-10"
                       x-show="items.filter(i => i.category === active).length === 0">
                        No items yet in this category.
                    </p>
                </div>
            </div>
        </template>

    </div>
</section>
</div>



@endsection