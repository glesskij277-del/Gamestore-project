@extends('layouts.store')

@section('title', 'Update Game | GameStore')

@section('content')
    <div class="mb-6">
        <a href="{{ route('manage_game') }}" class="btn btn-secondary">Back</a>
    </div>

    <div class="card p-8">
        <h2 class="text-2xl font-semibold text-white">Update Game</h2>
        <form action="{{ route('manage_game_update_logic', ['id' => $game->id]) }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-5">
            @method('patch')
            @csrf

            <div>
                <label class="text-xs text-slate-400">Game Name</label>
                <input type="text" name="game_name" value="{{ old('game_name', $game->game_name) }}" class="input mt-2 @error('game_name') border-rose-500/60 @enderror">
                @error('game_name')
                    <p class="mt-2 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="text-xs text-slate-400">Description</label>
                <textarea name="game_detail" class="input mt-2 h-32 @error('game_detail') border-rose-500/60 @enderror">{{ old('game_detail', $game->game_detail) }}</textarea>
                @error('game_detail')
                    <p class="mt-2 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="text-xs text-slate-400">Price</label>
                    <input type="number" name="game_price" value="{{ old('game_price', $game->game_price) }}" class="input mt-2 @error('game_price') border-rose-500/60 @enderror">
                    @error('game_price')
                        <p class="mt-2 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="text-xs text-slate-400">PEGI Rating</label>
                    <select name="game_pegi_rating" class="input mt-2 @error('game_pegi_rating') border-rose-500/60 @enderror">
                        <option value="">Choose PEGI</option>
                        @foreach([0,3,7,12,16,18] as $pegi)
                            <option value="{{ $pegi }}" @if(old('game_pegi_rating', $game->game_pegi_rating) == $pegi) selected @endif>{{ $pegi }}</option>
                        @endforeach
                    </select>
                    @error('game_pegi_rating')
                        <p class="mt-2 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label class="text-xs text-slate-400">Genre</label>
                <select name="game_genre_id" class="input mt-2 @error('game_genre_id') border-rose-500/60 @enderror">
                    <option value="">Choose Genre</option>
                    @foreach($genres as $genre)
                        <option value="{{ $genre->id }}" @if(old('game_genre_id', $game->game_genre_id) == $genre->id) selected @endif>{{ $genre->genre_name }}</option>
                    @endforeach
                </select>
                @error('game_genre_id')
                    <p class="mt-2 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="text-xs text-slate-400">Image</label>
                <input type="file" name="game_image" class="input mt-2 @error('game_image') border-rose-500/60 @enderror">
                @error('game_image')
                    <p class="mt-2 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary w-full">Update Game</button>
        </form>
    </div>
@endsection
