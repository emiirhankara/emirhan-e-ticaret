@extends('layouts.app')
@section('title', 'HoltIQ - Üretim ve İş Birlikleri')
@section('content')

    <div class="container mx-auto px-4 py-8">
        <h1 class="text-4xl font-extrabold text-white mb-6 tracking-tight text-center bg-gradient-to-r from-blue-400 to-indigo-400 bg-clip-text text-transparent">ÜRETİM VE İŞ BİRLİKLERİ</h1>

        <div class="mt-16 text-center max-w-4xl mx-auto">
            <h2 class="text-xl md:text-2xl font-semibold text-white tracking-wide border-b-2 border-indigo-500 inline-block pb-2 mb-4">
                Küresel İş Ortağı Ağı ve Altyapı
            </h2>
            <p class="text-slate-400 text-lg mb-8 leading-relaxed">Holtiq, sürdürülebilir ve verimli üretim süreçleri için alanında lider üreticiler ve teknoloji sağlayıcıları ile ortaklıklar yürütmektedir. Çok disiplinli yapımızın getirdiği esneklik sayesinde tekstilden endüstriyel mühendislik bileşenlerine kadar geniş bir yelpazede yüksek kaliteli çıktılar üretmekteyiz.</p>
        </div>

        @if(isset($ekosistem) && $ekosistem->isNotEmpty())
            <div class="mt-12 max-w-4xl mx-auto">
                <div class="glass p-8 rounded-2xl relative overflow-hidden border border-white/10">
                    <div class="absolute -right-4 -bottom-4 w-32 h-32 bg-indigo-500/5 rounded-full blur-2xl"></div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                        @foreach($ekosistem as $partner)
                            <div class="px-5 py-4 bg-white/5 border border-white/5 rounded-xl text-center hover:border-indigo-500/30 transition-all">
                                <span class="font-bold text-slate-200 text-sm block">{{ $partner->name }}</span>
                                <span class="text-indigo-400 text-xs mt-1 block font-medium">{{ $partner->title }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
