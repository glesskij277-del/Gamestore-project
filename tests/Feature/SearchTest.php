<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_search_games(): void
    {
        DB::table('genres')->insert([
            'id' => 1,
            'genre_name' => 'RPG',
        ]);

        DB::table('games')->insert([
            'id' => 1,
            'game_name' => 'Test Game',
            'game_detail' => 'Detail',
            'game_price' => 1000,
            'game_image' => 'storage/images/test.png',
            'game_pegi_rating' => 12,
            'game_genre_id' => 1,
        ]);

        $response = $this->get('/search?search_game_name=Test');

        $response->assertStatus(200);
        $response->assertSee('Test Game');
    }
}
