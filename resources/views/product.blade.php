@extends('layouts.app')

@section('title', $product->name . ' - HoltIQ')

@section('content')
    <div class="space-y-10">
        <div class="border-b border-white/5 pb-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div>
                    <h1 class="text-4xl font-extrabold text-white tracking-tight">{{ $product->name }}</h1>
                    <p class="text-slate-400 mt-2">{{ $product->category }} @if ($product->subcategory)
                            / {{ $product->subcategory }}
                        @endif
                    </p>
                </div>
                <div class="text-right">
                    @if ($product->is_campaign && $product->discount_rate > 0)
                        <div class="text-slate-400 text-sm line-through">{{ number_format($product->price, 2) }} TL</div>
                        <div class="text-3xl font-bold text-indigo-300">
                            {{ number_format($product->price * (1 - $product->discount_rate / 100), 2) }} TL</div>
                    @else
                        <div class="text-3xl font-bold text-indigo-300">{{ number_format($product->price, 2) }} TL</div>
                    @endif
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 glass rounded-3xl border border-white/10 p-6">
                <div class="flex flex-col lg:flex-row gap-6">
                    <div
                        class="w-full lg:w-1/3 bg-slate-950/80 rounded-3xl overflow-hidden border border-white/10 flex items-center justify-center">
                        @if ($product->image_path)
                            <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}"
                                class="w-full h-full object-cover">
                        @else
                            <div class="p-10 text-slate-400 text-4xl">👜</div>
                        @endif
                    </div>
                    <div class="flex-1 space-y-6">
                        <div class="space-y-3">
                            <h2 class="text-xl font-semibold text-white">{{ __('messages.product_description_title') }}</h2>
                            <p class="text-slate-400 leading-relaxed">
                                {{ $product->description ?? 'Bu ürün için henüz açıklama eklenmemiş.' }}</p>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="p-4 bg-slate-950/70 rounded-3xl border border-white/10">
                                <div class="text-xs uppercase text-slate-500 tracking-widest">
                                    {{ __('messages.product_size_label') }}</div>
                                <div class="mt-2 text-white font-semibold">{{ $product->width ?? '—' }} x
                                    {{ $product->height ?? '—' }} cm</div>
                            </div>
                            <div class="p-4 bg-slate-950/70 rounded-3xl border border-white/10">
                                <div class="text-xs uppercase text-slate-500 tracking-widest">
                                    {{ __('messages.product_status_label') }}</div>
                                <div class="mt-2 text-white font-semibold">
                                    {{ $product->is_campaign ? __('messages.product_status_campaign') : __('messages.product_status_standard') }}
                                </div>
                            </div>
                        </div>

                        <div class="space-y-3">
                            <h3 class="text-lg font-semibold text-white">{{ __('messages.product_features') }}</h3>
                            @if (!empty($product->features) && is_array($product->features))
                                <div class="grid grid-cols-2 gap-3">
                                    @foreach ($product->features as $key => $value)
                                        <div
                                            class="p-3 bg-slate-950/70 rounded-3xl border border-white/10 text-slate-300 text-sm">
                                            <span
                                                class="text-slate-500 text-xs uppercase tracking-wider">{{ $key }}</span>
                                            <div class="mt-1 font-semibold text-white">{{ $value }}</div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-slate-500">{{ __('messages.no_featured_products') }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="glass rounded-3xl border border-white/10 p-6 space-y-5">
                <div class="text-slate-400 text-sm">{{ __('messages.product_info') }}</div>
                <div class="space-y-3">
                    <div class="flex justify-between text-slate-400">
                        <span>{{ __('messages.product_stock_status') }}</span>
                        <span class="text-white">Mevcut</span>
                    </div>
                    <div class="flex justify-between text-slate-400">
                        <span>{{ __('messages.product_avg_rating') }}</span>
                        <span class="text-white">{{ $product->average_rating }}</span>
                    </div>
                    <div class="flex justify-between text-slate-400">
                        <span>{{ __('messages.product_total_reviews') }}</span>
                        <span class="text-white">{{ $product->ratings->count() }}</span>
                    </div>
                </div>
                <form action="{{ route('cart.add') }}" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <button type="submit"
                        class="w-full py-4 bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white font-bold rounded-xl shadow-lg transition-all hover:scale-[1.02] active:scale-[0.98]">
                        {{ __('messages.add_to_cart_button') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
