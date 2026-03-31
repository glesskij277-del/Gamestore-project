@extends('layouts.store')

@section('title', 'Welcome | GameStore')

@section('content')
    <div class="card p-10 md:p-14">
        <div class="grid gap-10 md:grid-cols-[1.1fr_0.9fr] md:items-center">
            <div>
                <p class="text-sm uppercase tracking-[0.3em] text-brand-400">GameStore</p>
                <h1 class="mt-4 text-4xl font-semibold text-white md:text-5xl">Discover your next obsession.</h1>
                <p class="mt-4 text-base text-slate-300">Browse curated game drops, track your purchases, and manage your library with a sleek, modern experience.</p>
                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="{{ route('home_guest') }}" class="btn btn-primary">Browse catalog</a>
                    <a href="{{ route('register_page') }}" class="btn btn-secondary">Create account</a>
                </div>
            </div>
            <div class="rounded-3xl border border-slate-800 bg-gradient-to-br from-slate-900 via-slate-900/40 to-slate-950 p-8">
                <div class="space-y-6">
                    <div class="rounded-2xl border border-slate-800 bg-slate-950/60 p-5">
                        <p class="text-sm text-slate-400">Trending</p>
                        <p class="mt-2 text-lg font-semibold text-white">Hogwarts Legacy</p>
                        <p class="text-sm text-brand-400">IDR 500,000</p>
                    </div>
                    <div class="rounded-2xl border border-slate-800 bg-slate-950/60 p-5">
                        <p class="text-sm text-slate-400">New Drop</p>
                        <p class="mt-2 text-lg font-semibold text-white">Elden Ring</p>
                        <p class="text-sm text-brand-400">IDR 249,900</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
