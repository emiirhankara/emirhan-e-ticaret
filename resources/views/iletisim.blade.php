@extends('layouts.app')

@section('title', 'İletişim - HoltIQ')

@section('content')
    <div class="max-w-7xl mx-auto px-4 py-16 space-y-12">
        <div class="text-center mb-6">
            <h1
                class="text-4xl md:text-5xl font-bold mb-4 bg-gradient-to-r from-blue-400 to-purple-400 bg-clip-text text-transparent">
                {{ __('messages.contact_title') }}</h1>
            <p class="text-gray-400 text-lg">{{ __('messages.contact_subtitle') }}</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
            <div class="lg:col-span-7 glass rounded-3xl p-8 shadow-2xl relative overflow-hidden h-full min-h-[600px]">
                <h2 class="text-xl font-bold text-white mb-6">{{ __('messages.contact_form_title') }}</h2>

                @if (session('success'))
                    <div
                        class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 px-6 py-4 rounded-2xl mb-6 flex items-center gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p>{{ session('success') }}</p>
                    </div>
                @endif

                <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label for="name"
                                class="block text-sm font-medium text-gray-300">{{ __('messages.contact_name') }}</label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" required
                                class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:ring-2 focus:ring-purple-500/50 focus:border-purple-500/50 transition-all text-sm"
                                placeholder="{{ __('messages.contact_placeholder_name') }}">
                            @error('name')
                                <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="space-y-2">
                            <label for="email"
                                class="block text-sm font-medium text-gray-300">{{ __('messages.contact_email') }}</label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" required
                                class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:ring-2 focus:ring-purple-500/50 focus:border-purple-500/50 transition-all text-sm"
                                placeholder="{{ __('messages.contact_placeholder_email') }}">
                            @error('email')
                                <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label for="subject"
                            class="block text-sm font-medium text-gray-300">{{ __('messages.contact_subject') }}</label>
                        <input type="text" name="subject" id="subject" value="{{ old('subject') }}" required
                            class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:ring-2 focus:ring-purple-500/50 focus:border-purple-500/50 transition-all text-sm"
                            placeholder="{{ __('messages.contact_placeholder_subject') }}">
                        @error('subject')
                            <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="message"
                            class="block text-sm font-medium text-gray-300">{{ __('messages.contact_message') }}</label>
                        <textarea name="message" id="message" rows="4" required
                            class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:ring-2 focus:ring-purple-500/50 focus:border-purple-500/50 transition-all text-sm resize-none"
                            placeholder="{{ __('messages.contact_placeholder_message') }}">{{ old('message') }}</textarea>
                        @error('message')
                            <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit"
                        class="w-full bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-400 hover:to-purple-500 text-white py-3.5 rounded-xl font-semibold transition-all hover:shadow-lg hover:shadow-purple-500/25 active:scale-[0.98] cursor-pointer">
                        {{ __('messages.send_message_button') }}
                    </button>
                </form>
            </div>

            <!-- Sağ Taraf: İletişim Bilgileri (5 sütun) -->
            <div class="lg:col-span-5 glass rounded-3xl p-8 shadow-2xl space-y-8 h-full min-h-[600px]">
                <h2 class="text-xl font-bold text-white mb-6">{{ __('messages.contact_info') }}</h2>

                <div class="space-y-6">
                    <!-- e posta -->
                    <div class="flex items-start gap-4">
                        <div class="p-3 bg-blue-500/10 rounded-xl text-blue-400 border border-blue-500/10 shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">
                                {{ __('messages.contact_email_addresses') }}
                            </h4>
                            <p class="text-sm font-semibold text-slate-200">
                                <a href="mailto:{{ $globalSettings['contact_email_1'] ?? 'info@holtiq.com' }}"
                                    class="hover:text-white transition-colors">{{ $globalSettings['contact_email_1'] ?? 'info@holtiq.com' }}</a>
                            </p>
                            @if (!empty($globalSettings['contact_email_2']))
                                <p class="text-sm font-semibold text-slate-200 mt-1">
                                    <a href="mailto:{{ $globalSettings['contact_email_2'] }}"
                                        class="hover:text-white transition-colors">{{ $globalSettings['contact_email_2'] }}</a>
                                </p>
                            @endif
                        </div>
                    </div>

                    <!-- Telefon -->
                    <div class="flex items-start gap-4">
                        <div class="p-3 bg-purple-500/10 rounded-xl text-purple-400 border border-purple-500/10 shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">
                                {{ __('messages.contact_phone_numbers') }}
                            </h4>
                            <p class="text-sm font-semibold text-slate-200">
                                <a href="tel:{{ preg_replace('/[^0-9\+]/', '', $globalSettings['contact2_phone'] ?? '+905555555555') }}"
                                    class="hover:text-white transition-colors">{{ $globalSettings['contact2_phone'] ?? '+90 555 555 55 55' }}</a>
                            </p>
                            @if (!empty($globalSettings['contact_phone']))
                                <p class="text-sm font-semibold text-slate-200 mt-1">
                                    <a href="tel:{{ preg_replace('/[^0-9\+]/', '', $globalSettings['contact_phone'] ?? '+905555555555') }}"
                                        class="hover:text-white transition-colors">{{ $globalSettings['contact_phone'] ?? '+90 555 555 55 55' }}</a>
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
                <!-- adres -->

                <div class="flex items-start gap-4">
                    <div class="p-3 bg-pink-500/10 rounded-xl text-pink-400 border border-pink-500/10 shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">
                            {{ __('messages.contact_head_office') }}</h4>
                        <p class="text-sm font-semibold text-slate-200 leading-relaxed">
                            {{ $globalSettings['contact1_address'] ?? 'HoltIQ Office, İstanbul, Türkiye' }}</p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <div class="p-3 bg-pink-500/10 rounded-xl text-pink-400 border border-pink-500/10 shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>

                    <div>
                        <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">
                            {{ __('messages.contact_rd_center') }}</h4>
                        <p class="text-sm font-semibold text-slate-200 leading-relaxed">
                            {{ $globalSettings['contact_address'] ?? 'HoltIQ Office, İstanbul, Türkiye' }}</p>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <div class="p-3 bg-pink-500/10 rounded-xl text-pink-400 border border-pink-500/10 shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">
                            {{ __('messages.contact_online_warehouse') }}</h4>
                        <p class="text-sm font-semibold text-slate-200 leading-relaxed">
                            {{ $globalSettings['contact_address'] ?? 'HoltIQ Office, İstanbul, Türkiye' }}</p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <div class="p-3 bg-pink-500/10 rounded-xl text-pink-400 border border-pink-500/10 shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">
                            {{ __('messages.contact_ecommerce_center') }}</h4>
                        <p class="text-sm font-semibold text-slate-200 leading-relaxed">
                            {{ $globalSettings['contact_address'] ?? 'HoltIQ Office, İstanbul, Türkiye' }}</p>
                    </div>
                </div>


            </div>
        </div>
    </div>

    <!-- harita kısmı-->
    <div class="glass rounded-3xl overflow-hidden shadow-2xl border border-white/5 h-[450px] w-full">
        @php
            $mapCode = trim($globalSettings['contact_map_iframe'] ?? '');
        @endphp

        @if ($mapCode !== '')
            @php
                $isIframe = str_starts_with($mapCode, '<iframe');
            @endphp
            @if ($isIframe) {!! $mapCode !!}
                @else
                    <iframe src="{{ $mapCode }}" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe> @endif
        @else
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1251.73943967792!2d29.188690366421078!3d41.01912681308692!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14cace57611f4a01%3A0x218fb9ba5332a1ab!2zTWVobWV0IEFraWYsIMWeaHQuIEjDvHNleWluIEF5IFNva2HEn8SxLCAzNDc4MiDDh2VrbWVrw7Z5L8Swc3RhbmJ1bA!5e0!3m2!1str!2str!4v1783405609729!5m2!1str!2str"
                width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                referrerpolicy="strict-origin-when-cross-origin"></iframe>
        @endif
    </div>
    </div>
@endsection
