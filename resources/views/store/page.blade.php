@extends('layouts.store')

@section('title', $page->title . ' | GameStore')

@section('content')
    <div class="card p-8">
        <p class="text-xs uppercase tracking-[0.3em] text-brand-400">Info</p>
        <h1 class="mt-4 text-3xl font-semibold text-white">{{ $page->title }}</h1>
        <div class="mt-6 space-y-4 text-sm leading-relaxed text-slate-200">
            {!! nl2br(e($page->content)) !!}
        </div>
    </div>
@endsection
