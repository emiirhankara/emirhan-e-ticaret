@extends('layouts.app')

@section('title', 'Yönetici Paneli - HoltIQ')

@section('content')
    <div class="min-h-screen w-full overflow-x-hidden">
        <div class="w-full max-w-full px-4 sm:px-6 lg:px-8 py-6 mx-auto space-y-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 border-b border-white/5 pb-5">
                <div>
                    <h1 class="text-3xl font-extrabold text-white tracking-tight">Yönetici Kontrol Paneli</h1>
                    <p class="text-slate-400 mt-1">Sistem ve içerik ayarlarını gerçek zamanlı yönetin</p>
                </div>
                <div
                    class="flex items-center gap-2 text-xs font-semibold px-3 py-1.5 rounded-full bg-slate-800 text-slate-300 border border-white/5">
                    <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                    Canlı Takip Aktif
                </div>
            </div>

            <!-- İstatistik Kartları Kılavuzu (4 sütun) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="glass p-6 rounded-2xl relative overflow-hidden">
                    <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-indigo-500/5 rounded-full blur-2xl"></div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Toplam Kayıtlı Kullanıcı</p>
                    <div class="flex items-baseline gap-2">
                        <span id="total-users-count" class="text-4xl font-extrabold text-white">{{ count($users) }}</span>
                        <span class="text-slate-500 text-sm">hesap</span>
                    </div>
                </div>

                <div class="glass p-6 rounded-2xl relative overflow-hidden">
                    <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-green-500/5 rounded-full blur-2xl"></div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Aktif Kullanıcı</p>
                    <div class="flex items-baseline gap-2">
                        <span id="active-users-count" class="text-4xl font-extrabold text-green-400">
                            {{ count($users->filter(fn($u) => $u->is_on_homepage)) }}
                        </span>
                        <span class="text-slate-500 text-sm">şu an online</span>
                    </div>
                </div>

                <div class="glass p-6 rounded-2xl relative overflow-hidden">
                    <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-purple-500/5 rounded-full blur-2xl"></div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Toplam Ürün Çeşidi</p>
                    <div class="flex items-baseline gap-2">
                        <span class="text-4xl font-extrabold text-purple-400">{{ count($products) }}</span>
                        <span class="text-slate-500 text-sm">çeşit</span>
                    </div>
                </div>

                <div class="glass p-6 rounded-2xl relative overflow-hidden">
                    <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-pink-500/5 rounded-full blur-2xl"></div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Toplam Sipariş</p>
                    <div class="flex items-baseline gap-2">
                        <span class="text-4xl font-extrabold text-pink-400">{{ count($orders) }}</span>
                        <span class="text-slate-500 text-sm">sipariş</span>
                    </div>
                </div>
            </div>

            <div class="flex flex-col lg:flex-row gap-6">
                <aside class="w-full lg:w-80 xl:w-96 lg:flex-shrink-0">
                    <div class="glass rounded-2xl border border-white/10 p-3 space-y-2 shadow-xl lg:sticky lg:top-4">
                        <button onclick="switchTab('users-tab')" id="btn-users-tab"
                            class="w-full text-left px-4 py-3 font-semibold text-sm rounded-xl transition-all border border-transparent bg-white/5 text-white cursor-pointer whitespace-nowrap">
                            @include('components.icon', [
                                'name' => 'users',
                                'class' => 'h-4 w-4 inline-block mr-2',
                            ]) Kullanıcı Yönetimi
                        </button>
                        <button onclick="switchTab('products-tab')" id="btn-products-tab"
                            class="w-full text-left px-4 py-3 font-semibold text-sm rounded-xl transition-all border border-transparent text-slate-400 hover:text-white hover:bg-white/5 cursor-pointer whitespace-nowrap">
                            @include('components.icon', [
                                'name' => 'products',
                                'class' => 'h-4 w-4 inline-block mr-2',
                            ]) Ürün Yönetimi
                        </button>
                        <button onclick="switchTab('partners-tab')" id="btn-partners-tab"
                            class="w-full text-left px-4 py-3 font-semibold text-sm rounded-xl transition-all border border-transparent text-slate-400 hover:text-white hover:bg-white/5 cursor-pointer whitespace-nowrap">
                            @include('components.icon', [
                                'name' => 'partners',
                                'class' => 'h-4 w-4 inline-block mr-2',
                            ]) Üretim & İş Birlikleri
                        </button>
                        <button onclick="switchTab('orders-tab')" id="btn-orders-tab"
                            class="w-full text-left px-4 py-3 font-semibold text-sm rounded-xl transition-all border border-transparent text-slate-400 hover:text-white hover:bg-white/5 cursor-pointer whitespace-nowrap">
                            @include('components.icon', [
                                'name' => 'orders',
                                'class' => 'h-4 w-4 inline-block mr-2',
                            ]) Sipariş Yönetimi
                        </button>
                        <button onclick="switchTab('categories-pages-tab')" id="btn-categories-pages-tab"
                            class="w-full text-left px-4 py-3 font-semibold text-sm rounded-xl transition-all border border-transparent text-slate-400 hover:text-white hover:bg-white/5 cursor-pointer whitespace-nowrap">
                            @include('components.icon', [
                                'name' => 'categories',
                                'class' => 'h-4 w-4 inline-block mr-2',
                            ]) Kategoriler & Sayfalar
                        </button>
                        <button onclick="switchTab('messages-tab')" id="btn-messages-tab"
                            class="w-full text-left px-4 py-3 font-semibold text-sm rounded-xl transition-all border border-transparent text-slate-400 hover:text-white hover:bg-white/5 cursor-pointer whitespace-nowrap">
                            @include('components.icon', [
                                'name' => 'messages',
                                'class' => 'h-4 w-4 inline-block mr-2',
                            ]) Mesajlar & Bildirimler
                        </button>
                        <button onclick="switchTab('settings-tab')" id="btn-settings-tab"
                            class="w-full text-left px-4 py-3 font-semibold text-sm rounded-xl transition-all border border-transparent text-slate-400 hover:text-white hover:bg-white/5 cursor-pointer whitespace-nowrap">
                            @include('components.icon', [
                                'name' => 'settings',
                                'class' => 'h-4 w-4 inline-block mr-2',
                            ]) İletişim Ayarları
                        </button>
                    </div>
                </aside>

                <div class="flex-1 space-y-6">

                    <!-- 1. KULLANICI YÖNETİMİ TAB -->
                    <div id="users-tab" class="tab-content space-y-6">
                        <div class="glass rounded-2xl border border-white/10 overflow-hidden shadow-xl">
                            <div
                                class="p-6 border-b border-white/5 bg-slate-900/30 flex flex-col md:flex-row md:items-center justify-between gap-4">
                                <div>
                                    <h3 class="font-bold text-lg text-white">Kullanıcı Listesi & Rol Yönetimi</h3>
                                    <p class="text-xs text-slate-400 mt-1">Giriş yapmış olan online kullanıcıları ve tüm
                                        kayıtlı
                                        hesapları listeleyin</p>
                                </div>
                                <input type="text" id="users-search"
                                    onkeyup="filterTable('users-table-body', this.value)" placeholder="Kullanıcı ara..."
                                    class="px-4 py-2 bg-slate-950/50 border border-white/10 rounded-xl text-white text-sm w-full md:w-64 focus:outline-none focus:border-indigo-500">
                            </div>

                            <form action="{{ route('admin.generate.users') }}" method="POST"> <!--random kullancıcı -->
                                @csrf
                                <button type="submit"
                                    class="px-3 py-2 bg-emerald-600/20 hover:bg-emerald-600 text-emerald-300 hover:text-white border border-emerald-500/20 rounded-xl text-xs font-semibold transition-all cursor-pointer">
                                    20 Rastgele Kullanıcı Ekle
                                </button>
                            </form>

                            <form id="bulk-delete-users-form" action="{{ route('admin.users.bulk-delete') }}"
                                method="POST">
                                @csrf
                                <div class="p-4 bg-slate-950/20 border-b border-white/5 flex items-center justify-between">
                                    <button type="submit"
                                        onclick="return confirm('Seçilen tüm kullanıcıları silmek istediğinize emin misiniz?')"
                                        class="px-4 py-2 bg-red-600/30 text-red-400 hover:bg-red-600 hover:text-white border border-red-500/20 rounded-xl text-xs font-bold transition-all cursor-pointer">
                                        Seçilenleri Toplu Sil
                                    </button>
                                </div>

                                <div class="overflow-x-auto">
                                    <table class="w-full text-left border-collapse">
                                        <thead>
                                            <tr
                                                class="border-b border-white/5 text-slate-400 uppercase text-[10px] tracking-widest font-bold bg-slate-900/10">
                                                <th class="px-6 py-4 w-12 text-center">
                                                    <input type="checkbox" id="select-all-users"
                                                        onclick="toggleSelectAllUsers(this)"
                                                        class="w-4 h-4 text-indigo-500 bg-slate-900 border-white/10 rounded">
                                                </th>
                                                <th class="px-6 py-4">ID</th>
                                                <th class="px-6 py-4">Kullanıcı Adı</th>
                                                <th class="px-6 py-4">E-posta</th>
                                                <th class="px-6 py-4">Rol</th>
                                                <th class="px-6 py-4">Aktiflik Durumu</th>
                                                <th class="px-6 py-4 text-center">İşlemler</th>
                                            </tr>
                                        </thead>
                                        <tbody id="users-table-body" class="divide-y divide-white/5 text-sm text-slate-300">
                                            @forelse($users as $user)
                                                <tr id="user-row-{{ $user->id }}"
                                                    class="hover:bg-white/5 transition-all">
                                                    <td class="px-6 py-4 text-center">
                                                        @if ($user->id !== Auth::id())
                                                            <input type="checkbox" name="ids[]"
                                                                value="{{ $user->id }}"
                                                                class="user-checkbox w-4 h-4 text-indigo-500 bg-slate-900 border-white/10 rounded">
                                                        @endif
                                                    </td>
                                                    <td class="px-6 py-4 font-mono text-slate-500">#{{ $user->id }}
                                                    </td>
                                                    <td class="px-6 py-4 font-semibold text-white">{{ $user->name }}</td>
                                                    <td class="px-6 py-4 text-slate-400">{{ $user->email }}</td>
                                                    <td class="px-6 py-4">
                                                        <span
                                                            class="px-2 py-0.5 rounded text-xs font-semibold {{ $user->is_admin ? 'bg-indigo-500/20 text-indigo-300 border border-indigo-500/30' : 'bg-slate-800 text-slate-400 border border-slate-700' }}">
                                                            {{ strtoupper($user->role) }}
                                                        </span>
                                                    </td>
                                                    <td class="px-6 py-4">
                                                        @if ($user->is_on_homepage)
                                                            <span
                                                                class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-green-500/10 text-green-400 border border-green-500/20">
                                                                <span
                                                                    class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                                                                Online
                                                            </span>
                                                        @else
                                                            <span
                                                                class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-slate-800 text-slate-400 border border-slate-700">
                                                                Pasif
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td
                                                        class="px-6 py-4 text-center flex items-center justify-center gap-2">
                                                        <button type="button"
                                                            onclick="openUserEditModal({{ json_encode($user) }})"
                                                            class="px-3 py-1.5 bg-indigo-600/20 hover:bg-indigo-600 text-indigo-300 hover:text-white border border-indigo-500/20 rounded-lg text-xs font-semibold transition-all cursor-pointer">
                                                            Düzenle
                                                        </button>
                                                        @if ($user->id !== Auth::id())
                                                            <button type="button"
                                                                onclick="confirmDeleteUser({{ $user->id }})"
                                                                class="px-3 py-1.5 bg-red-600/20 hover:bg-red-600 text-red-300 hover:text-white border border-red-500/20 rounded-lg text-xs font-semibold transition-all cursor-pointer">
                                                                Sil
                                                            </button>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="7" class="px-6 py-8 text-center text-slate-500">
                                                        Kayıtlı
                                                        kullanıcı
                                                        bulunmuyor.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- 2. ÜRÜN YÖNETİMİ TAB -->
                    <div id="products-tab" class="tab-content hidden space-y-6">
                        <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
                            <!-- Sol sütun: ürün ekleme formu -->
                            <div class="glass rounded-2xl border border-white/10 overflow-hidden shadow-xl p-6">
                                <h3 class="font-bold text-lg text-white mb-4">Yeni Ürün Ekle</h3>
                                <form action="{{ route('admin.products.add') }}" method="POST"
                                    enctype="multipart/form-data" class="space-y-4">
                                    @csrf
                                    <div>
                                        <label
                                            class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Ürün
                                            Adı</label>
                                        <input name="name" required
                                            class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 transition-all text-sm"
                                            placeholder="Örn: Akıllı Saat">
                                    </div>

                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label
                                                class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Kategori</label>
                                            <select name="category" id="category-select" required
                                                class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 transition-all text-sm">
                                                <option value="">Kategori Seçin</option>
                                                @foreach ($categories->where('type', 'products')->whereNull('parent_id') as $cat)
                                                    <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div>
                                            <label
                                                class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Alt
                                                Kategori</label>
                                            <select name="subcategory" id="subcategory-select"
                                                class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 transition-all text-sm">
                                                <option value="">Alt Kategori Yok (Manuel Girilebilir)</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div id="dynamic-features-container"
                                        class="space-y-4 border-l-2 border-indigo-500 pl-4 py-2 hidden">
                                        <!-- JavaScript Tarafından Yüklenen Dinamik Özellik Girdileri -->
                                    </div>

                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label
                                                class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Genişlik
                                                (cm)</label>
                                            <input type="number" name="width"
                                                class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 transition-all text-sm">
                                        </div>
                                        <div>
                                            <label
                                                class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Yükseklik
                                                (cm)</label>
                                            <input type="number" name="height"
                                                class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 transition-all text-sm">
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label
                                                class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Fiyat
                                                (TL)</label>
                                            <input type="number" name="price" step="0.01" required
                                                class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 transition-all text-sm">
                                        </div>
                                        <div>
                                            <label
                                                class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">İndirim
                                                Oranı (%)</label>
                                            <input type="number" name="discount_rate"
                                                class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 transition-all text-sm">
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-3">
                                        <input type="checkbox" name="is_campaign" id="is_campaign" value="1"
                                            class="w-4 h-4 text-indigo-500 bg-slate-900 border-white/10 rounded">
                                        <label for="is_campaign" class="text-sm font-semibold text-slate-300">Kampanyalı
                                            Ürün
                                            (Anasayfada
                                            göster)</label>
                                    </div>

                                    <div>
                                        <label
                                            class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Açıklama</label>
                                        <textarea name="description" rows="3"
                                            class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 transition-all text-sm resize-none"></textarea>
                                    </div>

                                    <div>
                                        <label
                                            class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Ürün
                                            Görseli</label>
                                        <input type="file" name="image" accept="image/*"
                                            class="w-full text-xs text-slate-400 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-white/5 file:text-indigo-300 hover:file:bg-white/10">
                                    </div>

                                    <button type="submit"
                                        class="w-full py-3 bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white font-bold rounded-xl shadow-lg transition-all active:scale-[0.98] cursor-pointer text-sm">
                                        Ürünü Ekle
                                    </button>
                                </form>
                            </div>

                            <!-- Ürünler Listesi -->
                            <div class="glass rounded-2xl border border-white/10 overflow-hidden shadow-xl">
                                <div
                                    class="p-6 border-b border-white/5 bg-slate-900/30 flex flex-col md:flex-row md:items-center justify-between gap-4">
                                    <h3 class="font-bold text-lg text-white">Yüklenen Ürünler</h3>
                                    <div class="flex flex-wrap gap-2">
                                        <form action="{{ route('admin.demo.seed') }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                class="px-3 py-2 bg-emerald-600/20 hover:bg-emerald-600 text-emerald-300 hover:text-white border border-emerald-500/20 rounded-xl text-xs font-semibold transition-all cursor-pointer">
                                                Demo Ürünleri Yükle
                                            </button>
                                        </form>
                                        <input type="text" onkeyup="filterTable('products-table-body', this.value)"
                                            placeholder="Ürün ara..."
                                            class="px-4 py-2 bg-slate-950/50 border border-white/10 rounded-xl text-white text-sm w-full md:w-64 focus:outline-none focus:border-indigo-500">
                                    </div>
                                </div>

                                <form id="bulk-delete-products-form" action="{{ route('admin.products.bulk-delete') }}"
                                    method="POST">
                                    @csrf
                                    <div class="p-4 bg-slate-950/20 border-b border-white/5 flex items-center gap-3">
                                        <button type="submit"
                                            onclick="return confirm('Seçilen tüm ürünleri silmek istediğinize emin misiniz?')"
                                            class="px-4 py-2 bg-red-600/30 text-red-400 hover:bg-red-600 hover:text-white border border-red-500/20 rounded-xl text-xs font-bold transition-all cursor-pointer">
                                            Seçilenleri Toplu Sil
                                        </button>
                                        <button type="button"
                                            onclick="selectAllInForm('products-table-body', '.product-checkbox')"
                                            class="px-4 py-2 bg-slate-700/30 text-slate-300 hover:bg-slate-700 border border-white/10 rounded-xl text-xs font-bold transition-all cursor-pointer">
                                            Tümünü Seç / Kaldır
                                        </button>
                                    </div>

                                    <div class="overflow-x-auto">
                                        <table class="w-full text-left border-collapse">
                                            <thead>
                                                <tr
                                                    class="border-b border-white/5 text-slate-400 uppercase text-[10px] tracking-widest font-bold bg-slate-900/10">
                                                    <th class="px-6 py-4 w-12 text-center">
                                                        <input type="checkbox"
                                                            onclick="toggleCheckboxGroup(this, '.product-checkbox')"
                                                            class="w-4 h-4 text-indigo-500 bg-slate-900 border-white/10 rounded">
                                                    </th>
                                                    <th class="px-6 py-4">Ürün</th>
                                                    <th class="px-6 py-4">Kategori / Alt Kategori</th>
                                                    <th class="px-6 py-4">Boyut</th>
                                                    <th class="px-6 py-4">Fiyat</th>
                                                    <th class="px-6 py-4 text-center">İşlemler</th>
                                                </tr>
                                            </thead>
                                            <tbody id="products-table-body"
                                                class="divide-y divide-white/5 text-sm text-slate-300">
                                                @forelse($products as $product)
                                                    <tr class="hover:bg-white/5 transition-all">
                                                        <td class="px-6 py-4 text-center">
                                                            <input type="checkbox" name="ids[]"
                                                                value="{{ $product->id }}"
                                                                class="product-checkbox w-4 h-4 text-indigo-500 bg-slate-900 border-white/10 rounded">
                                                        </td>
                                                        <td class="px-6 py-4">
                                                            <div class="flex items-center gap-3">
                                                                <div
                                                                    class="w-10 h-10 rounded-lg overflow-hidden shrink-0 border border-white/10 bg-slate-950 flex items-center justify-center">
                                                                    @if ($product->image_path)
                                                                        <img src="/{{ $product->image_path }}"
                                                                            class="w-full h-full object-cover">
                                                                    @else
                                                                        @include('components.icon', [
                                                                            'name' => 'bag',
                                                                            'class' => 'text-lg inline-block',
                                                                        ])
                                                                    @endif
                                                                </div>
                                                                <div>
                                                                    <div class="font-semibold text-white">
                                                                        {{ $product->name }}
                                                                    </div>
                                                                    @if ($product->is_campaign)
                                                                        <span
                                                                            class="text-[9px] font-bold text-rose-400 bg-rose-500/10 border border-rose-500/20 px-1.5 py-0.5 rounded">%{{ $product->discount_rate }}
                                                                            İndirim</span>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="px-6 py-4 text-slate-400">
                                                            {{ $product->category }}@if ($product->subcategory)
                                                                / {{ $product->subcategory }}
                                                            @endif
                                                        </td>
                                                        <td class="px-6 py-4 font-mono text-xs">
                                                            @if ($product->width)
                                                                {{ $product->width }}x{{ $product->height }} cm
                                                            @else
                                                                -
                                                            @endif
                                                        </td>
                                                        <td class="px-6 py-4 font-semibold text-white">
                                                            {{ number_format($product->price, 2) }} TL</td>
                                                        <td class="px-6 py-4 text-center">
                                                            <form
                                                                action="{{ route('admin.products.delete', $product->id) }}"
                                                                method="POST"
                                                                onsubmit="return confirm('Silmek istediğinize emin misiniz?');">
                                                                @csrf
                                                                <button type="submit"
                                                                    class="px-3 py-1.5 bg-red-600/20 hover:bg-red-600 text-red-300 hover:text-white border border-red-500/20 hover:border-red-600 rounded-lg text-xs font-semibold transition-all cursor-pointer">Sil</button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="6" class="px-6 py-8 text-center text-slate-500">
                                                            Kayıtlı ürün bulunmuyor.</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="glass rounded-2xl border border-white/10 overflow-hidden shadow-xl p-6">
                            <div class="flex items-center justify-between gap-4 mb-4">
                                <div>
                                    <h3 class="font-bold text-lg text-white">Beğenilen / En Çok Derecelendirilmiş Ürünler
                                    </h3>
                                    <p class="text-xs text-slate-400 mt-1">Yüksek puan alan ürünleri buradan takip
                                        edebilirsiniz.</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                                @forelse($featuredProducts as $product)
                                    <div class="rounded-xl border border-white/10 bg-slate-950/40 p-4">
                                        <div class="flex items-center justify-between gap-2">
                                            <div>
                                                <div class="font-semibold text-white">{{ $product->name }}</div>
                                                <div class="text-xs text-slate-400">{{ $product->category }} /
                                                    {{ $product->subcategory }}</div>
                                            </div>
                                            <span
                                                class="px-2 py-1 rounded-full bg-amber-500/15 text-amber-300 text-xs font-bold">★
                                                {{ number_format($product->ratings_avg_stars ?? 0, 1) }}</span>
                                        </div>
                                        <div class="mt-3 text-sm text-slate-400">{{ $product->ratings_count }}
                                            değerlendirme
                                        </div>
                                    </div>
                                @empty
                                    <div class="md:col-span-2 xl:col-span-3 text-sm text-slate-500">Henüz değerlendirilmiş
                                        ürün
                                        yok.
                                    </div>
                                @endforelse
                            </div>
                        </div>

                    </div>

                    <!-- 3. ÜRETİM & İŞ BİRLİKLERİ TAB -->
                    <div id="partners-tab" class="tab-content hidden space-y-6">
                        <div class="glass rounded-2xl border border-white/10 overflow-hidden shadow-xl">
                            <div class="p-6 border-b border-white/5 bg-slate-900/30">
                                <h3 class="font-bold text-lg text-white">İş Ortağı / Ekip Ekle</h3>
                            </div>
                            <form action="{{ route('admin.partners.store') }}" method="POST"
                                class="grid grid-cols-1 md:grid-cols-5 gap-4 p-6 bg-slate-950/20 items-end">
                                @csrf
                                <div>
                                    <label
                                        class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Adı
                                        /
                                        Kurum
                                        Adı</label>
                                    <input type="text" name="name" required
                                        class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm">
                                </div>
                                <div>
                                    <label
                                        class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Alt
                                        Başlık
                                        / Görevi</label>
                                    <input type="text" name="title" required
                                        class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm">
                                </div>
                                <div>
                                    <label
                                        class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Görünüm
                                        Alanı</label>
                                    <select name="type" required
                                        class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm">
                                        @foreach ($categories->where('type', 'partners') as $pCat)
                                            <option value="{{ $pCat->slug }}">{{ $pCat->name }}</option>
                                        @endforeach
                                        @if ($categories->where('type', 'partners')->isEmpty())
                                            <option value="ekip">Ekip Üyeleri</option>
                                            <option value="ekosistem">Üretim İş Birlikleri</option>
                                        @endif
                                    </select>
                                </div>
                                <div>
                                    <label
                                        class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Sıralama</label>
                                    <input type="number" name="sort_order" value="0"
                                        class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm">
                                </div>
                                <button type="submit"
                                    class="py-2.5 bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white font-bold rounded-xl shadow-lg transition-all text-sm cursor-pointer">Sisteme
                                    Ekle</button>
                            </form>

                            <div
                                class="p-6 border-b border-white/5 bg-slate-900/30 flex flex-col md:flex-row md:items-center justify-between gap-4">
                                <h3 class="font-bold text-lg text-white">İş Birliği & Ekip Sıralama</h3>
                                <input type="text" onkeyup="filterTable('partners-table-body', this.value)"
                                    placeholder="Arama yap..."
                                    class="px-4 py-2 bg-slate-950/50 border border-white/10 rounded-xl text-white text-sm w-full md:w-64 focus:outline-none focus:border-indigo-500">
                            </div>

                            <form action="{{ route('admin.partners.sort') }}" method="POST">
                                @csrf
                                <div class="overflow-x-auto">
                                    <table class="w-full text-left border-collapse">
                                        <thead>
                                            <tr
                                                class="border-b border-white/5 text-slate-400 uppercase text-[10px] tracking-widest font-bold bg-slate-900/10">
                                                <th class="px-6 py-4 w-20">Sıra No</th>
                                                <th class="px-6 py-4">Adı / Kurum</th>
                                                <th class="px-6 py-4">Başlık / Görev</th>
                                                <th class="px-6 py-4">Grup</th>
                                                <th class="px-6 py-4 text-center">İşlemler</th>
                                            </tr>
                                        </thead>
                                        <tbody id="partners-table-body"
                                            class="divide-y divide-white/5 text-sm text-slate-300">
                                            @forelse($partners->sortBy('sort_order') as $partner)
                                                <tr class="hover:bg-white/5 transition-all">
                                                    <td class="px-6 py-4">
                                                        <input type="number" name="orders[{{ $partner->id }}]"
                                                            value="{{ $partner->sort_order }}"
                                                            class="w-16 px-2 py-1 bg-slate-900/50 border border-white/10 rounded text-center text-white text-xs">
                                                    </td>
                                                    <td class="px-6 py-4 font-semibold text-white">{{ $partner->name }}
                                                    </td>
                                                    <td class="px-6 py-4 text-slate-400">{{ $partner->title }}</td>
                                                    <td class="px-6 py-4">
                                                        <span
                                                            class="px-2 py-0.5 rounded text-xs font-semibold {{ $partner->type === 'ekip' ? 'bg-purple-500/20 text-purple-300' : 'bg-blue-500/20 text-blue-300' }}">
                                                            {{ $categories->where('type', 'partners')->where('slug', $partner->type)->first()->name ?? ($partner->type === 'ekip' ? 'Ekip' : ($partner->type === 'ekosistem' ? 'İş Birliği' : ucfirst($partner->type))) }}
                                                        </span>
                                                    </td>
                                                    <td
                                                        class="px-6 py-4 text-center flex items-center justify-center gap-2">
                                                        <button type="button"
                                                            onclick="openPartnerEditModal({{ json_encode($partner) }})"
                                                            class="px-2.5 py-1 bg-indigo-600/20 hover:bg-indigo-600 text-indigo-300 hover:text-white rounded border border-indigo-500/20 text-xs font-semibold cursor-pointer">Düzenle</button>
                                                        <button type="button"
                                                            onclick="confirmDeletePartner({{ $partner->id }})"
                                                            class="px-2.5 py-1 bg-red-600/20 hover:bg-red-600 text-red-300 hover:text-white rounded border border-red-500/20 text-xs font-semibold cursor-pointer">Sil</button>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="5" class="px-6 py-8 text-center text-slate-500">Veri
                                                        bulunmuyor.
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                                <div class="p-6 bg-slate-900/10 border-t border-white/5 text-right">
                                    <button type="submit"
                                        class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white font-bold rounded-xl shadow-lg transition-all text-sm cursor-pointer">Sıralamayı
                                        Kaydet</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- 4. SİPARİŞ YÖNETİMİ TAB -->
                    <div id="orders-tab" class="tab-content hidden space-y-6">
                        <div class="glass rounded-2xl border border-white/10 overflow-hidden shadow-xl">
                            <div class="p-6 border-b border-white/5 bg-slate-900/30">
                                <h3 class="font-bold text-lg text-white">Sipariş Yönetimi</h3>
                            </div>

                            <form id="bulk-delete-orders-form" action="{{ route('admin.orders.bulk-delete') }}"
                                method="POST">
                                @csrf
                                <div class="p-4 bg-slate-950/20 border-b border-white/5 flex items-center gap-3">
                                    <button type="submit"
                                        onclick="return confirm('Seçilen tüm siparişleri silmek istediğinize emin misiniz?')"
                                        class="px-4 py-2 bg-red-600/30 text-red-400 hover:bg-red-600 hover:text-white border border-red-500/20 rounded-xl text-xs font-bold transition-all cursor-pointer">
                                        Seçilenleri Toplu Sil
                                    </button>
                                    <button type="button"
                                        onclick="selectAllInForm('orders-table-body', '.order-checkbox')"
                                        class="px-4 py-2 bg-slate-700/30 text-slate-300 hover:bg-slate-700 border border-white/10 rounded-xl text-xs font-bold transition-all cursor-pointer">
                                        Tümünü Seç / Kaldır
                                    </button>
                                </div>

                                <div class="overflow-x-auto">
                                    <table class="w-full text-left border-collapse">
                                        <thead>
                                            <tr
                                                class="border-b border-white/5 text-slate-400 uppercase text-[10px] tracking-widest font-bold bg-slate-900/10">
                                                <th class="px-6 py-4 w-12 text-center">
                                                    <input type="checkbox"
                                                        onclick="toggleCheckboxGroup(this, '.order-checkbox')"
                                                        class="w-4 h-4 text-indigo-500 bg-slate-900 border-white/10 rounded">
                                                </th>
                                                <th class="px-6 py-4">ID</th>
                                                <th class="px-6 py-4">Müşteri</th>
                                                <th class="px-6 py-4">Sipariş Detayı</th>
                                                <th class="px-6 py-4">Tutar</th>
                                                <th class="px-6 py-4">İl / İlçe</th>
                                                <th class="px-6 py-4">Adres</th>
                                                <th class="px-6 py-4">Telefon</th>
                                                <th class="px-6 py-4">Ödeme</th>
                                                <th class="px-6 py-4">Durum</th>
                                                <th class="px-6 py-4 text-center">İşlemler</th>
                                            </tr>
                                        </thead>
                                        <tbody id="orders-table-body"
                                            class="divide-y divide-white/5 text-sm text-slate-300">
                                            @forelse($orders as $order)
                                                <tr class="hover:bg-white/5 transition-all">
                                                    <td class="px-6 py-4 text-center">
                                                        <input type="checkbox" name="ids[]"
                                                            value="{{ $order->id }}"
                                                            class="order-checkbox w-4 h-4 text-indigo-500 bg-slate-900 border-white/10 rounded">
                                                    </td>
                                                    <td class="px-6 py-4 font-mono text-slate-500">#{{ $order->id }}
                                                    </td>
                                                    <td class="px-6 py-4 font-semibold text-white">
                                                        {{ $order->user->name ?? 'Ziyaretçi' }}
                                                    </td>
                                                    <td class="px-6 py-4 max-w-xs">
                                                        @foreach ($order->items as $item)
                                                            <div class="text-xs text-slate-400 truncate">
                                                                {{ $item->product->name ?? 'Silinmiş Ürün' }}
                                                                x{{ $item->quantity }}
                                                            </div>
                                                        @endforeach
                                                    </td>
                                                    <td class="px-6 py-4 font-semibold text-white whitespace-nowrap">
                                                        {{ number_format($order->total_price, 2) }} TL</td>
                                                    <td class="px-6 py-4 text-slate-400 text-xs">
                                                        @if ($order->il)
                                                            <div class="font-semibold text-slate-300">{{ $order->il }}
                                                            </div>
                                                            <div>{{ $order->ilce }}</div>
                                                        @else
                                                            <span class="text-slate-600">-</span>
                                                        @endif
                                                    </td>
                                                    <td class="px-6 py-4 max-w-[150px]">
                                                        @if ($order->adres)
                                                            <div class="text-xs text-slate-400 truncate"
                                                                title="{{ $order->adres }}@if ($order->kapi_no) No: {{ $order->kapi_no }} @endif">
                                                                {{ $order->adres }}@if ($order->kapi_no)
                                                                    / {{ $order->kapi_no }}
                                                                @endif
                                                            </div>
                                                        @else
                                                            <span class="text-xs text-slate-600">-</span>
                                                        @endif
                                                    </td>
                                                    <td class="px-6 py-4 text-xs text-slate-400">
                                                        {{ $order->telefon ?? '-' }}
                                                    </td>
                                                    <td class="px-6 py-4">
                                                        <form
                                                            action="{{ route('admin.orders.toggle-payment', $order->id) }}"
                                                            method="POST">
                                                            @csrf
                                                            <button type="submit"
                                                                class="px-2.5 py-1 rounded text-xs font-semibold border cursor-pointer transition-all {{ $order->payment_status === 'paid' ? 'bg-green-500/20 text-green-300 border-green-500/30' : 'bg-red-500/20 text-red-300 border-red-500/30' }}">
                                                                {{ $order->payment_status === 'paid' ? 'Ödendi' : 'Ödenmedi' }}
                                                            </button>
                                                        </form>
                                                    </td>
                                                    <td class="px-6 py-4">
                                                        <form
                                                            action="{{ route('admin.orders.update-status', $order->id) }}"
                                                            method="POST" class="flex gap-2">
                                                            @csrf
                                                            <select name="status"
                                                                class="bg-slate-900 border border-white/10 rounded px-2 py-1 text-xs text-slate-300">
                                                                <option value="pending"
                                                                    {{ ($order->status ?? 'pending') === 'pending' ? 'selected' : '' }}>
                                                                    Onay Bekliyor</option>
                                                                <option value="processing"
                                                                    {{ ($order->status ?? '') === 'processing' ? 'selected' : '' }}>
                                                                    Hazırlanıyor</option>
                                                                <option value="shipping"
                                                                    {{ ($order->status ?? '') === 'shipping' ? 'selected' : '' }}>
                                                                    Kargoda</option>
                                                                <option value="completed"
                                                                    {{ ($order->status ?? '') === 'completed' ? 'selected' : '' }}>
                                                                    Tamamlandı</option>
                                                            </select>
                                                            <button type="submit"
                                                                class="px-2 py-1 bg-white/5 hover:bg-white/10 text-white rounded text-xs border border-white/10">✓</button>
                                                        </form>
                                                    </td>
                                                    <td class="px-6 py-4 text-center">
                                                        <form action="{{ route('admin.orders.delete', $order->id) }}"
                                                            method="POST"
                                                            onsubmit="return confirm('Silmek istediğinize emin misiniz?');">
                                                            @csrf
                                                            <button type="submit"
                                                                class="px-3 py-1.5 bg-red-600/20 hover:bg-red-600 text-red-300 hover:text-white border border-red-500/20 hover:border-red-600 rounded-lg text-xs font-semibold transition-all cursor-pointer">Sil</button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="11" class="px-6 py-8 text-center text-slate-500">
                                                        Sipariş
                                                        bulunmuyor.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- 5. KATEGORİLER & SAYFALAR TAB -->
                    <div id="categories-pages-tab" class="tab-content hidden space-y-6">
                        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                            <!-- Kategoriler Formu & Listesi -->
                            <div class="glass rounded-2xl p-6 border border-white/10 space-y-6 shadow-xl">
                                <h3 class="font-bold text-lg text-white">Kategori ve Alt Kategori Ekle</h3>
                                <form action="{{ route('admin.categories.add') }}" method="POST" class="space-y-4">
                                    @csrf
                                    <div>
                                        <label
                                            class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Kategori
                                            Türü</label>
                                        <select name="type" id="cat-type-select" required
                                            onchange="toggleParentCategorySelector(this.value)"
                                            class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm">
                                            <option value="products">Ürünler</option>
                                            <option value="about">Hakkımızda</option>
                                            <option value="partners">Üretim & İş Birlikleri (Görünüm Alanları)</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label
                                            class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Kategori
                                            Adı</label>
                                        <input type="text" name="name" required
                                            class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm">
                                    </div>
                                    <div id="parent-category-block">
                                        <label
                                            class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Üst
                                            Kategori (Alt Kategori için seçin)</label>
                                        <select name="parent_id" id="cat-parent-select"
                                            class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm">
                                            <option value="">Yok (Ana Kategori Olacak)</option>
                                            @foreach ($categories->whereNull('parent_id') as $cat)
                                                <option value="{{ $cat->id }}" data-type="{{ $cat->type }}">
                                                    {{ $cat->name }}
                                                    ({{ $cat->type === 'products' ? 'Ürün' : 'Hakkımızda' }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <button type="submit"
                                        class="w-full py-3 bg-indigo-600 hover:bg-indigo-500 text-white font-bold rounded-xl transition-all text-sm cursor-pointer shadow-lg shadow-indigo-600/10">Kategori
                                        Oluştur</button>
                                </form>

                                <div class="border-t border-white/5 pt-4">
                                    <h4 class="font-bold text-sm text-white mb-3">Mevcut Kategoriler</h4>
                                    <div class="max-h-72 overflow-y-auto space-y-2 pr-2">
                                        @foreach ($categories->whereNull('parent_id') as $cat)
                                            <div class="rounded-xl border border-white/5 bg-white/5 overflow-hidden">
                                                <div class="flex items-center justify-between p-3">
                                                    <div class="flex items-center gap-2">
                                                        <button type="button"
                                                            onclick="toggleCategoryGroup('cat-{{ $cat->id }}', 'cat-icon-{{ $cat->id }}')"
                                                            class="flex items-center gap-2 text-left">
                                                            <span id="cat-icon-{{ $cat->id }}"
                                                                class="text-indigo-300 transition-transform duration-200">▸</span>
                                                            <span
                                                                class="font-semibold text-white text-sm">{{ $cat->name }}</span>
                                                        </button>
                                                        <span
                                                            class="text-[10px] text-indigo-400 font-bold uppercase px-1.5 py-0.5 rounded bg-indigo-500/10">{{ $cat->type === 'products' ? 'Ürünler' : 'Hakkımızda' }}</span>
                                                    </div>
                                                    <div class="flex items-center gap-2">
                                                        <button type="button"
                                                            onclick="openCategoryEditModal({{ json_encode($cat) }})"
                                                            class="text-xs text-indigo-300 hover:text-white font-bold">Düzenle</button>
                                                        <form action="{{ route('admin.categories.delete', $cat->id) }}"
                                                            method="POST">
                                                            @csrf
                                                            <button type="submit"
                                                                class="text-xs text-red-400 hover:text-red-300 font-bold">Sil</button>
                                                        </form>
                                                    </div>
                                                </div>
                                                @if ($cat->children->count() > 0)
                                                    <div id="cat-{{ $cat->id }}"
                                                        class="hidden border-t border-white/5 bg-slate-950/30 px-3 py-2 space-y-2">
                                                        @foreach ($cat->children as $sub)
                                                            <div
                                                                class="flex items-center justify-between p-2.5 bg-white/5 border border-white/5 rounded-lg">
                                                                <span class="text-xs text-slate-300">—
                                                                    {{ $sub->name }}</span>
                                                                <div class="flex items-center gap-2">
                                                                    <button type="button"
                                                                        onclick="openCategoryEditModal({{ json_encode($sub) }})"
                                                                        class="text-xs text-indigo-300 hover:text-white font-bold">Düzenle</button>
                                                                    <form
                                                                        action="{{ route('admin.categories.delete', $sub->id) }}"
                                                                        method="POST">
                                                                        @csrf
                                                                        <button type="submit"
                                                                            class="text-xs text-red-400 hover:text-red-300 font-bold">Sil</button>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <!-- Sayfa Oluşturma & Listesi -->
                            <div class="glass rounded-2xl p-6 border border-white/10 space-y-6 shadow-xl xl:col-span-2">
                                <h3 class="font-bold text-lg text-white">Yeni Sayfa Ekle (Hakkımızda vb.)</h3>
                                <form action="{{ route('admin.pages.add') }}" method="POST" class="space-y-4">
                                    @csrf
                                    <div>
                                        <label
                                            class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Sayfa
                                            Başlığı</label>
                                        <input type="text" name="title" required
                                            class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm"
                                            placeholder="Örn: Sürdürülebilirlik Raporu">
                                    </div>
                                    <div>
                                        <label
                                            class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">İlişkili
                                            Hakkımızda Alt Kategorisi (İsteğe Bağlı)</label>
                                        <select name="category_id"
                                            class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm">
                                            <option value="">Kategori Yok (Genel Hakkımızda Sayfası)</option>
                                            @foreach ($categories->where('type', 'about')->whereNotNull('parent_id') as $cat)
                                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label
                                            class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Sayfa
                                            İçeriği</label>
                                        <textarea name="content" rows="6"
                                            class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm resize-none"
                                            placeholder="HTML veya Düz yazı girin..."></textarea>
                                    </div>
                                    <button type="submit"
                                        class="w-full py-3 bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-400 hover:to-purple-500 text-white font-bold rounded-xl transition-all text-sm cursor-pointer shadow-lg">Sayfa
                                        Yayınla</button>
                                </form>

                                <div class="border-t border-white/5 pt-4">
                                    <h4 class="font-bold text-sm text-white mb-3">Mevcut Custom Sayfalar</h4>
                                    <div class="max-h-60 overflow-y-auto space-y-2 pr-2">
                                        @forelse(\App\Models\Page::all() as $page)
                                            <div
                                                class="flex items-center justify-between p-3 bg-white/5 border border-white/5 rounded-xl">
                                                <div>
                                                    <span
                                                        class="font-semibold text-white text-sm">{{ $page->title }}</span>
                                                    <span
                                                        class="text-[9px] text-slate-500 font-mono ml-2">/sayfa/{{ $page->slug }}</span>
                                                </div>
                                                <div class="flex items-center gap-2">
                                                    <button type="button"
                                                        onclick="openPageEditModal({{ json_encode($page) }})"
                                                        class="text-xs text-indigo-300 hover:text-white font-bold">Düzenle</button>
                                                    <form action="{{ route('admin.pages.delete', $page->id) }}"
                                                        method="POST">
                                                        @csrf
                                                        <button type="submit"
                                                            class="text-xs text-red-400 hover:text-red-300 font-bold">Sil</button>
                                                    </form>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="text-slate-500 text-center text-xs py-4">Ekli sayfa bulunmuyor.
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Görünüm Alanı (İş Birlikleri Kategorileri) Yönetimi -->
                        <div class="glass rounded-2xl p-6 border border-white/10 space-y-6 shadow-xl mt-6">
                            <div class="border-b border-white/5 pb-4">
                                <h3 class="font-bold text-lg text-white">İş Birliği Görünüm Alanları Yönetimi (Grup
                                    Yönetimi)
                                </h3>
                                <p class="text-xs text-slate-400 mt-1">Üretim & İş Birlikleri sekmesindeki görünüm
                                    gruplarını
                                    ekleyin,
                                    güncelleyin veya silin.</p>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <!-- Ekle Formu -->
                                <div class="space-y-4">
                                    <h4 class="font-bold text-sm text-indigo-400 uppercase tracking-wider">Yeni Görünüm
                                        Grubu
                                        Ekle</h4>
                                    <form action="{{ route('admin.categories.add') }}" method="POST" class="space-y-3">
                                        @csrf
                                        <input type="hidden" name="type" value="partners">
                                        <div>
                                            <label
                                                class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Grup
                                                Adı</label>
                                            <input type="text" name="name" required
                                                placeholder="Örn: Ekip, Ekosistem, Çözüm Ortakları"
                                                class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm">
                                        </div>
                                        <button type="submit"
                                            class="w-full py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white font-bold rounded-xl text-xs transition-all shadow-md">Grup
                                            Ekle</button>
                                    </form>
                                </div>

                                <!-- Liste -->
                                <div class="md:col-span-2 space-y-4">
                                    <h4 class="font-bold text-sm text-indigo-400 uppercase tracking-wider">Mevcut Görünüm
                                        Grupları</h4>
                                    <div class="max-h-60 overflow-y-auto space-y-2 pr-2">
                                        @foreach ($categories->where('type', 'partners') as $pCat)
                                            <div
                                                class="flex items-center justify-between p-3 bg-white/5 border border-white/5 rounded-xl">
                                                <div>
                                                    <span
                                                        class="font-semibold text-white text-sm">{{ $pCat->name }}</span>
                                                    <span
                                                        class="text-[10px] text-slate-550 font-mono ml-2">({{ $pCat->slug }})</span>
                                                </div>
                                                <div class="flex items-center gap-2">
                                                    <button type="button"
                                                        onclick="openCategoryEditModal({{ json_encode($pCat) }})"
                                                        class="text-xs text-indigo-300 hover:text-white font-bold">Düzenle</button>
                                                    <form action="{{ route('admin.categories.delete', $pCat->id) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Bu grubu silmek istediğinize emin misiniz? Bu gruba bağlı iş birlikleri/ekip üyeleri silinebilir veya grupsuz kalabilir.')">
                                                        @csrf
                                                        <button type="submit"
                                                            class="text-xs text-red-400 hover:text-red-300 font-bold">Sil</button>
                                                    </form>
                                                </div>
                                            </div>
                                        @endforeach
                                        @if ($categories->where('type', 'partners')->isEmpty())
                                            <div class="text-slate-500 text-center text-xs py-4">Özel grup tanımlanmamış.
                                                Varsayılan
                                                gruplar (Ekip / İş Birliği) kullanılmaktadır.</div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 6. MESAJLAR & BİLDİRİMLER TAB -->
                    <div id="messages-tab" class="tab-content hidden space-y-6">
                        <div class="glass rounded-2xl border border-white/10 overflow-hidden shadow-xl">
                            <div
                                class="p-6 border-b border-white/5 bg-slate-900/30 flex flex-col md:flex-row md:items-center justify-between gap-4">
                                <div>
                                    <h3 class="font-bold text-lg text-white">Mesaj İstekleri ve Bildirim Merkezi</h3>
                                    <p class="text-xs text-slate-400 mt-1">Sol tarafta gelen istekleri görüntüleyin, sağ
                                        tarafta detaylarını inceleyin.</p>
                                </div>
                                <form id="bulk-delete-messages-form" action="{{ route('admin.messages.bulk-delete') }}"
                                    method="POST" class="flex items-center gap-2">
                                    @csrf
                                    <button type="submit"
                                        onclick="return confirm('Seçilen tüm mesajları silmek istediğinize emin misiniz?')"
                                        class="px-4 py-2 bg-red-600/30 text-red-400 hover:bg-red-600 hover:text-white border border-red-500/20 rounded-xl text-xs font-bold transition-all cursor-pointer">
                                        Seçilenleri Toplu Sil
                                    </button>
                                </form>
                            </div>
                            <div class="grid grid-cols-1 xl:grid-cols-3">
                                <div
                                    class="xl:col-span-1 border-b xl:border-b-0 xl:border-r border-white/5 bg-slate-950/20">
                                    <div class="p-4 border-b border-white/5">
                                        <input type="text" onkeyup="filterTable('messages-table-body', this.value)"
                                            placeholder="Mesaj ara..."
                                            class="w-full px-4 py-2 bg-slate-950/50 border border-white/10 rounded-xl text-white text-sm focus:outline-none focus:border-indigo-500">
                                    </div>
                                    <div id="messages-table-body" class="divide-y divide-white/5">
                                        @forelse($messages as $msg)
                                            <div class="w-full p-4 hover:bg-white/5 transition-all">
                                                <div class="flex items-start justify-between gap-3 cursor-pointer"
                                                    onclick="showMessageDetail({{ json_encode(['id' => $msg->id, 'name' => $msg->name, 'email' => $msg->email, 'subject' => $msg->subject, 'message' => $msg->message, 'created_at' => $msg->created_at->format('d.m.Y H:i')]) }})">
                                                    <div class="flex items-center gap-2">
                                                        <input type="checkbox" name="ids[]"
                                                            value="{{ $msg->id }}" form="bulk-delete-messages-form"
                                                            class="message-checkbox w-4 h-4 text-indigo-500 bg-slate-900 border-white/10 rounded shrink-0"
                                                            onclick="event.stopPropagation()">
                                                        <div class="flex-1">
                                                            <div class="font-semibold text-white">{{ $msg->name }}
                                                            </div>
                                                            <div class="text-xs text-slate-400 mt-1">
                                                                {{ Str::limit($msg->subject, 30) }}</div>
                                                        </div>
                                                    </div>
                                                    <span
                                                        class="text-[10px] text-slate-500">{{ $msg->created_at->format('d.m.Y') }}</span>
                                                </div>
                                                <div class="mt-3 flex items-center justify-end gap-2">
                                                    <button type="button"
                                                        onclick="event.stopPropagation(); openMessageEditModal({{ json_encode(['id' => $msg->id, 'name' => $msg->name, 'email' => $msg->email, 'subject' => $msg->subject, 'message' => $msg->message]) }})"
                                                        class="px-2.5 py-1 bg-indigo-600/20 hover:bg-indigo-600 text-indigo-300 hover:text-white rounded border border-indigo-500/20 text-xs font-semibold cursor-pointer">
                                                        Düzenle
                                                    </button>
                                                    <form action="{{ route('admin.messages.delete', $msg->id) }}"
                                                        method="POST" class="inline-block"
                                                        onsubmit="return confirm('Bu mesajı silmek istediğinize emin misiniz?');">
                                                        @csrf
                                                        <button type="submit"
                                                            class="px-2.5 py-1 bg-red-600/20 hover:bg-red-600 text-red-300 hover:text-white rounded border border-red-500/20 text-xs font-semibold cursor-pointer">Sil</button>
                                                    </form>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="p-6 text-sm text-slate-500 text-center">Gelen kutusu boş.</div>
                                        @endforelse
                                    </div>
                                </div>
                                <div class="xl:col-span-2 p-6">
                                    <div id="message-detail-card"
                                        class="rounded-2xl border border-white/10 bg-slate-950/40 p-6 min-h-[260px]">
                                        @if ($messages->isNotEmpty())
                                            @php($firstMessage = $messages->first())
                                            <div class="flex items-start justify-between gap-3">
                                                <div>
                                                    <div
                                                        class="text-xs uppercase text-indigo-400 font-semibold tracking-wider">
                                                        Gelen
                                                        Mesaj</div>
                                                    <h4 class="text-xl font-bold text-white mt-2">
                                                        {{ $firstMessage->subject }}</h4>
                                                </div>
                                                <span
                                                    class="text-xs text-slate-500">{{ $firstMessage->created_at->format('d.m.Y H:i') }}</span>
                                            </div>
                                            <div class="mt-6 space-y-4 text-sm text-slate-300">
                                                <div><span class="text-slate-500">Gönderen:</span> <span
                                                        class="text-white font-semibold">{{ $firstMessage->name }}</span>
                                                </div>
                                                <div><span class="text-slate-500">E-posta:</span> <span
                                                        class="text-indigo-300">{{ $firstMessage->email }}</span></div>
                                                <div
                                                    class="whitespace-pre-line rounded-xl border border-white/10 bg-white/5 p-4 text-slate-400">
                                                    {{ $firstMessage->message }}</div>
                                            </div>
                                        @else
                                            <div class="text-sm text-slate-500">Henüz görüntülenecek mesaj yok.</div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <form id="bulk-delete-applications-form" action="{{ route('admin.applications.bulk-delete') }}"
                            method="POST">
                            @csrf
                            <div class="glass rounded-2xl border border-white/10 overflow-hidden shadow-xl">
                                <div
                                    class="p-6 border-b border-white/5 bg-slate-900/30 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                                    <div>
                                        <h3 class="font-bold text-lg text-white">Gelen İş Başvuruları</h3>
                                        <p class="text-xs text-slate-400 mt-1">Form üzerinden gönderilen CV ve başvuru
                                            detaylarını yönetin</p>
                                    </div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <button type="submit"
                                            onclick="return confirm('Seçilen tüm başvuruları silmek istediğinize emin misiniz?')"
                                            class="px-4 py-2 bg-red-600/30 text-red-400 hover:bg-red-600 hover:text-white border border-red-500/20 rounded-xl text-xs font-bold transition-all cursor-pointer">
                                            Seçilenleri Toplu Sil
                                        </button>
                                        <input type="text" onkeyup="filterTable('applications-table-body', this.value)"
                                            placeholder="Başvuru ara..."
                                            class="px-4 py-2 bg-slate-950/50 border border-white/10 rounded-xl text-white text-sm w-full md:w-64 focus:outline-none focus:border-indigo-500">
                                    </div>
                                </div>

                                <div class="p-4 bg-slate-950/20 border-b border-white/5">
                                    <button type="button"
                                        onclick="selectAllInForm('applications-table-body', '.application-checkbox')"
                                        class="px-4 py-2 bg-slate-700/30 text-slate-300 hover:bg-slate-700 border border-white/10 rounded-xl text-xs font-bold transition-all cursor-pointer">
                                        Tümünü Seç / Kaldır
                                    </button>
                                </div>

                                <div class="overflow-x-auto">
                                    <table class="w-full text-left border-collapse">
                                        <thead>
                                            <tr
                                                class="border-b border-white/5 text-slate-400 uppercase text-[10px] tracking-widest font-bold bg-slate-900/10">
                                                <th class="px-6 py-4 w-12 text-center">
                                                    <input type="checkbox"
                                                        onclick="toggleCheckboxGroup(this, '.application-checkbox')"
                                                        class="w-4 h-4 text-indigo-500 bg-slate-900 border-white/10 rounded">
                                                </th>
                                                <th class="px-6 py-4">Tarih</th>
                                                <th class="px-6 py-4">Ad Soyad</th>
                                                <th class="px-6 py-4">E-posta</th>
                                                <th class="px-6 py-4">Telefon</th>
                                                <th class="px-6 py-4">CV</th>
                                                <th class="px-6 py-4">Mesaj</th>
                                                <th class="px-6 py-4 text-center">İşlem</th>
                                            </tr>
                                        </thead>
                                        <tbody id="applications-table-body"
                                            class="divide-y divide-white/5 text-sm text-slate-300">
                                            @forelse($applications as $application)
                                                <tr class="hover:bg-white/5 transition-all">
                                                    <td class="px-6 py-4 text-center">
                                                        <input type="checkbox" name="ids[]"
                                                            value="{{ $application->id }}"
                                                            class="application-checkbox w-4 h-4 text-indigo-500 bg-slate-900 border-white/10 rounded">
                                                    </td>
                                                    <td class="px-6 py-4 font-mono text-xs text-slate-500">
                                                        {{ $application->created_at->format('d.m.Y H:i') }}</td>
                                                    <td class="px-6 py-4 font-semibold text-white">
                                                        {{ $application->name }}
                                                    </td>
                                                    <td class="px-6 py-4 text-indigo-400">{{ $application->email }}</td>
                                                    <td class="px-6 py-4 text-slate-300">{{ $application->phone }}</td>
                                                    <td class="px-6 py-4 text-slate-300">
                                                        @if ($application->cv_path)
                                                            <a href="/{{ $application->cv_path }}" target="_blank"
                                                                class="text-indigo-300 underline">İndir</a>
                                                        @else
                                                            <span class="text-slate-500">Yok</span>
                                                        @endif
                                                    </td>
                                                    <td
                                                        class="px-6 py-4 max-w-sm whitespace-pre-line text-xs text-slate-400">
                                                        {{ \Illuminate\Support\Str::limit($application->message, 80) }}
                                                    </td>
                                                    <td class="px-6 py-4 text-center">
                                                        <div class="flex flex-col items-center justify-center gap-2">
                                                            <button type="button"
                                                                onclick="openApplicationEditModal({{ json_encode($application) }})"
                                                                class="px-3 py-1.5 bg-indigo-600/20 hover:bg-indigo-600 text-indigo-300 hover:text-white rounded-lg text-xs font-semibold transition-all cursor-pointer">Düzenle</button>
                                                            <form
                                                                action="{{ route('admin.applications.delete', $application->id) }}"
                                                                method="POST">
                                                                @csrf
                                                                <button type="submit"
                                                                    onclick="return confirm('Bu başvuruyu silmek istediğinize emin misiniz?');"
                                                                    class="px-3 py-1.5 bg-red-600/20 hover:bg-red-600 text-red-300 hover:text-white rounded-lg text-xs font-semibold transition-all cursor-pointer">Sil</button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="8" class="px-6 py-8 text-center text-slate-500">Gelen
                                                        iş
                                                        başvurusu bulunmuyor.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- 7. İLETİŞİM AYARLARI TAB -->
                    <div id="settings-tab" class="tab-content hidden space-y-6">
                        <div class="glass rounded-2xl border border-white/10 p-6 shadow-xl max-w-3xl">
                            <h3 class="font-bold text-lg text-white mb-4">İletişim ve Adres Ayarları</h3>
                            <p class="text-xs text-slate-400 mb-6">Burada güncelleyeceğiniz bilgiler doğrudan İletişim
                                sayfasında
                                dinamik olarak görüntülenecektir.</p>

                            <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-4">
                                @csrf
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <!--e posta-->
                                    <div>
                                        <label
                                            class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">E-posta
                                            Adresi 1</label>
                                        <input type="email" name="contact_email_1"
                                            value="{{ $globalSettings['contact_email_1'] ?? '' }}"
                                            class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm">
                                    </div>
                                    <div>
                                        <label
                                            class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">E-posta
                                            Adresi 2</label>
                                        <input type="email" name="contact_email_2"
                                            value="{{ $globalSettings['contact_email_2'] ?? '' }}"
                                            class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm">
                                    </div>
                                </div>

                                <!--telefon-->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label
                                            class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">İletişim
                                            Telefon Numarası</label>
                                        <input type="text" name="contact2_phone"
                                            value="{{ $globalSettings['contact2_phone'] ?? '' }}"
                                            class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm">
                                    </div>
                                    <div>
                                        <label
                                            class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">İletişim
                                            Telefon Numarası</label>
                                        <input type="text" name="contact_phone"
                                            value="{{ $globalSettings['contact_phone'] ?? '' }}"
                                            class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm">
                                    </div>
                                </div>
                                <!--adres-->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label
                                            class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Ofis
                                            Adresi</label>
                                        <textarea name="contact_address" rows="3"
                                            class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm resize-none">{{ $globalSettings['contact_address'] ?? '' }}</textarea>
                                    </div>

                                    <div>
                                        <label
                                            class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Ofis
                                            Adresi</label>
                                        <textarea name="contact1_address" rows="3"
                                            class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm resize-none">
                                    {{ $globalSettings['contact1_address'] ?? '' }}</textarea>
                                    </div>
                                </div>

                                <div>
                                    <label
                                        class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Ofis
                                        Adresi</label>
                                    <textarea name="contact2_address" rows="3"
                                        class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm resize-none">
                                    {{ $globalSettings['contact2_address'] ?? '' }}</textarea>
                                </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Ofis
                                Adresi</label>
                            <textarea name="contact3_address" rows="3"
                                class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm resize-none">
                                    {{ $globalSettings['contact3_address'] ?? '' }}</textarea>
                        </div>
                    </div>


                    <button type="submit"
                        class="w-full py-3 bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white font-bold rounded-xl shadow-lg transition-all active:scale-[0.98] cursor-pointer text-sm">
                        Ayarları Güncelle
                    </button>
                    </form>


                </div>
            </div>
        </div>
    </div>
    </div>

    <!-- MODAL BÖLÜMÜ -->
    <!-- Kullanıcı Düzenleme Modali -->
    <div id="user-edit-modal"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md hidden transition-all duration-300 opacity-0">
        <div class="glass w-full max-w-md p-6 sm:p-8 rounded-2xl relative shadow-2xl scale-95 transition-all duration-300"
            id="user-modal-container">
            <button onclick="closeUserEditModal()"
                class="absolute top-4 right-4 text-slate-400 hover:text-white text-2xl font-bold transition-colors cursor-pointer">&times;</button>

            <form id="edit-user-form" action="" method="POST" class="space-y-5">
                @csrf
                <div>
                    <h3 class="font-bold text-xl text-white">Kullanıcı Düzenle</h3>
                    <p class="text-xs text-slate-400 mt-1">Kullanıcı rollerini ve hesap bilgilerini yönetin</p>
                </div>
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Ad
                            Soyad</label>
                        <input id="edit-user-name" type="text" name="name" required
                            class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">E-posta
                            Adresi</label>
                        <input id="edit-user-email" type="email" name="email" required
                            class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Kullanıcı
                            Rolü</label>
                        <select id="edit-user-role" name="role" required
                            class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm">
                            <option value="user" class="bg-slate-900">User (Normal Kullanıcı)</option>
                            <option value="admin" class="bg-slate-900">Admin (Yönetici)</option>
                        </select>
                    </div>
                </div>
                <div class="pt-2">
                    <button type="submit"
                        class="w-full py-3.5 bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white font-bold rounded-xl shadow-lg transition-all active:scale-[0.98] cursor-pointer text-sm">Değişiklikleri
                        Kaydet</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Ortak/Ekip Düzenleme Modali -->
    <div id="partner-edit-modal"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md hidden transition-all duration-300 opacity-0">
        <div class="glass w-full max-w-md p-6 sm:p-8 rounded-2xl relative shadow-2xl scale-95 transition-all duration-300"
            id="partner-modal-container">
            <button onclick="closePartnerEditModal()"
                class="absolute top-4 right-4 text-slate-400 hover:text-white text-2xl font-bold transition-colors cursor-pointer">&times;</button>
            <form id="edit-partner-form" action="" method="POST" class="space-y-5">
                @csrf
                <div>
                    <h3 class="font-bold text-xl text-white">İş Birliği / Ekip Üyesi Düzenle</h3>
                </div>
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Adı
                            /
                            Kurum
                            Adı</label>
                        <input id="edit-partner-name" type="text" name="name" required
                            class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Görevi
                            /
                            Başlığı</label>
                        <input id="edit-partner-title" type="text" name="title" required
                            class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm">
                    </div>
                    <div>
                        <label
                            class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Grup</label>
                        <select id="edit-partner-type" name="type" required
                            class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm">
                            @foreach ($categories->where('type', 'partners') as $pCat)
                                <option value="{{ $pCat->slug }}" class="bg-slate-900">{{ $pCat->name }}
                                </option>
                            @endforeach
                            @if ($categories->where('type', 'partners')->isEmpty())
                                <option value="ekip" class="bg-slate-900">Ekip Üyesi</option>
                                <option value="ekosistem" class="bg-slate-900">Üretim İş Birliği</option>
                            @endif
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Sıralama
                            (Sıra No)</label>
                        <input id="edit-partner-sort" type="number" name="sort_order" required
                            class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm">
                    </div>
                </div>
                <div class="pt-2">
                    <button type="submit"
                        class="w-full py-3.5 bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white font-bold rounded-xl shadow-lg transition-all active:scale-[0.98] cursor-pointer text-sm">Değişiklikleri
                        Kaydet</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Mesaj Düzenleme Modali -->
    <div id="message-edit-modal"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md hidden transition-all duration-300 opacity-0">
        <div class="glass w-full max-w-md p-6 sm:p-8 rounded-2xl relative shadow-2xl scale-95 transition-all duration-300"
            id="message-modal-container">
            <button onclick="closeMessageEditModal()"
                class="absolute top-4 right-4 text-slate-400 hover:text-white text-2xl font-bold transition-colors cursor-pointer">&times;</button>
            <form id="edit-message-form" action="" method="POST" class="space-y-5">
                @csrf
                <div>
                    <h3 class="font-bold text-xl text-white">Mesaj Düzenle</h3>
                    <p class="text-xs text-slate-400 mt-1">Kullanıcı mesajını burada düzenleyebilir ve
                        kaydedebilirsiniz.
                    </p>
                </div>
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Ad
                            Soyad</label>
                        <input id="edit-message-name" type="text" name="name" required
                            class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm">
                    </div>
                    <div>
                        <label
                            class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">E-posta</label>
                        <input id="edit-message-email" type="email" name="email" required
                            class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm">
                    </div>
                    <div>
                        <label
                            class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Konu</label>
                        <input id="edit-message-subject" type="text" name="subject"
                            class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm">
                    </div>
                    <div>
                        <label
                            class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Mesaj</label>
                        <textarea id="edit-message-content" name="message" rows="5"
                            class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm resize-none"></textarea>
                    </div>
                </div>
                <div class="pt-2">
                    <button type="submit"
                        class="w-full py-3.5 bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white font-bold rounded-xl shadow-lg transition-all active:scale-[0.98] cursor-pointer text-sm">Mesajı
                        Kaydet</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Başvuru Düzenleme Modali -->
    <div id="application-edit-modal"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md hidden transition-all duration-300 opacity-0">
        <div class="glass w-full max-w-2xl p-6 sm:p-8 rounded-2xl relative shadow-2xl scale-95 transition-all duration-300"
            id="application-modal-container">
            <button onclick="closeApplicationEditModal()"
                class="absolute top-4 right-4 text-slate-400 hover:text-white text-2xl font-bold transition-colors cursor-pointer">&times;</button>
            <form id="edit-application-form" action="" method="POST" class="space-y-5">
                @csrf
                <div>
                    <h3 class="font-bold text-xl text-white">Başvuru Düzenle</h3>
                    <p class="text-xs text-slate-400 mt-1">Gönderilen iş başvurusunun ayrıntılarını burada
                        güncelleyebilirsiniz.</p>
                </div>
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Ad
                            Soyad</label>
                        <input id="edit-application-name" type="text" name="name" required
                            class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm">
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label
                                class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">E-posta</label>
                            <input id="edit-application-email" type="email" name="email" required
                                class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm">
                        </div>
                        <div>
                            <label
                                class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Telefon</label>
                            <input id="edit-application-phone" type="text" name="phone" required
                                class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm">
                        </div>
                    </div>
                    <div>
                        <label
                            class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Adres</label>
                        <textarea id="edit-application-address" name="address" rows="3" required
                            class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm resize-none"></textarea>
                    </div>
                    <div>
                        <label
                            class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Mesaj</label>
                        <textarea id="edit-application-message" name="message" rows="4"
                            class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm resize-none"></textarea>
                    </div>
                </div>
                <div class="pt-2">
                    <button type="submit"
                        class="w-full py-3.5 bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white font-bold rounded-xl shadow-lg transition-all active:scale-[0.98] cursor-pointer text-sm">Başvuruyu
                        Kaydet</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Kategori Düzenleme Modali -->
    <div id="category-edit-modal"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md hidden transition-all duration-300 opacity-0">
        <div class="glass w-full max-w-2xl p-6 sm:p-8 rounded-2xl relative shadow-2xl scale-95 transition-all duration-300"
            id="category-modal-container">
            <button onclick="closeCategoryEditModal()"
                class="absolute top-4 right-4 text-slate-400 hover:text-white text-2xl font-bold transition-colors cursor-pointer">&times;</button>
            <form id="edit-category-form" action="" method="POST" class="space-y-5">
                @csrf
                <input type="hidden" id="edit-cat-page-id" name="page_id" value="">
                <div>
                    <h3 class="font-bold text-xl text-white">Kategori Düzenle</h3>
                    <p class="text-xs text-slate-400 mt-1">Kategori adı, türü, üst kategori ve sayfa içeriğini
                        düzenleyin
                    </p>
                </div>
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Kategori
                            Adı</label>
                        <input id="edit-cat-name" type="text" name="name" required
                            class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Kategori
                            Türü</label>
                        <select id="edit-cat-type" name="type" required
                            class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm"
                            onchange="toggleCatPageSection(this.value); toggleParentCategorySelector(this.value, 'edit-cat-parent')">
                            <option value="products">Ürünler</option>
                            <option value="about">Hakkımızda</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Üst
                            Kategori (Opsiyonel)</label>
                        <select id="edit-cat-parent" name="parent_id"
                            class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm">
                            <option value="">Yok (Ana Kategori)</option>
                            @foreach ($categories->whereNull('parent_id') as $pc)
                                <option value="{{ $pc->id }}" data-type="{{ $pc->type }}">
                                    {{ $pc->name }}
                                    ({{ $pc->type === 'products' ? 'Ürün' : 'Hakkımızda' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Sayfa İçeriği (yalnızca about kategorileri için) --}}
                    <div id="cat-page-content-section" class="hidden">
                        <div class="border-t border-white/5 pt-4">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="text-xs font-semibold text-indigo-400 uppercase tracking-wider">📄 Bağlı
                                    Sayfa İçeriği</span>
                                <span id="cat-page-badge" class="text-[10px] text-slate-500 italic"></span>
                            </div>
                            <textarea id="edit-cat-page-content" name="page_content" rows="8"
                                class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm resize-none font-mono"
                                placeholder="Bu alt kategoriye bağlı sayfanın içeriği... (HTML veya düz yazı)"></textarea>
                            <p class="text-[10px] text-slate-500 mt-1">Bu alan boş bırakılırsa sayfa içeriği
                                değiştirilmez.</p>
                        </div>
                    </div>
                </div>
                <div class="pt-2">
                    <button type="submit"
                        class="w-full py-3.5 bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white font-bold rounded-xl shadow-lg transition-all active:scale-[0.98] cursor-pointer text-sm">Güncelle</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Sayfa Düzenleme Modali -->
    <div id="page-edit-modal"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md hidden transition-all duration-300 opacity-0">
        <div class="glass w-full max-w-2xl p-6 sm:p-8 rounded-2xl relative shadow-2xl scale-95 transition-all duration-300"
            id="page-modal-container">
            <button onclick="closePageEditModal()"
                class="absolute top-4 right-4 text-slate-400 hover:text-white text-2xl font-bold transition-colors cursor-pointer">&times;</button>
            <form id="edit-page-form" action="" method="POST" class="space-y-5">
                @csrf
                <div>
                    <h3 class="font-bold text-xl text-white">Sayfa Düzenle</h3>
                    <p class="text-xs text-slate-400 mt-1">Sayfa başlığını, içeriğini veya ilişkili alt
                        kategoriyi düzenleyin</p>
                </div>
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Sayfa
                            Başlığı</label>
                        <input id="edit-page-title" type="text" name="title" required
                            class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">İlişkili
                            Hakkımızda Alt Kategorisi (İsteğe Bağlı)</label>
                        <select id="edit-page-category" name="category_id"
                            class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm">
                            <option value="">Kategori Yok (Genel Hakkımızda Sayfası)</option>
                            @foreach ($categories->where('type', 'about')->whereNotNull('parent_id') as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Sayfa
                            İçeriği</label>
                        <textarea id="edit-page-content" name="content" rows="8"
                            class="w-full px-4 py-2.5 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm resize-none"></textarea>
                    </div>
                </div>
                <div class="pt-2">
                    <button type="submit"
                        class="w-full py-3.5 bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white font-bold rounded-xl shadow-lg transition-all active:scale-[0.98] cursor-pointer text-sm">Güncelle</button>
                </div>
            </form>
        </div>
    </div>

    <!-- BETİKLER -->
    <script>
        // Sekme Geçişi Kontrolörü
        function switchTab(tabId) {
            // Tüm sekme içeriklerini gizle
            document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));

            // Hedef sekme içeriğini göster
            document.getElementById(tabId).classList.remove('hidden');

            // Düğme kimliklerini tanımla
            const tabButtons = [
                'btn-users-tab', 'btn-products-tab', 'btn-partners-tab',
                'btn-orders-tab', 'btn-categories-pages-tab', 'btn-messages-tab', 'btn-settings-tab'
            ];

            const defaultClass =
                "w-full text-left px-4 py-3 font-semibold text-sm rounded-xl transition-all border border-transparent text-slate-400 hover:text-white hover:bg-white/5 cursor-pointer whitespace-nowrap";
            const activeClass =
                "w-full text-left px-4 py-3 font-semibold text-sm rounded-xl transition-all border border-indigo-500/30 bg-white/5 text-white cursor-pointer whitespace-nowrap";
            // Tüm stilleri sıfırla ve aktif stili ayarla
            tabButtons.forEach(btnId => {
                const btn = document.getElementById(btnId);
                if (btn) {
                    btn.className = (btnId === 'btn-' + tabId) ? activeClass : defaultClass;
                }
            });
        }

        // Canlı tablo filtreleme
        function filterTable(tableBodyId, query) {
            const tableBody = document.getElementById(tableBodyId);
            const rows = tableBody.getElementsByTagName('tr');
            const term = query.toLowerCase();

            for (let i = 0; i < rows.length; i++) {
                const row = rows[i];
                if (row.cells.length <= 1 && row.textContent.includes('bulunmuyor')) continue; // Skip empty rows

                let matches = false;
                for (let j = 0; j < row.cells.length; j++) {
                    if (row.cells[j].textContent.toLowerCase().includes(term)) {
                        matches = true;
                        break;
                    }
                }
                row.style.display = matches ? '' : 'none';
            }
        }

        // Select all users checkboxes
        function toggleSelectAllUsers(masterCheckbox) {
            const checkboxes = document.querySelectorAll('.user-checkbox');
            checkboxes.forEach(cb => cb.checked = masterCheckbox.checked);
        }

        // Generic checkbox toggle for bulk delete
        function toggleCheckboxGroup(masterCheckbox, checkboxSelector) {
            const checkboxes = document.querySelectorAll(checkboxSelector);
            checkboxes.forEach(cb => cb.checked = masterCheckbox.checked);
        }

        // Toggle all checkboxes in a container
        function selectAllInForm(containerId, checkboxSelector) {
            const checkboxes = document.querySelectorAll(checkboxSelector);
            const allChecked = Array.from(checkboxes).every(cb => cb.checked);
            checkboxes.forEach(cb => cb.checked = !allChecked);
        }

        // User edit modal triggers
        function openUserEditModal(user) {
            const modal = document.getElementById('user-edit-modal');
            const container = document.getElementById('user-modal-container');

            document.getElementById('edit-user-form').action = '/admin/users/' + user.id + '/update';
            document.getElementById('edit-user-name').value = user.name;
            document.getElementById('edit-user-email').value = user.email;
            document.getElementById('edit-user-role').value = user.role;

            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                container.classList.remove('scale-95');
            }, 50);
        }

        function closeUserEditModal() {
            const modal = document.getElementById('user-edit-modal');
            const container = document.getElementById('user-modal-container');

            modal.classList.add('opacity-0');
            container.classList.add('scale-95');
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }

        // Confirm single user delete
        function confirmDeleteUser(userId) {
            if (confirm('Bu kullanıcıyı silmek istediğinize emin misiniz?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '/admin/users/' + userId + '/delete';
                form.innerHTML = `<input type="hidden" name="_token" value="{{ csrf_token() }}">`;
                document.body.appendChild(form);
                form.submit();
            }
        }

        // Partner edit modal triggers
        function openPartnerEditModal(partner) {
            const modal = document.getElementById('partner-edit-modal');
            const container = document.getElementById('partner-modal-container');

            document.getElementById('edit-partner-form').action = '/admin/partners/' + partner.id + '/update';
            document.getElementById('edit-partner-name').value = partner.name;
            document.getElementById('edit-partner-title').value = partner.title;
            document.getElementById('edit-partner-type').value = partner.type;
            document.getElementById('edit-partner-sort').value = partner.sort_order;

            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                container.classList.remove('scale-95');
            }, 50);
        }

        function closePartnerEditModal() {
            const modal = document.getElementById('partner-edit-modal');
            const container = document.getElementById('partner-modal-container');

            modal.classList.add('opacity-0');
            container.classList.add('scale-95');
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }

        // Message edit modal triggers
        function showMessageDetail(message) {
            const detailCard = document.getElementById('message-detail-card');
            if (!detailCard) return;
            detailCard.innerHTML = `
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <div class="text-xs uppercase text-indigo-400 font-semibold tracking-wider">Gelen Mesaj</div>
                        <h4 class="text-xl font-bold text-white mt-2">${message.subject || 'Konu yok'}</h4>
                    </div>
                    <span class="text-xs text-slate-500">${message.created_at || ''}</span>
                </div>
                <div class="mt-6 space-y-4 text-sm text-slate-300">
                    <div><span class="text-slate-500">Gönderen:</span> <span class="text-white font-semibold">${message.name || ''}</span></div>
                    <div><span class="text-slate-500">E-posta:</span> <span class="text-indigo-300">${message.email || ''}</span></div>
                    <div class="whitespace-pre-line rounded-xl border border-white/10 bg-white/5 p-4 text-slate-400">${(message.message || '').replace(/\n/g, '<br>')}</div>
                </div>
            `;
        }

        function openMessageEditModal(message) {
            const modal = document.getElementById('message-edit-modal');
            const container = document.getElementById('message-modal-container');

            document.getElementById('edit-message-form').action = '/admin/messages/' + message.id + '/update';
            document.getElementById('edit-message-name').value = message.name || '';
            document.getElementById('edit-message-email').value = message.email || '';
            document.getElementById('edit-message-subject').value = message.subject || '';
            document.getElementById('edit-message-content').value = message.message || '';

            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                container.classList.remove('scale-95');
            }, 50);
        }

        function closeMessageEditModal() {
            const modal = document.getElementById('message-edit-modal');
            const container = document.getElementById('message-modal-container');

            modal.classList.add('opacity-0');
            container.classList.add('scale-95');
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }

        // Application edit modal triggers
        function openApplicationEditModal(application) {
            const modal = document.getElementById('application-edit-modal');
            const container = document.getElementById('application-modal-container');

            document.getElementById('edit-application-form').action = '/admin/applications/' + application.id + '/update';
            document.getElementById('edit-application-name').value = application.name || '';
            document.getElementById('edit-application-email').value = application.email || '';
            document.getElementById('edit-application-phone').value = application.phone || '';
            document.getElementById('edit-application-address').value = application.address || '';
            document.getElementById('edit-application-message').value = application.message || '';

            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                container.classList.remove('scale-95');
            }, 50);
        }

        function closeApplicationEditModal() {
            const modal = document.getElementById('application-edit-modal');
            const container = document.getElementById('application-modal-container');

            modal.classList.add('opacity-0');
            container.classList.add('scale-95');
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }

        // Category edit modal triggers
        function openCategoryEditModal(category) {
            const modal = document.getElementById('category-edit-modal');
            const container = document.getElementById('category-modal-container');

            // Set form action
            document.getElementById('edit-category-form').action = '/admin/categories/' + category.id + '/update';
            document.getElementById('edit-cat-name').value = category.name || '';
            document.getElementById('edit-cat-type').value = category.type || 'products';
            document.getElementById('edit-cat-parent').value = category.parent_id || '';

            // Sayfa içeriği alanını doldur (yalnızca about kategoriler için)
            toggleCatPageSection(category.type || 'products');

            if (category.type === 'about') {
                const firstPage = category.first_page || null;
                if (firstPage) {
                    document.getElementById('edit-cat-page-id').value = firstPage.id || '';
                    document.getElementById('edit-cat-page-content').value = firstPage.content || '';
                    const badge = document.getElementById('cat-page-badge');
                    if (badge) badge.textContent = '(' + (firstPage.title || 'İsimsiz sayfa') + ')';
                } else {
                    document.getElementById('edit-cat-page-id').value = '';
                    document.getElementById('edit-cat-page-content').value = '';
                    const badge = document.getElementById('cat-page-badge');
                    if (badge) badge.textContent = '(Bu kategoriye bağlı sayfa yok)';
                }
            }

            // Ensure parent selector shows only same-type parents
            toggleParentCategorySelector(document.getElementById('edit-cat-type').value, 'edit-cat-parent');

            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                container.classList.remove('scale-95');
            }, 50);
        }

        // Sayfa içerik bölümünü türe göre göster/gizle
        function toggleCatPageSection(type) {
            const section = document.getElementById('cat-page-content-section');
            if (!section) return;
            if (type === 'about') {
                section.classList.remove('hidden');
            } else {
                section.classList.add('hidden');
            }
        }

        function closeCategoryEditModal() {
            const modal = document.getElementById('category-edit-modal');
            const container = document.getElementById('category-modal-container');

            modal.classList.add('opacity-0');
            container.classList.add('scale-95');
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }

        // Page edit modal triggers
        function openPageEditModal(page) {
            const modal = document.getElementById('page-edit-modal');
            const container = document.getElementById('page-modal-container');

            document.getElementById('edit-page-form').action = '/admin/pages/' + page.id + '/update';
            document.getElementById('edit-page-title').value = page.title || '';
            document.getElementById('edit-page-content').value = page.content || '';
            document.getElementById('edit-page-category').value = page.category_id || '';

            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                container.classList.remove('scale-95');
            }, 50);
        }

        function closePageEditModal() {
            const modal = document.getElementById('page-edit-modal');
            const container = document.getElementById('page-modal-container');

            modal.classList.add('opacity-0');
            container.classList.add('scale-95');
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }

        // Confirm delete partner
        function confirmDeletePartner(partnerId) {
            if (confirm('Bu ortağı/ekip üyesini silmek istediğinize emin misiniz?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '/admin/partners/' + partnerId;
                form.innerHTML = `
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <input type="hidden" name="_method" value="DELETE">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }

        function toggleCategoryGroup(groupId, iconId) {
            const panel = document.getElementById(groupId);
            const icon = document.getElementById(iconId);
            if (!panel || !icon) return;

            const isHidden = panel.classList.contains('hidden');
            panel.classList.toggle('hidden', !isHidden);
            icon.style.transform = isHidden ? 'rotate(90deg)' : 'rotate(0deg)';
        }

        // Üst kategori seçim alanını tür bazında kısıtlar
        function toggleParentCategorySelector(type, parentSelectId = 'cat-parent-select') {
            const parentSelect = document.getElementById(parentSelectId);
            if (!parentSelect) return;
            const options = parentSelect.querySelectorAll('option');

            options.forEach(option => {
                const optType = option.getAttribute('data-type');
                if (!optType) {
                    option.style.display = '';
                    return;
                }

                if (optType === type) {
                    option.style.display = '';
                } else {
                    option.style.display = 'none';
                    if (option.selected) parentSelect.value = "";
                }
            });
        }

        // Dinamik Ürün Özellikleri İçin JS
        document.addEventListener('DOMContentLoaded', function() {
            const categorySelect = document.getElementById('category-select');
            const featuresContainer = document.getElementById('dynamic-features-container');

            const categoryFeatures = {
                'Teknoloji': ['İşlemci', 'RAM', 'Hafıza', 'Ekran Boyutu', 'Çözünürlük', 'İşletim Sistemi',
                    'Renk'
                ],
                'Elektronik': ['İşlemci', 'RAM', 'Hafıza', 'Ekran Boyutu', 'Çözünürlük', 'Renk'],
                'Bilgisayar': ['İşlemci', 'RAM', 'Hafıza', 'Ekran Kartı', 'İşletim Sistemi'],
                'Donanım': ['Soket Tipi', 'Kapasite', 'Hız', 'Güç Tüketimi'],
                'Giyim': ['Beden', 'Kumaş Tipi', 'Renk', 'Cinsiyet', 'Kalıp'],
                'Aksesuar': ['Malzeme', 'Renk', 'Boyut'],
                'Kozmetik': ['Cilt Tipi', 'Hacim', 'Renk', 'Etki Alanı'],
                'Ev & Yaşam': ['Malzeme', 'Ebat', 'Renk', 'Kapasite']
            };

            if (categorySelect) {
                categorySelect.addEventListener('change', function() {
                    const cat = this.value;
                    let matchedKey = Object.keys(categoryFeatures).find(key => cat.toLowerCase().includes(
                        key.toLowerCase()));
                    featuresContainer.innerHTML = '';

                    if (matchedKey) {
                        featuresContainer.classList.remove('hidden');
                        let title = document.createElement('h4');
                        title.className = 'text-xs font-bold text-indigo-400 mb-2';
                        title.innerText = cat + ' Özellikleri';
                        featuresContainer.appendChild(title);

                        categoryFeatures[matchedKey].forEach(feature => {
                            let div = document.createElement('div');
                            div.innerHTML = `
                                <label class="block text-xs font-semibold text-slate-400 mb-1">${feature}</label>
                                <input type="text" name="features[${feature}]" class="w-full px-4 py-2 bg-slate-900/50 border border-white/10 rounded-xl text-white focus:outline-none focus:border-indigo-500 text-sm" placeholder="${feature} girin">
                            `;
                            featuresContainer.appendChild(div);
                        });
                    } else if (cat !== '') {
                        featuresContainer.classList.remove('hidden');
                        featuresContainer.innerHTML = `
                            <h4 class="text-xs font-bold text-indigo-400 mb-2">Genel Özellikler</h4>
                            <div class="space-y-2">
                                <label class="block text-xs font-semibold text-slate-400 mb-1">Özel Alan 1 (Ad - Değer)</label>
                                <div class="flex gap-2">
                                    <input type="text" name="features_custom_keys[]" class="w-1/3 px-4 py-2 bg-slate-900/50 border border-white/10 rounded-xl text-white text-sm" placeholder="Örn: Ağırlık">
                                    <input type="text" name="features_custom_values[]" class="w-2/3 px-4 py-2 bg-slate-900/50 border border-white/10 rounded-xl text-white text-sm" placeholder="Örn: 2kg">
                                </div>
                            </div>
                        `;
                    } else {
                        featuresContainer.classList.add('hidden');
                    }
                });

                // Also populate subcategory select on initial change
                // Build mapping for category -> subcategories
                const categorySubMap = {};
                @foreach ($categories->where('type', 'products')->whereNull('parent_id') as $cat)
                    categorySubMap["{{ addslashes($cat->name) }}"] = [
                        @foreach ($cat->children as $c)
                            "{{ addslashes($c->name) }}",
                        @endforeach
                    ];
                @endforeach

                const subSelect = document.getElementById('subcategory-select');

                function populateSubcategories(catName) {
                    if (!subSelect) return;
                    subSelect.innerHTML = '';
                    const noneOpt = document.createElement('option');
                    noneOpt.value = '';
                    noneOpt.text = 'Alt Kategori Yok (Manuel Girilebilir)';
                    subSelect.appendChild(noneOpt);

                    if (categorySubMap[catName] && categorySubMap[catName].length > 0) {
                        categorySubMap[catName].forEach(sub => {
                            const opt = document.createElement('option');
                            opt.value = sub;
                            opt.text = sub;
                            subSelect.appendChild(opt);
                        });
                    }
                }

                categorySelect.addEventListener('change', function() {
                    populateSubcategories(this.value);
                });
            }

            // Init category filters
            toggleParentCategorySelector(document.getElementById('cat-type-select').value);
        });

        // Real-Time User Polling loop
        document.addEventListener('DOMContentLoaded', () => {
            const tableBody = document.getElementById('users-table-body');
            const totalCountEl = document.getElementById('total-users-count');
            const activeCountEl = document.getElementById('active-users-count');

            const updateStatus = () => {
                fetch('{{ route('admin.users-status') }}')
                    .then(response => response.json())
                    .then(data => {
                        if (!data || !data.users) return;

                        const users = data.users;
                        let activeCount = 0;

                        totalCountEl.textContent = users.length;

                        users.forEach(user => {
                            if (user.is_on_homepage) {
                                activeCount++;
                            }

                            const row = document.getElementById(`user-row-${user.id}`);
                            if (row) {
                                const cells = row.querySelectorAll('td');
                                if (cells && cells.length >= 6) {
                                    const statusBadgeHtml = user.is_on_homepage ?
                                        `<span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-green-500/10 text-green-400 border border-green-500/20">
                                            <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                                            Online
                                       </span>` :
                                        `<span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-slate-800 text-slate-400 border border-slate-700">
                                            Pasif
                                       </span>`;
                                    cells[5].innerHTML = statusBadgeHtml;
                                }
                            }
                        });

                        activeCountEl.textContent = activeCount;
                    })
                    .catch(error => {
                        console.error('Error fetching real-time status:', error);
                    });
            };

            // Poll status every 3 seconds
            setInterval(updateStatus, 3000);
        });
    </script>
    </div>
    </div>

@endsection
