@extends('layouts.store')

@section('title', 'Manage Games | GameStore')

@section('content')
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-semibold text-white">Manage Games</h2>
            <p class="text-sm text-slate-400">Add, update, or remove catalog items.</p>
        </div>
        <a href="{{ route('manage_game_add_game_view') }}" class="btn btn-primary">Add Game</a>
    </div>

    <div class="mt-8 overflow-hidden rounded-3xl border border-slate-800 bg-slate-900/60">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-slate-800 text-xs uppercase text-slate-400">
                <tr>
                    <th class="px-6 py-4">Game</th>
                    <th class="px-6 py-4">PEGI</th>
                    <th class="px-6 py-4">Price</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($games as $game)
                    <tr class="border-b border-slate-800/70">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-4">
                                <img src="{{ asset($game->game_image) }}" alt="{{ $game->game_name }}" class="h-12 w-12 rounded-xl object-cover" onerror="this.onerror=null;this.src='{{ asset('images/game-placeholder.svg') }}';">
                                <div>
                                    <p class="font-semibold text-white">{{ $game->game_name }}</p>
                                    <p class="text-xs text-slate-400">{{ $game->genre->genre_name ?? 'Uncategorized' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-slate-300">{{ $game->game_pegi_rating }}</td>
                        <td class="px-6 py-4 text-slate-300">IDR {{ number_format($game->game_price) }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-end gap-3">
                                <a href="{{ route('manage_game_update_view', ['id' => $game->id]) }}" class="btn btn-secondary">Edit</a>
                                <form action="{{ route('manage_game_delete', ['id' => $game->id]) }}" method="POST">
                                    @method('delete')
                                    @csrf
                                    <button type="submit" class="btn btn-secondary">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-slate-400">No games found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-8">
        {{ $games->links() }}
    </div>
@endsection
