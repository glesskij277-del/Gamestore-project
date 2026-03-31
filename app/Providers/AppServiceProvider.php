<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\FooterPage;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (config('database.default') === 'sqlite') {
            $sqlitePath = config('database.connections.sqlite.database');
            if ($sqlitePath && $sqlitePath !== ':memory:' && ! file_exists($sqlitePath)) {
                $dir = dirname($sqlitePath);
                if (! is_dir($dir)) {
                    mkdir($dir, 0775, true);
                }
                touch($sqlitePath);
            }
        }

        View::composer('*', function ($view) {
            $footerPages = collect();

            if (Schema::hasTable('footer_pages')) {
                $footerPages = FooterPage::query()
                    ->where('is_active', true)
                    ->orderBy('sort')
                    ->orderBy('id')
                    ->get();
            }

            $view->with('footerPages', $footerPages);
        });
    }
}
