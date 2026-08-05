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


{{-- ============================= MENU DATA (single source, each item tagged with its category) ============================= --}}


{{-- ============================= OFFERS HEADER + SEARCH + CATEGORY TABS + FILTERED MENU (all share one Alpine state) ============================= --}}
<div x-data="{active : 'All',offerMenu:false, search:''}">
    {{-- ---- Header + Search ---- --}}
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

        {{-- ---- Category Tabs: clicking one updates 'active', which the grid below reacts to ---- --}}
        {{-- ================= MENU NAVIGATION ================= --}}
        <div class="sticky top-20 z-40 bg-orange-500 shadow-md">

            <div class="max-w-7xl mx-auto">

                <div class="overflow-x-auto scrollbar-hide">

                    <ul class="flex items-center gap-2 px-4 py-3 min-w-max" >

                        {{-- ================= ALL ================= --}}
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

                        {{-- ================= OFFERS ================= --}}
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

                        {{-- ================= CATEGORY TABS ================= --}}
                        @foreach($categories as $category)

                            <li class="flex-shrink-0">

                                <button
                                    @click="active='{{ $category->name }}'"
                                    :class="active=='{{ $category->name }}'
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

    
    


        


           




<section class="py-10 bg-white">

    <div class="max-w-7xl mx-auto px-6 md:px-10">

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">


            @foreach($menuItems as $item)


            <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition p-4 flex items-center justify-between gap-4">


                {{-- Content --}}
                <div class="flex-1">


                    <h3 class="text-lg font-bold text-gray-900">
                        {{ $item->name }}
                    </h3>


                    <p class="text-gray-500 text-sm mt-2 line-clamp-3">
                        {{ $item->description }}
                    </p>



                    <div class="mt-3 flex items-center gap-3">


                        <span class="text-orange-500 font-bold text-xl">
                            {{ $item->price }}
                        </span>



                        @if($item->category)

                        <span class="text-xs bg-orange-100 text-orange-600 px-3 py-1 rounded-full">

                            {{ $item->category->name }}

                        </span>

                        @endif


                    </div>


                </div>



                {{-- Image --}}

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



                    <button
                    class="absolute bottom-2 right-2 
                    bg-gray-900 hover:bg-orange-500
                    text-white w-9 h-9 rounded-full
                    flex items-center justify-center">

                        +

                    </button>


                </div>


            </div>


            @endforeach



        </div>


    </div>

</section>

</div>



@endsection