@extends('layouts.app')

@section('title', 'Sepetim - HoltIQ')

@section('content')
    <div class="space-y-10">
        <!-- Header -->
        <div class="border-b border-white/5 pb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-4xl font-extrabold text-white tracking-tight">{{ __('messages.cart_title') }}</h1>
                <p class="text-slate-400 mt-2 text-sm sm:text-base">{{ __('messages.cart_subtitle') }}</p>
            </div>
            @if ($products->isNotEmpty())
                <div class="flex items-center gap-3">
                    <form action="{{ route('cart.clear') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="px-5 py-2.5 bg-red-500/10 hover:bg-red-500/20 text-red-400 border border-red-500/20 rounded-xl text-sm font-semibold transition-all cursor-pointer">
                            {{ __('messages.clear_cart') }}
                        </button>
                    </form>
                </div>
            @endif
        </div>

        @if ($products->isEmpty())
            <!-- Empty State -->
            <div class="py-20 text-center glass rounded-3xl border border-white/10 max-w-2xl mx-auto space-y-6">
                <span class="text-6xl block">🛒</span>
                <div class="space-y-2">
                    <h2 class="text-2xl font-bold text-white">{{ __('messages.empty_cart_title') }}</h2>
                    <p class="text-slate-400 text-sm max-w-sm mx-auto">{{ __('messages.empty_cart_desc') }}</p>
                </div>
                <div class="pt-4">
                    <a href="{{ route('products.index') }}"
                        class="px-8 py-3 bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white font-semibold rounded-xl shadow-lg transition-all hover:scale-105 active:scale-95 inline-block">
                        {{ __('messages.start_shopping') }}
                    </a>
                </div>
            </div>
        @else
            <!-- Cart Content -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Items List -->
                <div class="lg:col-span-2 space-y-4">
                    @php $totalPrice = 0; @endphp
                    @foreach ($products as $product)
                        @php
                            $itemPrice = $product->price;
                            if ($product->is_campaign && $product->discount_rate > 0) {
                                $itemPrice = $product->price * (1 - $product->discount_rate / 100);
                            }
                            $totalPrice += $itemPrice;
                        @endphp
                        <div
                            class="cart-item-card glass p-6 rounded-2xl border border-white/10 flex flex-col sm:flex-row items-center gap-6 relative group overflow-hidden">
                            <!-- Glow effect -->
                            <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-indigo-500/5 rounded-full blur-2xl"></div>

                            <div class="flex flex-1 items-center gap-6">
                                <!-- Product Image -->
                                <div
                                    class="w-24 h-24 bg-slate-950/80 rounded-xl overflow-hidden flex-shrink-0 flex items-center justify-center border border-white/5">
                                    @if ($product->image_path)
                                        <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}"
                                            class="w-full h-full object-cover">
                                    @else
                                        <span class="text-3xl">👜</span>
                                    @endif
                                </div>

                                <!-- Product Details -->
                                <div class="flex-1 text-center sm:text-left space-y-1">
                                    <div class="flex flex-wrap justify-center sm:justify-start items-center gap-2">
                                        <span
                                            class="text-[10px] uppercase font-bold tracking-wider px-2 py-0.5 rounded bg-indigo-500/10 text-indigo-300 border border-indigo-500/10">
                                            {{ $product->category ?? 'Genel' }}
                                        </span>
                                        @if ($product->subcategory)
                                            <span class="text-[10px] uppercase font-semibold text-slate-400">
                                                {{ $product->subcategory }}
                                            </span>
                                        @endif
                                    </div>
                                    <h3 class="font-sans font-semibold text-white text-lg leading-tight transition-colors">
                                        <a href="{{ route('products.show', $product->id) }}"
                                            class="text-white hover:text-indigo-300 transition-colors">
                                            {{ $product->name }}
                                        </a>
                                    </h3>
                                    @if ($product->width && $product->height)
                                        <p class="text-xs text-slate-400 font-medium">Boyut:
                                            {{ $product->width }}x{{ $product->height }} cm</p>
                                    @else
                                        <p class="text-xs text-slate-500 italic">Boyut Belirtilmemiş</p>
                                    @endif
                                </div>
                            </div>

                            <!-- Price and Remove Action -->
                            <div class="flex flex-col items-center sm:items-end gap-3 flex-shrink-0">
                                <div class="text-right">
                                    @if ($product->is_campaign && $product->discount_rate > 0)
                                        <div class="flex flex-col items-center sm:items-end">
                                            <span
                                                class="text-slate-500 line-through text-xs font-medium">{{ number_format($product->price, 2) }}
                                                TL</span>
                                            <span
                                                class="text-indigo-300 font-extrabold text-base">{{ number_format($itemPrice, 2) }}
                                                TL</span>
                                        </div>
                                    @else
                                        <span
                                            class="text-indigo-300 font-extrabold text-base">{{ number_format($product->price, 2) }}
                                            TL</span>
                                    @endif
                                </div>

                                <div class="relative z-10 flex items-center">
                                    <form action="{{ route('cart.remove') }}" method="POST" class="relative z-20"
                                        onclick="event.stopPropagation();">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <button type="submit" onclick="event.stopPropagation();"
                                            onmousedown="event.stopPropagation();"
                                            class="relative z-20 pointer-events-auto px-3.5 py-1.5 bg-red-500/10 hover:bg-red-500/20 text-red-400 border border-red-500/20 hover:border-red-500 rounded-lg text-xs font-semibold transition-all cursor-pointer">
                                            {{ __('messages.remove') }}
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Summary Sidebar -->
                <div class="space-y-6">
                    <div class="glass p-6 rounded-2xl border border-white/10 space-y-6 relative overflow-hidden">
                        <div class="absolute -right-4 -bottom-4 w-32 h-32 bg-purple-500/5 rounded-full blur-2xl"></div>

                        <h3 class="font-bold text-xl text-white border-b border-white/5 pb-3">
                            {{ __('messages.order_summary') }}</h3>

                        <div class="space-y-4 text-sm">
                            <div class="flex justify-between text-slate-400">
                                <span>{{ __('messages.product_count') }}</span>
                                <span class="font-semibold text-white">{{ $products->count() }} adet</span>
                            </div>
                            <div class="flex justify-between text-slate-400">
                                <span>{{ __('messages.cargo_fee') }}</span>
                                <span class="font-semibold text-green-400">{{ __('messages.free') }}</span>
                            </div>
                            <div class="border-t border-white/5 pt-4 flex justify-between items-baseline">
                                <span class="text-base font-bold text-white">{{ __('messages.total_amount') }}</span>
                                <span class="text-2xl font-black text-indigo-400">{{ number_format($totalPrice, 2) }}
                                    TL</span>
                            </div>
                        </div>

                        <!-- Checkout Form (tüm ödeme alanlarını kapsar) -->
                        <form action="{{ route('cart.checkout') }}" method="POST" class="space-y-4 pt-2"
                            id="checkout-form">
                            @csrf
                            <input type="hidden" name="payment_method" id="selected-payment-method" value="credit_card">

                            <!-- Ödeme Yöntemi Seçimi -->
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <label
                                    class="payment-method-btn flex items-center justify-center flex-col gap-2 p-3 rounded-xl border border-indigo-500/40 bg-indigo-500/5 cursor-pointer transition-all"
                                    id="btn-pay-cc">
                                    <input type="radio" name="payment_method_radio" value="credit_card" checked
                                        class="hidden" onchange="togglePaymentInputs('cc')">
                                    <span class="text-lg">💳</span>
                                    <span class="text-xs font-bold text-white">{{ __('messages.credit_card') }}</span>
                                </label>

                                <label
                                    class="payment-method-btn flex items-center justify-center flex-col gap-2 p-3 rounded-xl border border-white/10 bg-slate-900/40 hover:bg-slate-900/60 cursor-pointer transition-all"
                                    id="btn-pay-transfer">
                                    <input type="radio" name="payment_method_radio" value="bank_transfer" class="hidden"
                                        onchange="togglePaymentInputs('transfer')">
                                    <span class="text-lg">🏦</span>
                                    <span class="text-xs font-bold text-white">{{ __('messages.bank_transfer') }}</span>
                                </label>

                                <label
                                    class="payment-method-btn flex items-center justify-center flex-col gap-2 p-3 rounded-xl border border-white/10 bg-slate-900/40 hover:bg-slate-900/60 cursor-pointer transition-all"
                                    id="btn-pay-cod">
                                    <input type="radio" name="payment_method_radio" value="cash_on_delivery"
                                        class="hidden" onchange="togglePaymentInputs('cod')">
                                    <span class="text-lg">🚚</span>
                                    <span class="text-xs font-bold text-white">{{ __('Kapıda Ödeme') }}</span>
                                </label>
                            </div>

                            <div id="payment-panes">
                                <!-- Kredi Kartı -->
                                <div id="cc-details-pane" class="space-y-3">
                                    <input type="text" name="cc_name" placeholder="Kart Üzerindeki İsim"
                                        class="w-full px-3 py-2 bg-slate-950/50 border border-white/10 rounded-lg text-slate-200 text-xs"
                                        required>
                                    <input type="text" name="cc_number" placeholder="Kart Numarası" maxlength="19"
                                        class="w-full px-3 py-2 bg-slate-950/50 border border-white/10 rounded-lg text-slate-200 text-xs"
                                        required>
                                    <div class="grid grid-cols-2 gap-2">
                                        <input type="text" name="cc_expiry" placeholder="AA/YY" maxlength="5"
                                            class="px-3 py-2 bg-slate-950/50 border border-white/10 rounded-lg text-slate-200 text-xs text-center"
                                            required>
                                        <input type="text" name="cc_cvv" placeholder="CVV" maxlength="3"
                                            class="px-3 py-2 bg-slate-950/50 border border-white/10 rounded-lg text-slate-200 text-xs text-center"
                                            required>
                                    </div>
                                </div>

                                <!-- Banka Transferi -->
                                <div id="transfer-details-pane" class="hidden space-y-3 pt-2">
                                    <div
                                        class="p-3.5 bg-slate-950/40 rounded-xl border border-white/5 space-y-2.5 text-xs text-slate-300 leading-relaxed">
                                        <div class="font-bold text-indigo-300 border-b border-white/5 pb-1">
                                            {{ __('messages.bank_details') }}</div>
                                        <div><strong>{{ __('messages.bank_name') }}:</strong> Holt Bank Türkiye</div>
                                        <div><strong>{{ __('messages.beneficiary') }}:</strong> HoltIQ Dış Ticaret A.Ş.
                                        </div>
                                        <div><strong>{{ __('messages.iban') }}:</strong> <span
                                                class="font-mono text-indigo-400 select-all">TR00 3636 3636 3636 3636 3636
                                                36
                                                06</span></div>
                                        <div class="text-[10px] text-slate-500 italic">{{ __('messages.bank_note') }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Kapıda Ödeme -->
                                <div id="cod-details-pane" class="hidden space-y-3">
                                    @if (auth()->check() && $siparisKonumlar->isNotEmpty())
                                        {{-- Kayıtlı konumlar var: Seçim + Yeni Ekle --}}
                                        <div id="saved-locations-section" class="space-y-3">
                                            <p class="text-xs text-indigo-300 font-semibold flex items-center gap-2">
                                                <span>📍</span> Kayıtlı Teslimat Adresleriniz
                                            </p>
                                            <div class="space-y-2" id="konum-list">
                                                @foreach ($siparisKonumlar as $konum)
                                                    <label
                                                        class="konum-radio-label flex items-start gap-3 p-3 rounded-xl border border-white/10 bg-white/5 hover:border-indigo-500/40 hover:bg-indigo-500/5 cursor-pointer transition-all group"
                                                        data-il="{{ $konum->il }}" data-ilce="{{ $konum->ilce }}"
                                                        data-adres="{{ $konum->adres }}"
                                                        data-kapi="{{ $konum->kapi_no }}"
                                                        data-telefon="{{ $konum->telefon }}">
                                                        <input type="radio" name="konum_secim"
                                                            value="{{ $konum->id }}"
                                                            class="konum-radio mt-0.5 accent-indigo-500"
                                                            {{ $konum->is_default || $loop->first ? 'checked' : '' }}
                                                            onchange="fillKonumFields(this.closest('label'))">
                                                        <div class="flex-1 min-w-0">
                                                            <div class="text-xs font-bold text-white">{{ $konum->il }}
                                                                / {{ $konum->ilce }}</div>
                                                            <div class="text-[11px] text-slate-400 mt-0.5 truncate">
                                                                {{ $konum->adres }}{{ $konum->kapi_no ? ' No: ' . $konum->kapi_no : '' }}
                                                            </div>
                                                            <div class="text-[11px] text-slate-500">📞
                                                                {{ $konum->telefon }}</div>
                                                        </div>
                                                        @if ($konum->is_default)
                                                            <span
                                                                class="text-[9px] bg-indigo-500/20 text-indigo-300 border border-indigo-500/20 rounded px-1.5 py-0.5 font-bold self-start">Varsayılan</span>
                                                        @endif
                                                    </label>
                                                @endforeach
                                            </div>

                                            {{-- Seçilen konumun hidden input alanları (form içinde) --}}
                                            <input type="hidden" name="il" id="cod-il">
                                            <input type="hidden" name="ilce" id="cod-ilce">
                                            <input type="hidden" name="adres" id="cod-adres">
                                            <input type="hidden" name="kapi_no" id="cod-kapi">
                                            <input type="hidden" name="telefon" id="cod-telefon">

                                            {{-- Yeni Konum Ekle butonu --}}
                                            <button type="button" onclick="toggleNewKonumForm()"
                                                class="w-full py-2 text-xs font-bold text-indigo-300 border border-dashed border-indigo-500/30 rounded-xl hover:border-indigo-500 hover:bg-indigo-500/5 transition-all cursor-pointer flex items-center justify-center gap-2">
                                                <span>＋</span> Yeni Teslimat Adresi Ekle
                                            </button>
                                        </div>

                                        {{-- Yeni Konum Formu (gizli) --}}
                                        <div id="new-konum-form" class="hidden space-y-2 pt-1 border-t border-white/5">
                                            <p class="text-xs text-slate-400 font-semibold">Yeni Adres</p>
                                            <div class="grid grid-cols-2 gap-2">
                                                <input type="text" id="new-il" placeholder="İl"
                                                    class="w-full px-3 py-2 bg-slate-950/50 border border-white/10 rounded-lg text-slate-200 text-xs">
                                                <input type="text" id="new-ilce" placeholder="İlçe"
                                                    class="w-full px-3 py-2 bg-slate-950/50 border border-white/10 rounded-lg text-slate-200 text-xs">
                                            </div>
                                            <input type="text" id="new-adres" placeholder="Adres"
                                                class="w-full px-3 py-2 bg-slate-950/50 border border-white/10 rounded-lg text-slate-200 text-xs">
                                            <div class="grid grid-cols-2 gap-2">
                                                <input type="text" id="new-kapi" placeholder="Kapı No"
                                                    class="px-3 py-2 bg-slate-950/50 border border-white/10 rounded-lg text-slate-200 text-xs">
                                                <input type="text" id="new-telefon" placeholder="Telefon"
                                                    class="px-3 py-2 bg-slate-950/50 border border-white/10 rounded-lg text-slate-200 text-xs">
                                            </div>
                                            <label class="flex items-center gap-2 text-xs text-slate-400 cursor-pointer">
                                                <input type="checkbox" id="new-is-default" class="accent-indigo-500">
                                                Varsayılan adres olarak kaydet
                                            </label>
                                            <button type="button" onclick="saveNewKonum()"
                                                class="w-full py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold rounded-xl transition-all cursor-pointer">
                                                Adresi Kaydet & Kullan
                                            </button>
                                            <div id="new-konum-error" class="text-red-400 text-xs hidden"></div>
                                        </div>
                                    @else
                                        {{-- Kayıtlı konum yok / giriş yapılmamış: Normal form --}}
                                        <div class="grid grid-cols-2 gap-2">
                                            <input type="text" name="il" id="cod-il" placeholder="İl"
                                                class="w-full px-3 py-2 bg-slate-950/50 border border-white/10 rounded-lg text-slate-200 text-xs">
                                            <input type="text" name="ilce" id="cod-ilce" placeholder="İlçe"
                                                class="w-full px-3 py-2 bg-slate-950/50 border border-white/10 rounded-lg text-slate-200 text-xs">
                                        </div>
                                        <input type="text" name="adres" id="cod-adres" placeholder="Adres"
                                            class="w-full px-3 py-2 bg-slate-950/50 border border-white/10 rounded-lg text-slate-200 text-xs">
                                        <input type="text" name="kapi_no" id="cod-kapi" placeholder="Kapı No"
                                            class="w-full px-3 py-2 bg-slate-950/50 border border-white/10 rounded-lg text-slate-200 text-xs">
                                        <input type="text" name="telefon" id="cod-telefon" placeholder="Telefon"
                                            class="w-full px-3 py-2 bg-slate-950/50 border border-white/10 rounded-lg text-slate-200 text-xs">
                                    @endif
                                </div>
                            </div>

                            <button type="submit"
                                class="w-full py-4 bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white font-bold rounded-xl shadow-lg shadow-indigo-500/20 transition-all hover:scale-[1.02] active:scale-[0.98] cursor-pointer text-sm text-center">
                                {{ __('messages.complete_purchase') }}
                            </button>
                        </form>

                        <script>
                            function togglePaymentInputs(type) {
                                // 1. Hidden payment_method alanını güncelle
                                const methodMap = {
                                    'cc': 'credit_card',
                                    'transfer': 'bank_transfer',
                                    'cod': 'cash_on_delivery'
                                };
                                const hiddenMethod = document.getElementById('selected-payment-method');
                                if (hiddenMethod) hiddenMethod.value = methodMap[type] || 'credit_card';

                                // 2. Buton stillerini güncelle
                                document.querySelectorAll('.payment-method-btn').forEach(btn => {
                                    const isActive = btn.querySelector('input').checked;
                                    btn.className = isActive ?
                                        "payment-method-btn flex items-center justify-center flex-col gap-2 p-3 rounded-xl border border-indigo-500/40 bg-indigo-500/5 cursor-pointer transition-all" :
                                        "payment-method-btn flex items-center justify-center flex-col gap-2 p-3 rounded-xl border border-white/10 bg-slate-900/40 hover:bg-slate-900/60 cursor-pointer transition-all";
                                });

                                // 2. Panelleri gizle/göster
                                const panes = {
                                    'cc': document.getElementById('cc-details-pane'),
                                    'transfer': document.getElementById('transfer-details-pane'),
                                    'cod': document.getElementById('cod-details-pane')
                                };

                                Object.keys(panes).forEach(key => {
                                    const pane = panes[key];
                                    if (!pane) return;

                                    if (key === type) {
                                        pane.classList.remove('hidden');
                                        // Sadece cc panelindeki input'lara required ekle
                                        if (key === 'cc') {
                                            pane.querySelectorAll('input').forEach(i => i.setAttribute('required', 'required'));
                                        }
                                        // COD pane açıldığında ilk konumu doldur
                                        if (key === 'cod') {
                                            const firstLabel = document.querySelector('.konum-radio-label');
                                            if (firstLabel) fillKonumFields(firstLabel);
                                        }
                                    } else {
                                        pane.classList.add('hidden');
                                        pane.querySelectorAll('input').forEach(i => i.removeAttribute('required'));
                                    }
                                });
                            }

                            // Seçilen kayıtlı konumu hidden field'lara doldur
                            function fillKonumFields(label) {
                                document.getElementById('cod-il').value = label.dataset.il || '';
                                document.getElementById('cod-ilce').value = label.dataset.ilce || '';
                                document.getElementById('cod-adres').value = label.dataset.adres || '';
                                document.getElementById('cod-kapi').value = label.dataset.kapi || '';
                                document.getElementById('cod-telefon').value = label.dataset.telefon || '';

                                // Seçilen etiketin görsel stilini güncelle
                                document.querySelectorAll('.konum-radio-label').forEach(l => {
                                    l.classList.remove('border-indigo-500/60', 'bg-indigo-500/10');
                                    l.classList.add('border-white/10', 'bg-white/5');
                                });
                                label.classList.remove('border-white/10', 'bg-white/5');
                                label.classList.add('border-indigo-500/60', 'bg-indigo-500/10');
                            }

                            // Yeni konum formunu aç/kapat
                            function toggleNewKonumForm() {
                                const form = document.getElementById('new-konum-form');
                                if (form) form.classList.toggle('hidden');
                            }

                            // AJAX ile yeni konum kaydet
                            function saveNewKonum() {
                                const il = document.getElementById('new-il').value.trim();
                                const ilce = document.getElementById('new-ilce').value.trim();
                                const adres = document.getElementById('new-adres').value.trim();
                                const kapi = document.getElementById('new-kapi').value.trim();
                                const telefon = document.getElementById('new-telefon').value.trim();
                                const isDefault = document.getElementById('new-is-default').checked;
                                const errDiv = document.getElementById('new-konum-error');

                                if (!il || !ilce || !adres || !telefon) {
                                    errDiv.textContent = 'Lütfen İl, İlçe, Adres ve Telefon alanlarını doldurun.';
                                    errDiv.classList.remove('hidden');
                                    return;
                                }
                                errDiv.classList.add('hidden');

                                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ||
                                    '{{ csrf_token() }}';

                                fetch('{{ route('cart.konum.save') }}', {
                                        method: 'POST',
                                        headers: {
                                            'Content-Type': 'application/json',
                                            'X-CSRF-TOKEN': csrfToken,
                                            'Accept': 'application/json',
                                        },
                                        body: JSON.stringify({
                                            il,
                                            ilce,
                                            adres,
                                            kapi_no: kapi,
                                            telefon,
                                            is_default: isDefault
                                        })
                                    })
                                    .then(r => r.json())
                                    .then(data => {
                                        if (data.success) {
                                            const konum = data.konum;
                                            // Yeni kartı listeye ekle
                                            const list = document.getElementById('konum-list');
                                            const newLabel = document.createElement('label');
                                            newLabel.className =
                                                'konum-radio-label flex items-start gap-3 p-3 rounded-xl border border-indigo-500/60 bg-indigo-500/10 cursor-pointer transition-all group';
                                            newLabel.dataset.il = konum.il;
                                            newLabel.dataset.ilce = konum.ilce;
                                            newLabel.dataset.adres = konum.adres;
                                            newLabel.dataset.kapi = konum.kapi_no || '';
                                            newLabel.dataset.telefon = konum.telefon;
                                            newLabel.innerHTML = `
                                            <input type="radio" name="konum_secim" value="${konum.id}" class="konum-radio mt-0.5 accent-indigo-500" checked onchange="fillKonumFields(this.closest('label'))">
                                            <div class="flex-1 min-w-0">
                                                <div class="text-xs font-bold text-white">${konum.il} / ${konum.ilce}</div>
                                                <div class="text-[11px] text-slate-400 mt-0.5 truncate">${konum.adres}${konum.kapi_no ? ' No: '+konum.kapi_no : ''}</div>
                                                <div class="text-[11px] text-slate-500">📞 ${konum.telefon}</div>
                                            </div>
                                        `;
                                            list.appendChild(newLabel);
                                            fillKonumFields(newLabel);

                                            // Formu kapat ve temizle
                                            document.getElementById('new-konum-form').classList.add('hidden');
                                            ['new-il', 'new-ilce', 'new-adres', 'new-kapi', 'new-telefon'].forEach(id => {
                                                document.getElementById(id).value = '';
                                            });
                                            document.getElementById('new-is-default').checked = false;
                                        } else {
                                            errDiv.textContent = data.message || 'Bir hata oluştu.';
                                            errDiv.classList.remove('hidden');
                                        }
                                    })
                                    .catch(() => {
                                        errDiv.textContent = 'Sunucu hatası. Lütfen tekrar deneyin.';
                                        errDiv.classList.remove('hidden');
                                    });
                            }

                            // Sayfa yüklenince ilk/varsayılan konumu doldur
                            document.addEventListener('DOMContentLoaded', function() {
                                const checkedRadio = document.querySelector('.konum-radio:checked');
                                if (checkedRadio) {
                                    fillKonumFields(checkedRadio.closest('label'));
                                }
                            });
                        </script>

                    </div>
                </div>
            </div>
        @endif
    </div>

@endsection
