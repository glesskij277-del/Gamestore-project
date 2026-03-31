@extends('layouts.store')

@section('title', $gameDetail->game_name . ' | GameStore')

@section('content')
    <div class="grid gap-8 lg:grid-cols-[1.1fr_0.9fr]">
        <div class="card overflow-hidden">
            <img src="{{ asset($gameDetail->game_image) }}" alt="{{ $gameDetail->game_name }}" class="h-80 w-full object-cover" onerror="this.onerror=null;this.src='{{ asset('images/game-placeholder.svg') }}';">
        </div>
        <div class="card p-8">
            <p class="text-xs uppercase tracking-[0.3em] text-brand-400">Game Detail</p>
            <h1 class="mt-4 text-3xl font-semibold text-white">{{ $gameDetail->game_name }}</h1>
            <p class="mt-4 text-sm text-slate-300">{{ $gameDetail->game_detail }}</p>
            <div class="mt-6 flex flex-wrap items-center gap-3 text-sm text-slate-400">
                <span class="rounded-full border border-slate-700 px-3 py-1">PEGI {{ $gameDetail->game_pegi_rating }}</span>
                <span class="rounded-full border border-slate-700 px-3 py-1">{{ $gameDetail->genre->genre_name ?? 'Uncategorized' }}</span>
            </div>
            <div class="mt-8 text-2xl font-semibold text-brand-400">IDR {{ number_format($gameDetail->game_price) }}</div>

            <form action="{{ route('add_to_cart') }}" method="POST" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label class="text-xs text-slate-400">Quantity</label>
                    <input type="number" class="input mt-2" name="qty" min="1" placeholder="1">
                </div>
                <input type="hidden" name="game_id" value="{{ $gameDetail->id }}">
                <button class="btn btn-primary w-full" type="submit">Add to cart</button>
            </form>
        </div>
    </div>
@endsection
