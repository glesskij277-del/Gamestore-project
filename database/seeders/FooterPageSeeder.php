<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FooterPageSeeder extends Seeder
{
    /**
     * Seed footer pages displayed in the global layout.
     */
    public function run(): void
    {
        $pages = [
            [
                'title' => 'About',
                'slug' => 'about',
                'content' => "GameStore is a Laravel-based digital game marketplace.\nIt demonstrates catalog browsing, search, cart, purchases, and admin tools in one project.",
                'sort' => 1,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Support',
                'slug' => 'support',
                'content' => "Need help with the demo project?\nUse the README for setup steps and test credentials, then inspect the controllers, routes, and Blade views for implementation details.",
                'sort' => 2,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Terms',
                'slug' => 'terms',
                'content' => "This repository is intended for educational and portfolio use.\nGame data is sample content used to demonstrate the storefront and admin workflows.",
                'sort' => 3,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('footer_pages')->upsert($pages, ['slug'], ['title', 'content', 'sort', 'is_active', 'updated_at']);
    }
}
