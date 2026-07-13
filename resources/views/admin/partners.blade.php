@extends('admin.layouts.app') {{-- Kendi admin layout adın neyse onu yaz --}}

@section('content')
    <div class="container mx-auto p-6" style="color: #333;">
        <h1 class="text-2xl font-bold mb-6 text-white">Üretim ve İş Birlikleri Yönetimi</h1>

        @if (session('success'))
            <div style="background-color: #22c55e; color: white; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white p-6 rounded-lg shadow mb-8">
            <h2 class="text-lg font-semibold mb-4">Yeni Kişi/Kurum Ekle</h2>
            <form action="{{ route('admin.partners.store') }}" method="POST"
                class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700">İsim / Kurum Adı</label>
                    <input type="text" name="name" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                        placeholder="Örn: Eray Can Uçar veya TEKSTİL AR-GE">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Alt Başlık / Görev</label>
                    <input type="text" name="title" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                        placeholder="Örn: KURUCU / VİZYON">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Görünüm Alanı (Kategori)</label>
                    <select name="type"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        <option value="ekip">Üst Alan (Mor Yuvarlaklı Kart Yapısı)</option>
                        <option value="ekosistem">Alt Alan (Sadece Yazı/Logo Olan Kısım)</option>
                    </select>
                </div>
                <div>
                    <button type="submit"
                        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded-md transition">
                        Sisteme Ekle
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Adı / Kurum</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Görevi / Başlığı</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Göründüğü Yer</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">İşlem</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($partners as $partner)
                        <tr>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $partner->name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $partner->title }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">
                                {{ $partner->type == 'ekip' ? 'Üst Kartlar' : 'Alt Ekosistem Şeridi' }}
                            </td>
                            <td class="px-6 py-4 text-right text-sm font-medium">
                                <form action="{{ route('admin.partners.destroy', $partner->id) }}" method="POST"
                                    onsubmit="return confirm('Silmek istediğinize emin misiniz?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="text-red-600 hover:text-red-900 font-semibold">Sil</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-sm text-gray-500 text-center">Henüz hiçbir üretim
                                ortağı veya ekip üyesi eklenmedi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
