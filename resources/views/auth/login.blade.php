@extends('layouts.app')

@section('title', 'Login - HoltIQ')

@section('content')
    <div class="flex flex-col items-center justify-center min-h-[70vh]">
        <div class="w-full max-w-md p-8 rounded-2xl glass shadow-2xl relative overflow-hidden">
            <!-- Decorative Ambient Light -->
            <div class="absolute -top-16 -left-16 w-32 h-32 bg-indigo-500/10 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-16 -right-16 w-32 h-32 bg-purple-500/10 rounded-full blur-3xl"></div>

            <!-- Login Form Section -->
            <div id="login-section" class="transition-all duration-300 relative">
                <div class="text-center mb-8">
                    <h2 class="text-3xl font-extrabold text-white tracking-tight">HOŞGELDİNİZ</h2>
                    <p class="text-slate-400 mt-2 text-sm">Lütfen alışveriş yolculuğunu sürdürmek için giriş yapın</p>
                </div>

                <form action="{{ route('login') }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- Email Address -->
                    <div>
                        <label for="email"
                            class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Email
                            Adresi</label>
                        <div class="relative">
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                                autofocus autocomplete="username"
                                class="w-full px-4 py-3 bg-slate-900/50 border border-white/10 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500/30 transition-all"
                                placeholder="name@example.com">
                        </div>
                        @error('email')
                            <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label for="password"
                                class="text-xs font-semibold uppercase tracking-wider text-slate-400">PAROLA</label>
                            <button type="button" id="show-forgot-btn"
                                class="text-xs font-semibold text-indigo-400 hover:text-indigo-300 transition-colors cursor-pointer focus:outline-none">Şifremi
                                Unuttum?</button>
                        </div>
                        <div class="relative">
                            <input id="password" type="password" name="password" required autocomplete="current-password"
                                class="w-full px-4 py-3 bg-slate-900/50 border border-white/10 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500/30 transition-all"
                                placeholder="••••••••">
                        </div>
                        @error('password')
                            <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- beni hatırla -->
                    <div class="flex items-center justify-between">
                        <label class="inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="remember" class="sr-only peer">
                            <div
                                class="w-9 h-5 bg-slate-800 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-indigo-600 relative">
                            </div>
                            <span class="ms-3 text-sm font-medium text-slate-400 select-none">Beni Hatırla</span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <div>
                        <button type="submit"
                            class="w-full py-3.5 px-4 bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white font-semibold rounded-xl shadow-lg shadow-indigo-500/20 hover:shadow-indigo-500/30 hover:scale-[1.01] active:scale-[0.99] transition-all cursor-pointer">
                            Giriş Yap
                        </button>
                    </div>
                </form>

                <div class="mt-8 text-center border-t border-white/5 pt-6 text-sm">
                    <span class="text-slate-400">Hesap yok mu?</span>
                    <a href="{{ route('register') }}"
                        class="font-semibold text-indigo-400 hover:text-indigo-300 transition-colors ml-1">
                        Hesap Oluştur
                    </a>
                </div>
            </div>

            <div id="forgot-section" class="hidden transition-all duration-300 relative">

                <!-- adım 1: E-posta Adresi Gir -->
                <div id="forgot-step-1" class="space-y-6">
                    <div class="text-center mb-8">
                        <h2 class="text-3xl font-extrabold text-white tracking-tight">Şifremi Unuttum</h2>
                        <p class="text-slate-400 mt-2 text-sm">Şifrenizi sıfırlamak için kayıtlı e-posta adresinizi girin.
                        </p>
                    </div>

                    <div id="step-1-error"
                        class="hidden glass border-red-500/30 bg-red-500/10 text-red-300 px-4 py-3 rounded-xl text-xs">
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label for="forgot-email"
                                class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">E-posta
                                Adresi</label>
                            <input id="forgot-email" type="email" required
                                class="w-full px-4 py-3 bg-slate-900/50 border border-white/10 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500/30 transition-all"
                                placeholder="name@example.com">
                        </div>
                        <button type="button" id="send-code-btn"
                            class="w-full py-3.5 px-4 bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white font-semibold rounded-xl shadow-lg shadow-indigo-500/20 hover:shadow-indigo-500/30 hover:scale-[1.01] active:scale-[0.99] transition-all cursor-pointer">
                            Kod Gönder
                        </button>
                    </div>

                    <div class="text-center pt-4 text-sm border-t border-white/5">
                        <button type="button" id="back-to-login-btn"
                            class="font-semibold text-indigo-400 hover:text-indigo-300 transition-colors cursor-pointer">Giriş
                            Ekranına Dön</button>
                    </div>
                </div>

                <!-- adım 2: Kodu Doğrula -->
                <div id="forgot-step-2" class="hidden space-y-6">
                    <div class="text-center mb-8">
                        <h2 class="text-3xl font-extrabold text-white tracking-tight">Kodu Doğrula</h2>
                        <p class="text-slate-400 mt-2 text-sm">Lütfen e-postanıza gönderilen 5 haneli sıfırlama kodunu
                            girin.</p>
                    </div>

                    <!-- Simulated Email Toast Code for local testing -->
                    <div id="simulated-code-alert"
                        class="glass border-indigo-500/30 bg-indigo-500/10 text-indigo-300 px-4 py-3 rounded-xl text-xs space-y-1">
                        <div class="font-bold flex items-center gap-1">
                            <span>📧</span> Simüle Edilen E-posta Alındı:
                        </div>
                        <div>Şifre sıfırlama kodunuz: <span id="simulated-code"
                                class="font-mono text-base font-extrabold text-white bg-white/10 px-2 py-0.5 rounded tracking-widest ml-1 glow-green">12345</span>
                        </div>
                    </div>

                    <div id="step-2-error"
                        class="hidden glass border-red-500/30 bg-red-500/10 text-red-300 px-4 py-3 rounded-xl text-xs">
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label for="verification-code"
                                class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">5 Haneli
                                Kod</label>
                            <input id="verification-code" type="text" maxlength="5" pattern="[0-9]{5}" required
                                class="w-full px-4 py-3 bg-slate-900/50 border border-white/10 rounded-xl text-white text-center font-mono text-xl tracking-widest placeholder-slate-600 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500/30 transition-all"
                                placeholder="•••••">
                        </div>
                        <button type="button" id="verify-code-btn"
                            class="w-full py-3.5 px-4 bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white font-semibold rounded-xl shadow-lg shadow-indigo-500/20 hover:shadow-indigo-500/30 hover:scale-[1.01] active:scale-[0.99] transition-all cursor-pointer">
                            Kodu Doğrula
                        </button>
                    </div>

                    <div class="text-center pt-4 text-sm border-t border-white/5">
                        <button type="button" id="back-to-step-1-btn"
                            class="font-semibold text-indigo-400 hover:text-indigo-300 transition-colors cursor-pointer">Geri
                            Dön</button>
                    </div>
                </div>

                <!-- adım 3: Yeni Şifre Oluştur -->
                <div id="forgot-step-3" class="hidden space-y-6">
                    <div class="text-center mb-8">
                        <h2 class="text-3xl font-extrabold text-white tracking-tight">Yeni Şifre</h2>
                        <p class="text-slate-400 mt-2 text-sm">Lütfen hesabınız için yeni bir şifre girin.</p>
                    </div>

                    <div id="step-3-error"
                        class="hidden glass border-red-500/30 bg-red-500/10 text-red-300 px-4 py-3 rounded-xl text-xs">
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label for="new-password"
                                class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Yeni
                                Şifre</label>
                            <input id="new-password" type="password" required
                                class="w-full px-4 py-3 bg-slate-900/50 border border-white/10 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500/30 transition-all"
                                placeholder="••••••••">
                        </div>
                        <div>
                            <label for="new-password-confirm"
                                class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Yeni Şifre
                                (Tekrar)</label>
                            <input id="new-password-confirm" type="password" required
                                class="w-full px-4 py-3 bg-slate-900/50 border border-white/10 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500/30 transition-all"
                                placeholder="••••••••">
                        </div>
                        <button type="button" id="reset-password-btn"
                            class="w-full py-3.5 px-4 bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white font-semibold rounded-xl shadow-lg shadow-indigo-500/20 hover:shadow-indigo-500/30 hover:scale-[1.01] active:scale-[0.99] transition-all cursor-pointer">
                            Şifreyi Güncelle
                        </button>
                    </div>

                    <div class="text-center pt-4 text-sm border-t border-white/5">
                        <button type="button" id="back-to-login-from-step-3-btn"
                            class="font-semibold text-indigo-400 hover:text-indigo-300 transition-colors cursor-pointer">Giriş
                            Ekranına Dön</button>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const loginSection = document.getElementById('login-section');
            const forgotSection = document.getElementById('forgot-section');

            const showForgotBtn = document.getElementById('show-forgot-btn');
            const backToLoginBtn = document.getElementById('back-to-login-btn');
            const backToLoginFromStep3Btn = document.getElementById('back-to-login-from-step-3-btn');
            const backToStep1Btn = document.getElementById('back-to-step-1-btn');

            const forgotStep1 = document.getElementById('forgot-step-1');
            const forgotStep2 = document.getElementById('forgot-step-2');
            const forgotStep3 = document.getElementById('forgot-step-3');

            const sendCodeBtn = document.getElementById('send-code-btn');
            const verifyCodeBtn = document.getElementById('verify-code-btn');
            const resetPasswordBtn = document.getElementById('reset-password-btn');

            const forgotEmail = document.getElementById('forgot-email');
            const verificationCode = document.getElementById('verification-code');
            const newPassword = document.getElementById('new-password');
            const newPasswordConfirm = document.getElementById('new-password-confirm');

            const step1Error = document.getElementById('step-1-error');
            const step2Error = document.getElementById('step-2-error');
            const step3Error = document.getElementById('step-3-error');

            const simulatedCodeAlert = document.getElementById('simulated-code-alert');
            const simulatedCode = document.getElementById('simulated-code');

            // CSRF jetonu
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            // Bölüm geçişlerini yöneten yardımcı fonksiyon
            function showSection(showEl, hideEl) {
                hideEl.classList.add('opacity-0');
                setTimeout(() => {
                    hideEl.classList.add('hidden');
                    showEl.classList.remove('hidden');
                    showEl.classList.remove('opacity-0');
                    showEl.classList.add('opacity-100');
                }, 150);
            }

            // Hata mesajlarını sıfırla
            function clearErrors() {
                step1Error.classList.add('hidden');
                step1Error.textContent = '';
                step2Error.classList.add('hidden');
                step2Error.textContent = '';
                step3Error.classList.add('hidden');
                step3Error.textContent = '';
            }

            // Şifre unuttum bölümüne geç
            showForgotBtn.addEventListener('click', () => {
                clearErrors();
                // Reset steps
                forgotStep1.classList.remove('hidden');
                forgotStep2.classList.add('hidden');
                forgotStep3.classList.add('hidden');
                showSection(forgotSection, loginSection);
            });

            // Giriş bölümüne dön
            backToLoginBtn.addEventListener('click', () => {
                showSection(loginSection, forgotSection);
            });

            backToLoginFromStep3Btn.addEventListener('click', () => {
                showSection(loginSection, forgotSection);
            });

            // 2. adımdan 1. adıma geri dön
            backToStep1Btn.addEventListener('click', () => {
                clearErrors();
                showSection(forgotStep1, forgotStep2);
            });

            // Adım 1: Kod gönder
            sendCodeBtn.addEventListener('click', async () => {
                clearErrors();
                const email = forgotEmail.value.trim();
                if (!email) {
                    step1Error.textContent = 'Lütfen geçerli bir e-posta adresi girin.';
                    step1Error.classList.remove('hidden');
                    return;
                }

                sendCodeBtn.disabled = true;
                sendCodeBtn.textContent = 'Gönderiliyor...';

                try {
                    const response = await fetch('{{ route('password.send-code') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            email: email
                        })
                    });
                    const data = await response.json();

                    if (data.success) {
                        // Doğrulama adımını göster
                        simulatedCode.textContent = data.code;
                        showSection(forgotStep2, forgotStep1);
                        verificationCode.value = '';
                        verificationCode.focus();
                    } else {
                        step1Error.textContent = data.message;
                        step1Error.classList.remove('hidden');
                    }
                } catch (error) {
                    step1Error.textContent = 'Bir hata oluştu. Lütfen tekrar deneyin.';
                    step1Error.classList.remove('hidden');
                } finally {
                    sendCodeBtn.disabled = false;
                    sendCodeBtn.textContent = 'Kod Gönder';
                }
            });

            // Adım 2: Kodu doğrula
            verifyCodeBtn.addEventListener('click', async () => {
                clearErrors();
                const code = verificationCode.value.trim();
                if (code.length !== 5) {
                    step2Error.textContent = 'Lütfen 5 haneli kodu girin.';
                    step2Error.classList.remove('hidden');
                    return;
                }

                verifyCodeBtn.disabled = true;
                verifyCodeBtn.textContent = 'Doğrulanıyor...';

                try {
                    const response = await fetch('{{ route('password.verify-code') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            code: code
                        })
                    });
                    const data = await response.json();

                    if (data.success) {
                        showSection(forgotStep3, forgotStep2);
                        newPassword.value = '';
                        newPasswordConfirm.value = '';
                        newPassword.focus();
                    } else {
                        step2Error.textContent = data.message;
                        step2Error.classList.remove('hidden');
                    }
                } catch (error) {
                    step2Error.textContent = 'Bir hata oluştu. Lütfen tekrar deneyin.';
                    step2Error.classList.remove('hidden');
                } finally {
                    verifyCodeBtn.disabled = false;
                    verifyCodeBtn.textContent = 'Kodu Doğrula';
                }
            });

            // Adım 3: Şifreyi sıfırla
            resetPasswordBtn.addEventListener('click', async () => {
                clearErrors();
                const password = newPassword.value;
                const confirm = newPasswordConfirm.value;

                if (password.length < 8) {
                    step3Error.textContent = 'Şifre en az 8 karakter olmalıdır.';
                    step3Error.classList.remove('hidden');
                    return;
                }

                if (password !== confirm) {
                    step3Error.textContent = 'Şifreler uyuşmuyor.';
                    step3Error.classList.remove('hidden');
                    return;
                }

                resetPasswordBtn.disabled = true;
                resetPasswordBtn.textContent = 'Güncelleniyor...';

                try {
                    const response = await fetch('{{ route('password.update-password') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            password: password,
                            password_confirmation: confirm
                        })
                    });
                    const data = await response.json();

                    if (data.success) {
                        // Başarı bildirimi göster
                        // E-postayı giriş formuna aktar
                        document.getElementById('email').value = forgotEmail.value;

                        // Ana sayfa düzeninde güzel bir başarı bildirimi göster
                        const existingAlert = loginSection.querySelector('.success-alert');
                        if (existingAlert) {
                            existingAlert.remove();
                        }

                        const alertContainer = document.createElement('div');
                        alertContainer.className =
                            'success-alert glass border-green-500/30 bg-green-500/10 text-green-300 px-6 py-4 rounded-2xl flex items-center justify-between shadow-lg mb-6';
                        alertContainer.innerHTML = `
                    <div class="flex items-center gap-3">
                        <span class="text-green-400">✓</span>
                        <span class="text-sm font-medium">${data.message}</span>
                    </div>
                `;

                        // Giriş formuna bildirim kutusu ekle
                        loginSection.insertBefore(alertContainer, loginSection.firstChild);

                        // Giriş bölümüne geri dön
                        showSection(loginSection, forgotSection);
                    } else {
                        step3Error.textContent = data.message;
                        step3Error.classList.remove('hidden');
                    }
                } catch (error) {
                    step3Error.textContent = 'Bir hata oluştu. Lütfen tekrar deneyin.';
                    step3Error.classList.remove('hidden');
                } finally {
                    resetPasswordBtn.disabled = false;
                    resetPasswordBtn.textContent = 'Şifreyi Güncelle';
                }
            });
        });
    </script>
@endsection
