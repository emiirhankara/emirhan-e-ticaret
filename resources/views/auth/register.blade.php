@extends('layouts.app')

@section('title', 'Register - HoltIQ')

@section('content')
    <div class="flex flex-col items-center justify-center min-h-[70vh]">
        <div class="w-full max-w-md p-8 rounded-2xl glass shadow-2xl relative overflow-hidden">
            <!-- Decorative Ambient Light -->
            <div class="absolute -top-16 -left-16 w-32 h-32 bg-indigo-500/10 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-16 -right-16 w-32 h-32 bg-purple-500/10 rounded-full blur-3xl"></div>

            <div class="text-center mb-8 relative">
                <h2 class="text-3xl font-extrabold text-white tracking-tight">Hesap Oluştur</h2>
                <p class="text-slate-400 mt-2 text-sm">Premium ürünleri keşfetmek için HoltIQ'ya katılın</p>
            </div>

            <form action="{{ route('register') }}" method="POST" class="space-y-5 relative">
                @csrf

                <!-- Name -->
                <div>
                    <label for="name"
                        class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">ADI SOYADI</label>
                    <div class="relative">
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                            autocomplete="name"
                            class="w-full px-4 py-3 bg-slate-900/50 border border-white/10 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500/30 transition-all"
                            placeholder="John Doe">
                    </div>
                    @error('name')
                        <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email Addresi -->
                <div>
                    <label for="email"
                        class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Email
                        Addresi</label>
                    <div class="relative">
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required
                            autocomplete="username"
                            class="w-full px-4 py-3 bg-slate-900/50 border border-white/10 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500/30 transition-all"
                            placeholder="name@example.com">
                    </div>
                    @error('email')
                        <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Parola-->
                <div>
                    <label for="password"
                        class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Parola</label>
                    <div class="relative">
                        <input id="password" type="password" name="password" required autocomplete="new-password"
                            class="w-full px-4 py-3 bg-slate-900/50 border border-white/10 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500/30 transition-all"
                            placeholder="Minimum 8 characters">
                    </div>
                    @error('password')
                        <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- parolayı onayla -->
                <div>
                    <label for="password_confirmation"
                        class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Parolayı
                        Onayla</label>
                    <div class="relative">
                        <input id="password_confirmation" type="password" name="password_confirmation" required
                            autocomplete="new-password"
                            class="w-full px-4 py-3 bg-slate-900/50 border border-white/10 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500/30 transition-all"
                            placeholder="Parolayı yeniden girin">
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="pt-2">
                    <button type="submit"
                        class="w-full py-3.5 px-4 bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white font-semibold rounded-xl shadow-lg shadow-indigo-500/20 hover:shadow-indigo-500/30 hover:scale-[1.01] active:scale-[0.99] transition-all cursor-pointer">
                        Create Account
                    </button>
                </div>
            </form>

            <div class="mt-6 text-center border-t border-white/5 pt-5 text-sm">
                <span class="text-slate-400">Zaten hesap var mı?</span>
                <a href="{{ route('login') }}"
                    class="font-semibold text-indigo-400 hover:text-indigo-300 transition-colors ml-1">Giriş yap</a>
            </div>
        </div>
    </div>
@endsection
