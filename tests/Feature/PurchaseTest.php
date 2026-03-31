<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;
use App\Models\User;

class PurchaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_purchase_items(): void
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

        $user = User::create([
            'name' => 'Customer',
            'email' => 'buyer@example.com',
            'password' => Hash::make('password123'),
            'gender' => 'Male',
            'date_of_birth' => '2000-01-01',
            'role' => 'customer',
        ]);

        DB::table('carts')->insert([
            'user_id' => $user->id,
            'game_id' => 1,
            'qty' => 2,
        ]);

        $response = $this->actingAs($user)->post('/purchase');

        $response->assertRedirect(route('history_index'));
        $this->assertDatabaseCount('transactions', 1);
        $this->assertDatabaseCount('carts', 0);
    }
}
