@extends('layouts.store')

@section('title', $gameDetail->game_name . ' | GameStore')

@section('content')
    <div class="grid gap-8 lg:grid-cols-[1.1fr_0.9fr]">
        <div class="card overflow-hidden">
            <img src="{{ asset($gameDetail->game_image) }}" alt="{{ $gameDetail->game_name }}" class="h-80 w-full object-cover" onerror="this.onerror=null;this.src='{{ asset('images/game-placeholder.svg') }}';">
        </div>
        <div class="card p-8">
            <p class="text-xs uppercase tracking-[0.3em] text-brand-400">Admin View</p>
            <h1 class="mt-4 text-3xl font-semibold text-white">{{ $gameDetail->game_name }}</h1>
            <p class="mt-4 text-sm text-slate-300">{{ $gameDetail->game_detail }}</p>
            <div class="mt-6 flex flex-wrap items-center gap-3 text-sm text-slate-400">
                <span class="rounded-full border border-slate-700 px-3 py-1">PEGI {{ $gameDetail->game_pegi_rating }}</span>
                <span class="rounded-full border border-slate-700 px-3 py-1">{{ $gameDetail->genre->genre_name ?? 'Uncategorized' }}</span>
            </div>
            <div class="mt-8 text-2xl font-semibold text-brand-400">IDR {{ number_format($gameDetail->game_price) }}</div>

            <div class="mt-6">
                <a class="btn btn-secondary" href="{{ route('manage_game_update_view', ['id' => $gameDetail->id]) }}">Edit game</a>
            </div>
        </div>
    </div>
@endsection
