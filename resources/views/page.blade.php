@extends('layouts.app')

@section('title', $page->title . ' - HoltIQ')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-16">
    <div class="glass rounded-3xl p-8 md:p-12 shadow-2xl relative overflow-hidden">
        <div class="absolute -top-24 -right-24 w-48 h-48 bg-indigo-500/10 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-24 -left-24 w-48 h-48 bg-purple-500/10 rounded-full blur-3xl"></div>

        <div class="relative z-10 space-y-6">
            <h1 class="text-3xl md:text-5xl font-extrabold text-white tracking-tight bg-gradient-to-r from-blue-400 to-purple-400 bg-clip-text text-transparent">
                {{ $page->title }}
            </h1>
            
            <div class="prose prose-invert max-w-none text-slate-300 leading-relaxed text-base whitespace-pre-line">
                {!! $page->content !!}
            </div>
        </div>
    </div>
</div>
@endsection
