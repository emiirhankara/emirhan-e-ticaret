@extends('layouts.app')

@section('title', 'HoltIQ - Başvuru')

@section('content')
    <div class="max-w-6xl mx-auto px-4 py-16">
        <div class="glass rounded-3xl p-10 shadow-2xl border border-white/10">
            <div class="text-center mb-10">
                <h1 class="text-4xl font-extrabold text-white mb-4">{{ __('messages.application_title') }}</h1>
                <p class="text-slate-400 max-w-3xl mx-auto text-lg leading-relaxed">{{ __('messages.application_subtitle') }}
                </p>
            </div>

            @if (session('success'))
                <div class="mb-6 rounded-3xl bg-emerald-500/10 border border-emerald-500/20 p-5 text-emerald-200">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="space-y-6">
                    <div class="p-6 rounded-3xl bg-slate-950/70 border border-white/10">
                        <h2 class="text-xl font-bold text-white mb-3">{{ __('messages.application_reason') }}</h2>
                        <p class="text-slate-400 leading-relaxed">{{ __('messages.application_reason_desc') }}</p>
                    </div>
                    <div class="p-6 rounded-3xl bg-slate-950/70 border border-white/10">
                        <h2 class="text-xl font-bold text-white mb-3">{{ __('messages.application_work_with_us') }}</h2>
                        <p class="text-slate-400 leading-relaxed">{{ __('messages.application_work_desc') }}</p>
                    </div>
                </div>

                <div class="glass rounded-3xl p-8 border border-white/10 shadow-2xl">
                    <h2 class="text-xl font-bold text-white mb-6">{{ __('messages.application_form_title') }}</h2>
                    <form action="{{ route('application.submit') }}" method="POST" enctype="multipart/form-data"
                        class="space-y-5">
                        @csrf
                        <div>
                            <label
                                class="block text-sm font-semibold text-slate-400 mb-2">{{ __('messages.full_name') }}</label>
                            <input type="text" name="name" value="{{ old('name') }}" required
                                class="w-full rounded-2xl bg-slate-900/50 border border-white/10 px-4 py-3 text-white focus:outline-none focus:border-indigo-500 text-sm">
                            @error('name')
                                <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label
                                class="block text-sm font-semibold text-slate-400 mb-2">{{ __('messages.email_address') }}</label>
                            <input type="email" name="email" value="{{ old('email') }}" required
                                class="w-full rounded-2xl bg-slate-900/50 border border-white/10 px-4 py-3 text-white focus:outline-none focus:border-indigo-500 text-sm">
                            @error('email')
                                <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label
                                class="block text-sm font-semibold text-slate-400 mb-2">{{ __('messages.phone_number') }}</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" required
                                class="w-full rounded-2xl bg-slate-900/50 border border-white/10 px-4 py-3 text-white focus:outline-none focus:border-indigo-500 text-sm">
                            @error('phone')
                                <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label
                                class="block text-sm font-semibold text-slate-400 mb-2">{{ __('messages.address') }}</label>
                            <textarea name="address" rows="3" required
                                class="w-full rounded-2xl bg-slate-900/50 border border-white/10 px-4 py-3 text-white focus:outline-none focus:border-indigo-500 text-sm resize-none">{{ old('address') }}</textarea>
                            @error('address')
                                <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label
                                class="block text-sm font-semibold text-slate-400 mb-2">{{ __('messages.your_message') }}</label>
                            <textarea name="message" rows="4"
                                class="w-full rounded-2xl bg-slate-900/50 border border-white/10 px-4 py-3 text-white focus:outline-none focus:border-indigo-500 text-sm resize-none">{{ old('message') }}</textarea>
                            @error('message')
                                <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label
                                class="block text-sm font-semibold text-slate-400 mb-2">{{ __('messages.upload_cv') }}</label>
                            <input type="file" name="cv" accept=".pdf,.doc,.docx" required
                                class="w-full text-slate-200 text-sm file:rounded-xl file:bg-indigo-600 file:text-white file:px-4 file:py-2 file:border-0 file:shadow-lg file:shadow-indigo-500/20">
                            @error('cv')
                                <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                        <button type="submit"
                            class="w-full py-3 rounded-2xl bg-gradient-to-r from-indigo-500 to-purple-600 text-white font-bold transition-all hover:shadow-lg hover:shadow-indigo-500/20">Başvuruyu
                            {{ __('messages.send_application') }}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
