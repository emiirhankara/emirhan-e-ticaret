@extends('layouts.app')
@section('title', 'HoltIQ - HAKKIMIZDA')
@section('content')

    <div class="container mx-auto px-4 py-8">
        <h1
            class="text-4xl font-extrabold text-white mb-6 tracking-tight text-center bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text text-transparent">
            HAKKIMIZDA</h1>

        <div class="mt-12 text-center max-w-4xl mx-auto space-y-12">
            <h2
                class="text-xl md:text-2xl font-semibold text-white tracking-wide border-b-2 border-indigo-500 inline-block pb-2 mb-4">
                Hikayemiz ve Kuruluşumuz
            </h2>
            <p class="text-slate-300 text-base leading-relaxed mb-8">
                {{ __('messages.about_paragraph_1') }}
            </p>

            <h2
                class="text-xl md:text-2xl font-semibold text-white tracking-wide border-b-2 border-indigo-500 inline-block pb-2 mb-4">
                Tekstilden Teknolojiye Uzanan Çok Yönlü Faaliyet Alanı
            </h2>
            <p class="text-slate-300 text-base leading-relaxed mb-12">
                {{ __('messages.about_paragraph_2') }}
            </p>

            <h2
                class="text-xl md:text-2xl font-semibold text-white tracking-wide border-b-2 border-indigo-500 inline-block pb-2 mb-4">
                Geleceği Birlikte İnşa Edelim
            </h2>
            <p class="text-slate-300 text-base leading-relaxed mb-8">
                Holtiq, sınırları aşan fikirleri ve sürdürülebilir vizyonu paylaşan yetenekli insanlarla büyür. Çok
                disiplinli yapımızın bir parçası olmak, yenilikçi projelerde rol almak ve geleceği şekillendirmek için <a
                    href="{{ route('application.show') }}"
                    class="text-indigo-400 hover:text-indigo-300 hover:underline font-semibold">{{ __('messages.about_cta') }}</a>
                bağlantısı üzerinden ekibimize katılmak üzere başvuruda bulunabilirsiniz.
            </p>
        </div>



        @if (isset($aboutMembers) && $aboutMembers->isNotEmpty())
            <div class="mt-10">
                <h2
                    class="text-2xl md:text-3xl font-extrabold text-white bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-450 bg-clip-text text-transparent tracking-tight">
                    {{ __('messages.about_team_title') }}
                </h2>
                <p class="text-slate-400 text-sm mt-2">{{ __('messages.about_team_desc') }}</p>

                <div class="mt-6 space-y-4">
                    @php
                        $teamGroups = [
                            [
                                'key' => 'board',
                                'title' => __('messages.about_board_title'),
                                'members' => $aboutMembers
                                    ->where('type', 'board')
                                    ->sortBy([['level', 'asc'], ['sort_order', 'asc']]),
                            ],
                            [
                                'key' => 'team',
                                'title' => __('messages.about_team_group_title'),
                                'members' => $aboutMembers
                                    ->where('type', 'team')
                                    ->sortBy([['level', 'asc'], ['sort_order', 'asc']]),
                            ],
                        ];
                    @endphp
                    @foreach ($teamGroups as $group)
                        <div class="glass rounded-2xl border border-white/10 overflow-hidden">
                            <button type="button" onclick="toggleAboutGroup('{{ $group['key'] }}')"
                                class="w-full flex items-center justify-between px-5 py-4 text-left">
                                <span class="font-semibold text-white">{{ $group['title'] }}</span>
                                <span id="about-group-icon-{{ $group['key'] }}"
                                    class="text-indigo-400 transition-transform">▼</span>
                            </button>
                            <div id="about-group-{{ $group['key'] }}" class="px-5 pb-5 space-y-3">
                                @forelse($group['members'] as $member)
                                    <div class="rounded-xl border border-white/10 bg-slate-950/40 p-4">
                                        <div class="flex items-center justify-between gap-3">
                                            <div>
                                                <div class="font-semibold text-white">{{ $member->name }}</div>
                                                <div class="text-sm text-slate-400">{{ $member->position ?? '-' }}</div>
                                            </div>
                                            <div class="text-right text-sm text-slate-500">
                                                <div class="text-indigo-300">{{ $member->level }}</div>
                                                <div>{{ $member->department ?? '-' }}</div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-sm text-slate-500">{{ __('messages.about_no_members') }}</div>
                                @endforelse
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if ($selectedCategory && $selectedCategory->slug === 'is-birlikleri')
            <div class="mt-10">
                <h2
                    class="text-2xl md:text-3xl font-extrabold text-white bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-450 bg-clip-text text-transparent tracking-tight">
                    {{ __('messages.partnerships_title') }}
                </h2>
                <p class="text-slate-400 text-sm mt-2">{{ __('messages.partnerships_desc') }}</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-6">
                @forelse($partners as $p)
                    <div
                        class="glass p-5 rounded-2xl border border-white/10 bg-slate-900/50 hover:border-indigo-500/50 hover:bg-slate-800/50 transition-all duration-300 flex flex-col gap-4 shadow-lg group">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-12 h-12 rounded-xl bg-indigo-500/10 border border-indigo-500/20 flex items-center justify-center font-bold text-indigo-300 text-sm">
                                {{ strtoupper(substr($p->name, 0, 2)) }}
                            </div>
                            <div class="overflow-hidden">
                                <h3 class="font-bold text-white text-sm truncate">{{ $p->name }}</h3>
                                <p class="text-slate-400 text-[10px] uppercase tracking-wider">
                                    {{ $p->type === 'ekip' ? __('messages.team_label') : __('messages.partnership_label') }}
                                </p>
                            </div>
                        </div>
                        <div class="border-t border-white/5 pt-4 mt-auto">
                            <span
                                class="text-[10px] text-slate-500 uppercase font-bold block mb-1">{{ __('messages.role_label') }}</span>
                            <p class="text-white text-xs font-semibold">{{ $p->title }}</p>
                        </div>
                        <div class="mt-2">
                            <span
                                class="inline-block px-2.5 py-0.5 rounded-md text-[10px] font-bold bg-indigo-500/10 text-indigo-400 border border-indigo-500/20">
                                {{ $partnerCategories->where('slug', $p->type)->first()->name ?? __('messages.partnership_label') }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full glass p-12 rounded-2xl border border-white/5 text-center text-slate-500">
                        {{ __('messages.partners_empty') }}
                    </div>
                @endforelse
            </div>
        @elseif ($selectedCategory || $selectedSubcategory)
            <div class="mt-10 glass rounded-3xl border border-white/10 p-6 md:p-8">
                <h2 class="text-2xl md:text-3xl font-extrabold text-white tracking-tight">
                    {{ $selectedSubcategory ? $selectedSubcategory->name : $selectedCategory->name }}
                </h2>
                <p class="text-slate-400 text-sm mt-2">{{ __('messages.about_selected_section') }}</p>
                @if ($selectedPages->isNotEmpty())
                    <div class="mt-6 space-y-4">
                        @foreach ($selectedPages as $page)
                            <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-5">
                                <h3 class="text-lg font-semibold text-white">{{ $page->title }}</h3>
                                <p class="mt-2 text-sm text-slate-400 whitespace-pre-line">
                                    {{ Illuminate\Support\Str::limit(strip_tags($page->content), 220) }}
                                </p>
                                <a href="{{ route('pages.show', $page->slug) }}"
                                    class="mt-3 inline-flex text-sm text-indigo-400 hover:text-indigo-300">{{ __('messages.view_details') }}
                                    →</a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="mt-6 rounded-2xl border border-dashed border-white/10 p-6 text-sm text-slate-500">
                        {{ __('messages.about_no_content') }}
                    </div>
                @endif
            </div>
        @else
            <h2
                class="text-2xl md:text-3xl font-extrabold text-white bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-450 bg-clip-text text-transparent tracking-tight">
                {{ __('messages.partnerships_title') }}
            </h2>
            <p class="text-slate-400 text-sm mt-2">{{ __('messages.partners_desc') }}</p>
        @endif
    </div>

    <!-- 4 Sütunlu Grid Yapısı -->
    @if (!($selectedCategory || $selectedSubcategory))
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @forelse($partners as $p)
                <!-- Kart Tasarımı -->
                <div
                    class="glass p-5 rounded-2xl border border-white/10 bg-slate-900/50 hover:border-indigo-500/50 hover:bg-slate-800/50 transition-all duration-300 flex flex-col gap-4 shadow-lg group">

                    <div class="flex items-center gap-3">
                        <!-- Logo Baş harfleri -->
                        <div
                            class="w-12 h-12 rounded-xl bg-indigo-500/10 border border-indigo-500/20 flex items-center justify-center font-bold text-indigo-300 text-sm">
                            {{ strtoupper(substr($p->name, 0, 2)) }}
                        </div>
                        <!-- Şirket İsmi -->
                        <div class="overflow-hidden">
                            <h3 class="font-bold text-white text-sm truncate">{{ $p->name }}</h3>
                            <p class="text-slate-400 text-[10px] uppercase tracking-wider">
                                {{ $p->type === 'ekip' ? 'Temsilci' : 'Stratejik Ortak' }}
                            </p>
                        </div>
                    </div>

                    <!-- Görev Bilgisi -->
                    <div class="border-t border-white/5 pt-4 mt-auto">
                        <span class="text-[10px] text-slate-500 uppercase font-bold block mb-1">Kurucu / Görev</span>
                        <p class="text-white text-xs font-semibold">{{ $p->title }}</p>
                    </div>

                    <!-- Etiket -->
                    <div class="mt-2">
                        <span
                            class="inline-block px-2.5 py-0.5 rounded-md text-[10px] font-bold bg-indigo-500/10 text-indigo-400 border border-indigo-500/20">
                            {{ $partnerCategories->where('slug', $p->type)->first()->name ?? 'İş Birliği' }}
                        </span>
                    </div>
                </div>
            @empty
                <div class="col-span-full glass p-12 rounded-2xl border border-white/5 text-center text-slate-500">
                    Kayıtlı üretim ve iş birliği bulunmuyor.
                </div>
            @endforelse
        </div>
    @endif
    </section>
    </div>

    <script>
        function toggleAboutGroup(key) {
            const panel = document.getElementById('about-group-' + key);
            const icon = document.getElementById('about-group-icon-' + key);
            if (!panel || !icon) return;
            const isHidden = panel.classList.contains('hidden');
            panel.classList.toggle('hidden', !isHidden);
            icon.style.transform = isHidden ? 'rotate(180deg)' : 'rotate(0deg)';
        }
    </script>

@endsection