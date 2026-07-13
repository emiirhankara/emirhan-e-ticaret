<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'HoltIQ - Premium E-Commerce')</title>

    <!-- Google Fonts: Outfit & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Tailwind & JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
@keyframes gradient-move {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

@keyframes text-shine {
    0% { background-position: 0% center; }
    100% { background-position: 200% center; }
}

/* Animasyon sınıfları */
.animate-gradient-slow {
    background-size: 200% 200%;
    animation: gradient-move 10s ease infinite;
}

.animate-text-shine {
    background: linear-gradient(90deg, #fff, #a5b4fc, #fff);
    background-size: 200% auto;
    background-clip: text;
    -webkit-background-clip: text;
    color: transparent;
    animation: text-shine 3s linear infinite;
}

        body {
            font-family: 'Outfit', 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
            min-height: 100vh;
            color: #f8fafc;
            overflow-x: hidden;
        }

        .glass {
            background: rgba(30, 41, 59, 0.45);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .glow-green {
            box-shadow: 0 0 15px rgba(34, 197, 94, 0.6);
        }

        .glow-red {
            box-shadow: 0 0 15px rgba(239, 68, 68, 0.6);
        }

        [x-cloak] {
            display: none !important;
        }
    </style>
</head>
<!-- Bu kod, dil seçeneği menüsünün açılıp kapanmasını sağlayan Alpine.js kütüphanesini yükler. -->
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

<body class="antialiased min-h-screen flex flex-col">
    <!-- Navigation -->
    <nav class="sticky top-0 z-50 w-full glass border-b border-white/5 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Logo -->
                <div class="flex-shrink-0">
                    <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                        <span
                            class="text-2xl font-extrabold bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400 bg-clip-text text-transparent tracking-wide group-hover:scale-105 transition-transform duration-300">
                            HoltIQ
                        </span>
                        <span
                            class="text-xs uppercase bg-white/10 px-2 py-0.5 rounded text-indigo-300 border border-white/5 tracking-wider font-semibold">MAĞAZA
                        </span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden md:flex items-center gap-6">
                    <a href="{{ route('home') }}"
                        class="text-sm font-semibold text-slate-100 hover:text-white transition-colors">{{ __('messages.home') }}</a>

                    <!-- Products Dropdown (General-style categories like Hakkımızda) -->
                    <div class="relative group">
                        <a href="{{ route('products.index') }}"
                            class="flex items-center gap-1 text-sm font-semibold text-slate-100 hover:text-white transition-colors py-2">
                            {{ __('messages.products') }}
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-4 w-4 transition-transform group-hover:rotate-180" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </a>
                        <div
                            class="absolute top-full left-0 w-80 rounded-xl bg-slate-800 border border-white/10 shadow-2xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50 overflow-hidden">
                            <div class="p-4 grid gap-3">
                                <a href="{{ route('products.index') }}"
                                    class="block px-3 py-2 text-sm text-slate-300 hover:bg-white/5 hover:text-white transition-colors rounded">{{ __('messages.all_products') }}</a>
                                @if (isset($globalProductCategories) && $globalProductCategories->count() > 0)
                                    @foreach ($globalProductCategories as $cat)
                                        <div class="px-3 py-2 rounded hover:bg-white/2">
                                            <div
                                                class="text-[11px] font-bold text-indigo-400 uppercase tracking-wider mb-1">
                                                {{ $cat->name }}</div>
                                            @if ($cat->children->count() > 0)
                                                <div class="grid gap-1">
                                                    @foreach ($cat->children as $subcat)
                                                        <a href="{{ route('products.index', ['category' => $cat->name, 'subcategory' => $subcat->name]) }}"
                                                            class="text-sm text-slate-300 hover:text-white transition-colors">{{ $subcat->name }}</a>
                                                    @endforeach
                                                </div>
                                            @else
                                                <a href="{{ route('products.index', ['category' => $cat->name]) }}"
                                                    class="text-sm text-slate-300 hover:text-white transition-colors">Kategoriye
                                                    Git</a>
                                            @endif
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- About Us Dropdown -->
                    <div class="relative group">
                        <a href="{{ route('about') }}"
                            class="flex items-center gap-1 text-sm font-semibold text-slate-100 hover:text-white transition-colors py-2">
                            {{ __('messages.about') }}
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-4 w-4 transition-transform group-hover:rotate-180" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </a>
                        <div
                            class="absolute top-full left-0 w-64 rounded-xl bg-slate-800 border border-white/10 shadow-2xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50 overflow-hidden">
                            <a href="{{ route('about') }}"
                                class="block px-4 py-3 text-sm text-slate-300 hover:bg-white/5 hover:text-white transition-colors border-b border-white/5">{{ __('messages.about_general') }}</a>
                            <a href="{{ route('about', ['category' => 'is-birlikleri']) }}"
                                class="block px-4 py-3 text-sm text-slate-300 hover:bg-white/5 hover:text-white transition-colors border-b border-white/5">{{ __('messages.partnerships') }}</a>
                            @if (isset($globalAboutCategories) && $globalAboutCategories->count() > 0)
                                @foreach ($globalAboutCategories as $cat)
                                    <div
                                        class="px-4 py-2 text-[10px] font-bold text-indigo-400 uppercase tracking-wider border-b border-white/5 bg-slate-900/30">
                                        {{ $cat->name }}
                                    </div>
                                    @if ($cat->children->count() > 0)
                                        @foreach ($cat->children as $subcat)
                                            <div class="group/page relative">
                                                <a href="{{ route('about', ['subcategory' => $subcat->slug]) }}"
                                                    class="block px-6 py-2 text-sm text-slate-400 hover:bg-white/5 hover:text-white transition-colors cursor-pointer flex justify-between items-center border-b border-white/5 last:border-0">
                                                    {{ $subcat->name }}
                                                    @if ($subcat->pages && $subcat->pages->count() > 0)
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3"
                                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2" d="M9 5l7 7-7 7" />
                                                        </svg>
                                                    @endif
                                                </a>
                                                @if ($subcat->pages && $subcat->pages->count() > 0)
                                                    <div
                                                        class="absolute top-0 left-full ml-0 w-48 rounded-xl bg-slate-800 border border-white/10 shadow-2xl opacity-0 invisible group-hover/page:opacity-100 group-hover/page:visible transition-all duration-300 z-50 overflow-hidden">
                                                        @foreach ($subcat->pages as $page)
                                                            <a href="{{ route('pages.show', $page->slug) }}"
                                                                class="block px-4 py-2.5 text-xs text-slate-300 hover:bg-white/5 hover:text-white transition-colors border-b border-white/5 last:border-0">
                                                                {{ $page->title }}
                                                            </a>
                                                        @endforeach
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                    @endif
                                @endforeach
                            @endif
                        </div>
                    </div>

                    <a href="{{ route('contact.index') }}"
                        class="text-sm font-semibold text-slate-100 hover:text-white transition-colors">{{ __('messages.contact') }}</a>
                </div>

                <!-- Right Menu: Cart, Language Switcher and Auth Buttons -->
                <div class="flex items-center gap-4">
                    <!-- Shopping Cart Widget -->
                    <div class="relative flex items-center">
                        <a href="{{ route('cart.index') }}"
                            class="flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/5 border border-white/5 hover:bg-white/10 text-slate-300 hover:text-white transition-all cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-indigo-400" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            <span class="text-xs font-semibold uppercase tracking-wider hidden sm:inline">
                                {{ __('messages.my_cart') }}
                            </span>
                            <span id="cart-badge"
                                class="{{ count(session('cart', [])) > 0 ? '' : 'hidden' }} flex items-center justify-center min-w-5 h-5 px-1.5 text-[10px] font-extrabold bg-pink-500 text-white rounded-full border border-slate-900 shadow-md">
                                {{ count(session('cart', [])) }}
                            </span>
                        </a>
                    </div>
                    <div x-data="{ open: false }" class="relative" @click.outside="open = false">

                        <button @click="open = !open"
                            class="px-3 py-2 rounded-xl bg-white/5 border border-white/10 text-xs font-semibold text-slate-300 hover:text-white transition-all flex items-center gap-1">
                            {{ strtoupper(app()->getLocale()) }}
                        </button>

                        <div x-show="open" x-cloak
                            class="absolute right-0 mt-2 w-28 overflow-hidden rounded-xl border border-white/10 bg-slate-900 shadow-xl z-[999]">
                            <a href="{{ route('lang.switch', 'tr') }}"
                                class="block px-4 py-2 text-xs text-slate-300 hover:bg-white/5 hover:text-white">Türkçe</a>
                            <a href="{{ route('lang.switch', 'en') }}"
                                class="block px-4 py-2 text-xs text-slate-300 hover:bg-white/5 hover:text-white">English</a>
                        </div>
                    </div>
                    <!-- User Profile Dropdown -->
                    @auth
                        <div class="relative group">
                            <button
                                class="flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white/5 border border-white/5 hover:bg-white/10 text-slate-300 hover:text-white transition-all cursor-pointer focus:outline-none">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-indigo-400" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                <span class="text-sm font-semibold">
                                    {{ auth()->user()->name }}
                                </span>
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="h-4 w-4 transition-transform group-hover:rotate-180" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div
                                class="absolute top-full right-0 mt-2 w-48 rounded-xl bg-slate-800 border border-white/10 shadow-2xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50 overflow-hidden">
                                <div class="p-2 grid gap-1">
                                    <a href="{{ route('orders.index') }}"
                                        class="block px-4 py-2.5 text-sm text-slate-300 hover:bg-white/5 hover:text-white transition-colors rounded-lg">
                                        {{ __('messages.orders') }}
                                    </a>
                                    <form action="{{ route('logout') }}" method="POST" class="block w-full">
                                        @csrf
                                        <button type="submit"
                                            class="w-full text-left px-4 py-2.5 text-sm text-rose-400 hover:bg-white/5 hover:text-rose-300 transition-colors rounded-lg focus:outline-none cursor-pointer">
                                            {{ __('messages.logout') }}
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}"
                            class="text-sm font-semibold text-slate-100 hover:text-white transition-colors">
                            {{ __('messages.login') }}
                        </a>
                        <a href="{{ route('register') }}"
                            class="px-4 py-2 text-sm font-semibold text-white bg-gradient-to-r from-indigo-500 to-purple-600 rounded-xl hover:from-indigo-600 hover:to-purple-700 transition-all shadow-md">
                            {{ __('messages.register') }}
                        </a>
                    @endauth
                </div>
            </div>
        </div>

        @if (session('success'))
            <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-6">
                <div
                    class="glass border-green-500/30 bg-green-500/10 text-green-300 px-6 py-4 rounded-2xl flex items-center justify-between shadow-lg">
                    <div class="flex items-center gap-3">
                        <span class="text-green-400">✓</span>
                        <span class="text-sm font-medium">{{ session('success') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()"
                        class="text-green-400 hover:text-green-200 font-bold text-lg cursor-pointer">&times;</button>
                </div>
            </div>
        @endif
        @if (session('error'))
            <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-6">
                <div
                    class="glass border-red-500/30 bg-red-500/10 text-red-300 px-6 py-4 rounded-2xl flex items-center justify-between shadow-lg">
                    <div class="flex items-center gap-3">
                        <span class="text-red-400">⚠</span>
                        <span class="text-sm font-medium">{{ session('error') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()"
                        class="text-red-400 hover:text-red-200 font-bold text-lg cursor-pointer">&times;</button>
                </div>
            </div>
        @endif

        <script>
            // Kalp atışı: giriş yapmış kullanıcıyı düzenli olarak çevrimiçi olarak işaretle
            function sendHeartbeat() {
                fetch('{{ route('heartbeat') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                }).catch(err => console.debug('heartbeat failed', err));
            }

            // Giriş yapmış sayfalarda her 15 saniyede bir canlı sinyal başlat
            @auth
            sendHeartbeat();
            setInterval(sendHeartbeat, 15000);
            window.addEventListener('beforeunload', function() {
                navigator.sendBeacon('{{ route('heartbeat.offline') }}');
            });
            @endauth
        </script>

        <!-- Main Content Area -->
        <main
            class="py-12 {{ request()->routeIs('admin.dashboard') ? 'max-w-screen-2xl' : 'max-w-7xl' }} mx-auto w-full px-4 sm:px-6 lg:px-8 flex-1">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="mt-auto py-8 border-t border-white/5 text-center text-sm text-slate-500 bg-slate-950/20">
            <p>&copy; {{ date('Y') }} HoltIQ verilierinizi Etik ve Yasal kanunlara uygun şekilde işler. </p>
        </footer>

        <!-- Beautiful Product Details Modal -->
        <div id="details-modal"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md hidden transition-all duration-300 opacity-0">
            <div class="glass w-full max-w-lg p-6 sm:p-8 rounded-2xl relative shadow-2xl overflow-hidden scale-95 transition-all duration-300"
                id="modal-container">
                <!-- Decorative blur element -->
                <div class="absolute -top-24 -left-24 w-48 h-48 bg-indigo-500/10 rounded-full blur-3xl"></div>
                <div class="absolute -bottom-24 -right-24 w-48 h-48 bg-purple-500/10 rounded-full blur-3xl">
                </div>

                <!-- Close Button -->
                <button onclick="closeDetailsModal()"
                    class="absolute top-4 right-4 text-slate-400 hover:text-white text-2xl font-bold transition-colors cursor-pointer z-10">&times;</button>

                <div class="flex flex-col gap-6 relative">
                    <!-- Image Frame -->
                    <div
                        class="w-full h-56 bg-slate-900 rounded-xl overflow-hidden flex items-center justify-center border border-white/5">
                        <img id="modal-image" src="" alt="Ürün Resmi"
                            class="w-full h-full object-cover hidden">
                        <div id="modal-image-placeholder"
                            class="w-full h-full bg-gradient-to-br from-indigo-500/10 to-purple-600/10 flex items-center justify-center flex-col gap-2">
                            @include('components.icon', [
                                'name' => 'bag',
                                'class' => 'text-5xl inline-block',
                            ])
                            <span id="modal-size-badge"
                                class="text-xs bg-indigo-500/20 text-indigo-300 border border-indigo-500/20 px-2 py-0.5 rounded font-semibold"></span>
                        </div>
                    </div>

                    <!-- Details -->
                    <div class="space-y-4">
                        <div class="flex justify-between items-start gap-4">
                            <h2 id="modal-title" class="text-2xl font-extrabold text-white"></h2>
                            <div class="text-right">
                                <div id="modal-price-container"></div>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4 border-t border-white/5 pt-3">
                            <div>
                                <h4 class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1">
                                    Ürün
                                    Boyutları</h4>
                                <p id="modal-dimensions" class="text-sm text-slate-200 font-medium"></p>
                            </div>
                            <div>
                                <h4 class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1">
                                    Kategori
                                </h4>
                                <p id="modal-category" class="text-sm text-slate-200 font-medium capitalize">
                                </p>
                            </div>
                        </div>

                        <div class="border-t border-white/5 pt-3">
                            <h4 class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1">Ürün
                                Açıklaması
                            </h4>
                            <p id="modal-description" class="text-sm text-slate-300 leading-relaxed"></p>
                        </div>

                        <div id="modal-features-container" class="border-t border-white/5 pt-3 hidden">
                            <h4 class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">
                                Özellikler</h4>
                            <div id="modal-features-list" class="flex flex-wrap gap-2"></div>
                        </div>
                    </div>

                    <!-- Modal Action -->
                    <div class="pt-2 border-t border-white/5">
                        <button id="modal-add-btn"
                            class="w-full py-3.5 bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white font-bold rounded-xl shadow-lg shadow-indigo-500/20 transition-all active:scale-[0.98] cursor-pointer">
                            {{ __('messages.add_to_cart') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dynamic Custom Toast Notification Element -->
        <div id="toast"
            class="fixed bottom-6 right-6 z-50 glass px-5 py-3.5 rounded-xl border border-green-500/30 bg-green-500/10 text-green-300 font-medium shadow-2xl flex items-center gap-3 translate-y-10 opacity-0 pointer-events-none transition-all duration-300">
            <span class="text-lg">✓</span>
            <span id="toast-message">Sepete başarıyla eklendi!</span>
        </div>

        <!-- Global Scripts -->
        <script>
            window.updateNavbarCartCount = function(count) {
                const badge = document.getElementById('cart-badge');
                if (badge) {
                    if (count > 0) {
                        badge.textContent = count;
                        badge.classList.remove('hidden');
                    } else {
                        badge.classList.add('hidden');
                    }
                }
            };

            // Modal açma işlevleri
            function openDetailsModal(product) {
                const modal = document.getElementById('details-modal');
                const container = document.getElementById('modal-container');

                document.getElementById('modal-title').textContent = product.name;

                // Kampanya aktifse indirimli fiyatı hesapla
                const priceContainer = document.getElementById('modal-price-container');
                const price = parseFloat(product.price);
                if (product.is_campaign && product.discount_rate > 0) {
                    const discPrice = price * (1 - product.discount_rate / 100);
                    priceContainer.innerHTML = `
                    <span class="text-slate-500 line-through text-xs font-medium mr-2">${price.toFixed(2)} TL</span>
                    <span class="text-xl font-black text-indigo-400">${discPrice.toFixed(2)} TL</span>
                `;
                } else {
                    priceContainer.innerHTML = `
                    <span class="text-xl font-black text-indigo-400">${price.toFixed(2)} TL</span>
                `;
                }

                document.getElementById('modal-description').textContent = product.description ||
                    'Bu ürün için açıklama bulunmuyor.';
                document.getElementById('modal-category').textContent = (product.category || 'Belirtilmemiş') + (product
                    .subcategory ? ' / ' + product.subcategory : '');

                const dimEl = document.getElementById('modal-dimensions');
                const badgeEl = document.getElementById('modal-size-badge');
                if (product.width && product.height) {
                    const sizeStr = product.width + ' x ' + product.height + ' cm';
                    dimEl.textContent = sizeStr;
                    badgeEl.textContent = sizeStr;
                    badgeEl.classList.remove('hidden');
                } else {
                    dimEl.textContent = 'Belirtilmemiş';
                    badgeEl.classList.add('hidden');
                }

                const imgEl = document.getElementById('modal-image');
                const placeholderEl = document.getElementById('modal-image-placeholder');
                if (product.image_path) {
                    imgEl.src = '/' + product.image_path;
                    imgEl.classList.remove('hidden');
                    placeholderEl.classList.add('hidden');
                } else {
                    imgEl.src = '';
                    imgEl.classList.remove('hidden');
                    placeholderEl.classList.add('hidden');
                }

                const featuresContainer = document.getElementById('modal-features-container');
                const featuresList = document.getElementById('modal-features-list');
                if (product.features && Object.keys(product.features).length > 0) {
                    featuresList.innerHTML = '';
                    Object.keys(product.features).forEach(key => {
                        featuresList.innerHTML += `
                        <div class="flex flex-col bg-slate-900/50 px-3 py-2 rounded-xl border border-white/5">
                            <span class="text-[10px] text-slate-500 font-bold uppercase tracking-wider">${key}</span>
                            <span class="text-sm font-semibold text-slate-300">${product.features[key]}</span>
                        </div>
                    `;
                    });
                    featuresContainer.classList.remove('hidden');
                } else {
                    featuresContainer.classList.add('hidden');
                }

                document.getElementById('modal-add-btn').onclick = () => {
                    addToCart(product.id);
                    closeDetailsModal();
                };

                modal.classList.remove('hidden');
                setTimeout(() => {
                    modal.classList.remove('opacity-0');
                    container.classList.remove('scale-95');
                }, 50);
            }

            function closeDetailsModal() {
                const modal = document.getElementById('details-modal');
                const container = document.getElementById('modal-container');

                modal.classList.add('opacity-0');
                container.classList.add('scale-95');
                setTimeout(() => {
                    modal.classList.add('hidden');
                }, 300);
            }

            function addToCart(productId) {
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                fetch('{{ route('cart.add') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({
                            product_id: productId
                        })
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Hata oluştu.');
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            if (window.updateNavbarCartCount) {
                                window.updateNavbarCartCount(data.distinct_count);
                            }
                            showToast(data.message || 'Ürün sepete eklendi!');
                        }
                    })
                    .catch(error => {
                        console.error('Sepete eklerken hata:', error);
                        alert('Ürün sepete eklenirken bir hata oluştu. Lütfen tekrar deneyin.');
                    });
            }

            function showToast(message) {
                const toast = document.getElementById('toast');
                document.getElementById('toast-message').textContent = message;

                toast.classList.remove('opacity-0', 'translate-y-10', 'pointer-events-none');
                setTimeout(() => {
                    toast.classList.add('opacity-0', 'translate-y-10', 'pointer-events-none');
                }, 3000);
            }


            function rateProduct(productId, stars) {
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                fetch(`/urunler/${productId}/rate`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            stars: stars
                        })
                    })
                    .then(response => {
                        if (response.status === 401 || response.status === 403) {
                            showToast('Lütfen puan vermek için giriş yapın.');
                            return;
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data && data.success) {
                            showToast(data.message);


                            const ratingContainers = document.querySelectorAll(`.rating-container-${productId}`);
                            ratingContainers.forEach(container => {
                                const starsHtml = [];
                                const fullStars = Math.floor(data.average_rating);
                                ""
                                for (let i = 1; i <= 5; i++) {
                                    const starNum = i;
                                    if (i <= fullStars) {
                                        starsHtml.push(
                                            `<span class="cursor-pointer text-yellow-400" onclick="rateProduct(${productId}, ${starNum})">★</span>`
                                        );
                                    } else {
                                        starsHtml.push(
                                            `<span class="cursor-pointer text-slate-600 hover:text-yellow-400" onclick="rateProduct(${productId}, ${starNum})">★</span>`
                                        );
                                    }
                                }

                                container.innerHTML = `
                            <div class="flex text-sm">${starsHtml.join('')}</div>
                            <span class="text-slate-300 text-xs font-semibold ml-1">${data.average_rating}</span>
                            <span class="text-slate-500 text-[10px] ml-0.5">(${data.total_ratings})</span>
                        `;
                            });
                        } else if (data && !data.success) {
                            showToast(data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error rating product:', error);
                    });
            }

            window.addEventListener('click', (e) => {
                const modal = document.getElementById('details-modal');
                if (e.target === modal) {
                    closeDetailsModal();
                }
            });
        </script>
</body>

</html>
