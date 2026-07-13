@extends('layouts.app')

@section('title', 'Siparişlerim - HoltIQ')

@section('content')
    <div class="space-y-10">
        <div class="border-b border-white/5 pb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-4xl font-extrabold text-white tracking-tight">{{ __('messages.orders') }}</h1>
                <p class="text-slate-400 mt-2 text-sm sm:text-base">Geçmiş ve devam eden siparişlerinizi buradan takip edin.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="glass rounded-3xl border border-white/10 p-6 shadow-2xl">
                <h2 class="text-2xl font-bold text-white mb-4">{{ __('messages.current_orders') }}</h2>
                @if ($currentOrders->isEmpty())
                    <div class="text-slate-400 text-sm">{{ __('messages.no_current_orders') }}</div>
                @else
                    <div class="space-y-4">
                        @foreach ($currentOrders as $order)
                            <div class="p-4 rounded-3xl bg-slate-950/80 border border-white/10">
                                <div class="flex items-center justify-between gap-4">
                                    <div>
                                        <p class="text-sm text-slate-400">Sipariş ID: <span
                                                class="font-semibold text-white">#{{ $order->id }}</span></p>
                                        <p class="text-xs uppercase tracking-wider text-indigo-400 mt-2">
                                            {{ $order->payment_status === 'paid' ? 'Ödendi' : 'Beklemede' }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm text-slate-400">Tutar</p>
                                        <p class="text-xl font-bold text-indigo-300">
                                            {{ number_format($order->total_price, 2) }} TL</p>
                                    </div>
                                </div>
                                <div class="mt-4 text-sm text-slate-300 space-y-2">
                                    <p class="font-semibold text-white">Sipariş Tarihi:
                                        {{ $order->created_at->format('d.m.Y H:i') }}</p>
                                    <p class="text-slate-400">Ödeme Durumu: <span
                                            class="font-semibold text-white">{{ ucfirst($order->payment_status) }}</span>
                                    </p>
                                    <div class="mt-3">
                                        <p class="text-sm text-slate-400 mb-2">Ürünler:</p>
                                        <ul class="space-y-2">
                                            @foreach ($order->items as $item)
                                                <li class="text-sm text-slate-200">• {{ $item->product_name }} -
                                                    {{ number_format($item->price, 2) }} TL</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="glass rounded-3xl border border-white/10 p-6 shadow-2xl">
                <h2 class="text-2xl font-bold text-white mb-4">{{ __('messages.previous_orders') }}</h2>
                @if ($previousOrders->isEmpty())
                    <div class="text-slate-400 text-sm">{{ __('messages.no_previous_orders') }}</div>
                @else
                    <div class="space-y-4">
                        @foreach ($previousOrders as $order)
                            <div class="p-4 rounded-3xl bg-slate-950/80 border border-white/10">
                                <div class="flex items-center justify-between gap-4">
                                    <div>
                                        <p class="text-sm text-slate-400">Sipariş ID: <span
                                                class="font-semibold text-white">#{{ $order->id }}</span></p>
                                        <p class="text-xs uppercase tracking-wider text-emerald-400 mt-2">Tamamlandı</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm text-slate-400">Tutar</p>
                                        <p class="text-xl font-bold text-emerald-300">
                                            {{ number_format($order->total_price, 2) }} TL</p>
                                    </div>
                                </div>
                                <div class="mt-4 text-sm text-slate-300 space-y-2">
                                    <p class="font-semibold text-white">Sipariş Tarihi:
                                        {{ $order->created_at->format('d.m.Y H:i') }}</p>
                                    <p class="text-slate-400">Ödeme Durumu: <span
                                            class="font-semibold text-white">{{ ucfirst($order->payment_status) }}</span>
                                    </p>
                                    <div class="mt-3">
                                        <p class="text-sm text-slate-400 mb-2">Ürünler:</p>
                                        <ul class="space-y-2">
                                            @foreach ($order->items as $item)
                                                <li class="text-sm text-slate-200">• {{ $item->product_name }} -
                                                    {{ number_format($item->price, 2) }} TL</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
