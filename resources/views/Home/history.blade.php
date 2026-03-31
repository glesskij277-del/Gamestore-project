@extends('layouts.store')

@section('title', 'Purchase History | GameStore')

@section('content')
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-semibold text-white">Purchase History</h2>
            <p class="text-sm text-slate-400">All your completed transactions.</p>
        </div>
    </div>

    @if (count($historyTr) < 1)
        <div class="card mt-8 p-8 text-center text-slate-300">You don't have any transactions yet.</div>
    @else
        <div class="mt-8 space-y-6">
            @foreach ($historyTr as $ht)
                <div class="card p-6">
                    <div class="flex flex-col justify-between gap-3 border-b border-slate-800 pb-4 md:flex-row md:items-center">
                        <div>
                            @foreach ($ht as $ht1)
                                <p class="text-sm text-slate-400">Transaction date</p>
                                <p class="text-lg font-semibold text-white">{{ $ht1->transaction_date_time }}</p>
                                @break
                            @endforeach
                        </div>
                        <div class="flex gap-6 text-sm text-slate-400">
                            <span>Total Qty: <span class="text-white">{{ $ht->totalQty }}</span></span>
                            <span>Total: <span class="text-brand-400">IDR {{ number_format($ht->totalPrice) }}</span></span>
                        </div>
                    </div>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        @foreach ($ht as $ht1)
                            <div class="rounded-2xl border border-slate-800 bg-slate-950/50 p-4">
                                <div class="flex items-center gap-4">
                                    <img src="{{ asset($ht1->game->game_image) }}" alt="{{ $ht1->game->game_name }}" class="h-16 w-16 rounded-xl object-cover" onerror="this.onerror=null;this.src='{{ asset('images/game-placeholder.svg') }}';">
                                    <div>
                                        <p class="text-sm font-semibold text-white">{{ $ht1->game->game_name }}</p>
                                        <p class="text-xs text-slate-400">Qty {{ $ht1->qty }}</p>
                                        <p class="text-xs text-brand-400">IDR {{ number_format($ht1->qty * $ht1->game->game_price) }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
