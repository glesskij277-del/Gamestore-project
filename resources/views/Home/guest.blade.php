@extends('layouts.store')

@section('title', 'Catalog | GameStore')

@section('search')
    <form action="{{ route('search_guest') }}" method="GET" class="flex flex-col gap-4 md:flex-row md:items-center">
        <input class="input" type="search" name="search_game_name" placeholder="Search games..." value="{{ $search_game_name ?? '' }}">
        <button class="btn btn-primary" type="submit">Search</button>
    </form>
@endsection

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-semibold text-white">Game Catalog</h2>
            <p class="text-sm text-slate-400">Browse the latest releases and classics.</p>
        </div>
    </div>

    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($all_games as $game)
            <div class="card overflow-hidden">
                <a href="{{ route('detail_guest', ['id' => $game->id]) }}">
                    <img src="{{ asset($game->game_image) }}" alt="{{ $game->game_name }}" class="h-48 w-full object-cover" onerror="this.onerror=null;this.src='{{ asset('images/game-placeholder.svg') }}';">
                </a>
                <div class="p-5">
                    <h3 class="text-lg font-semibold text-white">{{ Str::limit($game->game_name, 40) }}</h3>
                    <p class="mt-2 text-sm text-slate-400">{{ $game->genre->genre_name ?? 'Uncategorized' }}</p>
                    <p class="mt-4 text-sm text-brand-400">IDR {{ number_format($game->game_price) }}</p>
                </div>
            </div>
        @empty
            <div class="card p-6 text-slate-300">No games found.</div>
        @endforelse
    </div>

    <div class="mt-10">
        {{ $all_games->links() }}
    </div>
@endsection
