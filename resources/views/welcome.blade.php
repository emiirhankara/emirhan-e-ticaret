@extends('layouts.app')

@section('title', 'Welcome to HoltIQ - Premium E-Commerce')

@section('content')
    <!-- Hero Section -->
    <div class="relative overflow-hidden mb-16 rounded-3xl glass p-8 md:p-16 text-center border border-white/10 shadow-2xl">
        <div class="absolute top-0 left-0 w-64 h-64 bg-indigo-500/10 rounded-full blur-3xl -z-10"></div>
        <div class="absolute bottom-0 right-0 w-64 h-64 bg-purple-500/10 rounded-full blur-3xl -z-10"></div>

        <div class="max-w-3xl mx-auto space-y-6">
            <span
                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-indigo-500/10 text-indigo-300 border border-indigo-500/20">
                <span class="w-1.5 h-1.5 rounded-full bg-indigo-400 animate-pulse"></span>
                {{ __('messages.exclusive_sale') }}
            </span>
            <h1 class="text-4xl sm:text-6xl font-extrabold tracking-tight text-white leading-tight">
                {{ __('messages.discover_luxury') }}
            </h1>
            <p class="text-lg text-slate-300 leading-relaxed max-w-2xl mx-auto">
                {{ __('messages.hero_desc') }}
            </p>

            <div class="flex flex-wrap items-center justify-center gap-4 pt-4">
                <a href="#products"
                    class="px-8 py-3.5 bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white font-semibold rounded-xl shadow-lg shadow-indigo-500/25 transition-all hover:scale-105 active:scale-95 cursor-pointer">
                    {{ __('messages.shop_collection') }}
                </a>
            </div>
        </div>
    </div>

    <!-- Featured Products Section -->
    <div id="products" class="space-y-8">
        <div class="flex items-end justify-between border-b border-white/5 pb-5">
            <div>
                <h2 class="text-2xl font-bold text-white">{{ __('messages.featured_collections') }}</h2>
                <p class="text-sm text-slate-400 mt-1">{{ __('messages.featured_desc') }}</p>
            </div>
            <a href="{{ route('products.index') }}"
                class="text-xs font-semibold uppercase tracking-wider text-indigo-400 cursor-pointer hover:text-indigo-300 transition-colors">{{ __('messages.view_all') }}
                &rarr;</a>
        </div>

        <!-- Product Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($campaignProducts as $product)
                <!-- Product Card -->
                <div
                    class="glass rounded-2xl overflow-hidden hover:border-white/20 transition-all duration-300 flex flex-col group relative">
                    <!-- Product Image Area -->
                    <div class="h-48 bg-slate-950/80 flex items-center justify-center relative overflow-hidden">
                        @if ($product->image_path)
                            <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <!-- Abstract Elegant Gradient Placeholder -->
                            <div
                                class="w-full h-full bg-gradient-to-br from-indigo-500/20 to-purple-600/20 group-hover:scale-105 transition-transform duration-500 flex flex-col items-center justify-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-indigo-400" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                </svg>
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

                    <!-- Product Details -->
                    <div class="p-4 flex flex-col flex-1 space-y-3 justify-between">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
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
                            <h3
                                class="font-bold text-white text-base group-hover:text-indigo-400 transition-colors line-clamp-1">
                                {{ $product->name }}
                            </h3>
                            @if ($product->width && $product->height)
                                <p class="text-xs text-slate-400 font-medium">Boyut:
                                    {{ $product->width }}x{{ $product->height }} cm</p>
                            @else
                                <p class="text-xs text-slate-500 italic">Boyut Belirtilmemiş</p>
                            @endif
                        </div>

                        <!-- Stars Display -->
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

                        <!-- Category Footer -->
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

                        <!-- Actions -->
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
                <div class="col-span-full py-12 text-center class glass rounded-2xl border border-white/10">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-slate-400 mx-auto" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M7 7h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <p class="text-slate-400 mt-4 font-semibold">{{ __('messages.no_products') }}</p>
                    <p class="text-slate-500 text-xs mt-1">{{ __('messages.add_new_product_desc') }}</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Category Leaders Section -->
    <div class="space-y-8 mt-16">
        <div class="flex items-end justify-between border-b border-white/5 pb-5">
            <div>
                <h2 class="text-2xl font-bold text-white">{{ __('messages.category_leaders') }}</h2>
                <p class="text-sm text-slate-400 mt-1">{{ __('messages.category_leaders_desc') }}</p>
            </div>
        </div>

        <!-- Product Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($categoryLeaders as $cat => $product)
                <!-- Leader Product Card -->
                <div
                    class="glass rounded-2xl overflow-hidden hover:border-white/20 transition-all duration-300 flex flex-col group relative">
                    <!-- Product Image Area -->
                    <div class="h-48 bg-slate-950/80 flex items-center justify-center relative overflow-hidden">
                        <span
                            class="absolute top-4 left-4 bg-indigo-500 text-white text-[9px] font-black px-2 py-0.5 rounded shadow-lg uppercase tracking-wider">
                            👑 {{ strtoupper($cat) }} LİDERİ
                        </span>
                        @if ($product->image_path)
                            <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <!-- Abstract Elegant Gradient Placeholder -->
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
                                class="absolute top-4 right-4 bg-rose-500 text-white text-[10px] font-bold px-2 py-0.5 rounded shadow-md border border-rose-400/30">
                                %{{ $product->discount_rate }} İndirim
                            </span>
                        @endif
                    </div>

                    <!-- Product Details -->
                    <div class="p-4 flex flex-col flex-1 space-y-3 justify-between">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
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
                            <h3
                                class="font-bold text-white text-base group-hover:text-indigo-400 transition-colors line-clamp-1">
                                {{ $product->name }}
                            </h3>
                            @if ($product->width && $product->height)
                                <p class="text-xs text-slate-400 font-medium">Boyut:
                                    {{ $product->width }}x{{ $product->height }} cm</p>
                            @else
                                <p class="text-xs text-slate-500 italic">Boyut Belirtilmemiş</p>
                            @endif
                        </div>

                        <!-- Stars Display -->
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

                        <!-- Category Footer -->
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

                        <!-- Actions -->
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
                <div class="col-span-full py-12 text-center class glass rounded-2xl border border-white/10">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-slate-400 mx-auto" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.907c.969 0 1.371 1.24.588 1.81l-3.97 2.883a1 1 0 00-.364 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.971-2.883a1 1 0 00-1.175 0l-3.97 2.883c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h4.908a1 1 0 00.951-.69l1.519-4.674z" />
                    </svg>
                    <p class="text-slate-400 mt-4 font-semibold">{{ __('messages.no_featured_products') }}</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Activity status notification block for logged in users -->
    @auth
        <div
            class="fixed bottom-6 right-6 z-50 glass px-4 py-3 rounded-xl border border-white/10 shadow-2xl flex items-center gap-3">
            <span class="relative flex h-3 w-3">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
            </span>
            <span class="text-xs font-medium text-slate-300">
                {{ __('messages.user_online') }}
            </span>
        </div>

        <!-- Active Heartbeat Script -->
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                const sendHeartbeat = () => {
                    fetch('{{ route('heartbeat') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            console.log('Heartbeat registered:', data);
                        })
                        .catch(error => {
                            console.error('Error sending heartbeat:', error);
                        });
                };

                sendHeartbeat();
                const heartbeatInterval = setInterval(sendHeartbeat, 5000);

                const sendOffline = () => {
                    fetch('{{ route('heartbeat.offline') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        keepalive: true
                    });
                };

                window.addEventListener('beforeunload', sendOffline);
                window.addEventListener('pagehide', sendOffline);

                document.addEventListener('visibilitychange', () => {
                    if (document.visibilityState === 'hidden') {
                        sendOffline();
                    } else if (document.visibilityState === 'visible') {
                        sendHeartbeat();
                    }
                });
            });
        </script>
    @endauth
@endsection
