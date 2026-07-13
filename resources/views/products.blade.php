@extends('layouts.app')

@section('title', 'Ürünlerimiz - HoltIQ')

@section('content')
    <div class="space-y-10">
        <!-- Header -->
        <div class="border-b border-white/5 pb-6">
            <h1 class="text-4xl font-extrabold text-white tracking-tight">{{ __('messages.products_title') }}</h1>
            <p class="text-slate-400 mt-2 text-sm sm:text-base">{{ __('messages.products_subtitle') }}</p>
        </div>

        <!-- arama motoru -->
        <div class="glass p-4 rounded-2xl border border-white/10 flex items-center justify-between">
            <form action="{{ route('products.index') }}" method="GET" class="w-full flex gap-3">
                @if (request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                @if (request('subcategory'))
                    <input type="hidden" name="subcategory" value="{{ request('subcategory') }}">
                @endif
                <div class="relative flex-1">
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="{{ __('messages.search_placeholder') }}"
                        class="w-full pl-10 pr-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 text-sm">
                    <div class="absolute left-3 top-3 text-slate-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
                <button type="submit"
                    class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white font-bold rounded-xl shadow-lg transition-all text-sm cursor-pointer">{{ __('messages.search_button') }}</button>
                @if (request('search'))
                    <a href="{{ route('products.index', request()->except('search')) }}"
                        class="px-4 py-2.5 bg-white/5 hover:bg-white/10 text-white font-semibold rounded-xl border border-white/10 text-sm flex items-center justify-center">{{ __('messages.clear_button') }}</a>
                @endif
            </form>
        </div>

        <!-- ürün ızgarası -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
            @forelse($products as $product)
                <div
                    class="glass rounded-2xl overflow-hidden hover:border-white/20 transition-all duration-300 flex flex-col group relative">
                    <!-- ürün resim alanı -->
                    <div class="h-48 bg-slate-950/80 flex items-center justify-center relative overflow-hidden">
                        @if ($product->image_path)
                            <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <!-- gradyan yer tutucu-->
                            <div
                                class="w-full h-full bg-gradient-to-br from-indigo-500/20 to-purple-600/20 group-hover:scale-105 transition-transform duration-500 flex flex-col items-center justify-center gap-2">
                                <span class="text-3xl font-extrabold">👜</span>
                                @if ($product->width && $product->height)
                                    <span
                                        class="text-[10px] font-semibold bg-white/10 px-2 py-0.5 rounded text-indigo-300 border border-white/5">
                                        {{ $product->width }}x{{ $product->height }} cm
                                    </span>
                                @endif
                            </div>
                        @endif
                        @if ($product->is_campaign && $product->discount_rate > 0)
                            <span
                                class="absolute top-4 left-4 bg-rose-500 text-white text-[10px] font-bold px-2.5 py-1 rounded shadow-md border border-rose-400/30">
                                %{{ $product->discount_rate }} İNDİRİM
                            </span>
                        @endif
                    </div>

                    <!-- ürün detayları  -->
                    <div class="p-4 flex flex-col flex-1 space-y-3 justify-between">
                        <div>
                            <h3
                                class="font-bold text-white text-base group-hover:text-indigo-400 transition-colors line-clamp-1">
                                {{ $product->name }}
                            </h3>
                            <!-- Size and Features Info -->
                            <div class="mb-3 flex-grow">
                                @if ($product->width && $product->height)
                                    <div class="text-[10px] text-slate-500 font-semibold uppercase tracking-wider mb-2">
                                        Boyutlar: {{ $product->width }}x{{ $product->height }} cm</div>
                                @endif

                                @if (!empty($product->features))
                                    <div class="flex flex-wrap gap-1 mb-2">
                                        @foreach (array_slice($product->features, 0, 3) as $key => $value)
                                            <span
                                                class="px-2 py-0.5 rounded bg-white/5 border border-white/10 text-[10px] text-slate-300 font-medium whitespace-nowrap">
                                                <span class="text-slate-500">{{ $key }}:</span>
                                                {{ $value }}
                                            </span>
                                        @endforeach
                                        @if (count($product->features) > 3)
                                            <span
                                                class="px-2 py-0.5 rounded bg-white/5 border border-white/10 text-[10px] text-slate-400 font-medium">...</span>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- yıldız gösterimi (ürün beğenmesi) -->
                        <div class="flex items-center gap-1.5 py-1 rating-container-{{ $product->id }}">
                            <div class="flex text-sm">
                                @php
                                    $ratingVal = $product->average_rating;
                                    $fullStars = floor($ratingVal);
                                @endphp
                                @for ($i = 1; $i <= 5; $i++)
                                    @php $starVal = $i; @endphp
                                    @if ($i <= $fullStars)
                                        <span class="cursor-pointer text-yellow-400"
                                            onclick="rateProduct({{ $product->id }}, {{ $starVal }})">★</span>
                                    @else
                                        <span class="cursor-pointer text-slate-600 hover:text-yellow-400"
                                            onclick="rateProduct({{ $product->id }}, {{ $starVal }})">★</span>
                                    @endif
                                @endfor
                            </div>
                            <span class="text-slate-300 text-xs font-semibold ml-1">{{ $ratingVal }}</span>
                            <span class="text-slate-500 text-[10px] ml-0.5">({{ $product->ratings->count() }})</span>
                        </div>

                        <div class="flex flex-col justify-end pt-2">
                            @if ($product->is_campaign && $product->discount_rate > 0)
                                <div class="flex items-center gap-2">
                                    <span
                                        class="text-slate-500 line-through text-xs font-medium">{{ number_format($product->price, 2) }}
                                        TL</span>
                                    <span
                                        class="text-indigo-300 font-extrabold text-base">{{ number_format($product->price * (1 - $product->discount_rate / 100), 2) }}
                                        TL</span>
                                </div>
                            @else
                                <span
                                    class="text-indigo-300 font-extrabold text-base">{{ number_format($product->price, 2) }}
                                    TL</span>
                            @endif
                        </div>

                        <!-- katagori / alt kategori bilgisi-->
                        <div class="flex items-center gap-2 pt-2 border-t border-white/5 mt-auto">
                            <span
                                class="text-[10px] uppercase font-bold tracking-wider px-2 py-0.5 rounded bg-indigo-500/10 text-indigo-300 border border-indigo-500/10">
                                {{ $product->category }}
                            </span>
                            @if ($product->subcategory)
                                <span class="text-[10px] uppercase font-semibold text-slate-400">
                                    {{ $product->subcategory }}
                                </span>
                            @endif
                        </div>

                        <!-- AKSİYON -->
                        <div class="grid grid-cols-2 gap-2 pt-2 border-t border-white/5">
                            <button onclick="openDetailsModal({{ json_encode($product) }})"
                                class="px-2.5 py-2 bg-white/5 hover:bg-white/10 text-white text-xs font-semibold rounded-xl border border-white/10 transition-colors cursor-pointer text-center">
                                {{ __('messages.details') }}
                            </button>
                            <button onclick="addToCart({{ $product->id }})"
                                class="px-2.5 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold rounded-xl transition-colors cursor-pointer text-center shadow-md shadow-indigo-600/15">
                                {{ __('messages.add_to_cart') }}
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-16 text-center class glass rounded-2xl border border-white/10">
                    <span class="text-4xl">🛍️</span>
                    <p class="text-slate-400 mt-4 font-semibold text-lg">{{ __('messages.no_products') }}</p>
                    <p class="text-slate-500 text-sm mt-1">{{ __('messages.add_new_product_desc') }}</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection
