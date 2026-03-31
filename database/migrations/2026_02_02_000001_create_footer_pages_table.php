<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('footer_pages')) {
            Schema::create('footer_pages', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->text('content');
                $table->integer('sort')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
            return;
        }

        Schema::table('footer_pages', function (Blueprint $table) {
            if (!Schema::hasColumn('footer_pages', 'title')) {
                $table->string('title');
            }
            if (!Schema::hasColumn('footer_pages', 'slug')) {
                $table->string('slug')->unique();
            }
            if (!Schema::hasColumn('footer_pages', 'content')) {
                $table->text('content');
            }
            if (!Schema::hasColumn('footer_pages', 'sort')) {
                $table->integer('sort')->default(0);
            }
            if (!Schema::hasColumn('footer_pages', 'is_active')) {
                $table->boolean('is_active')->default(true);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('footer_pages');
    }
};
