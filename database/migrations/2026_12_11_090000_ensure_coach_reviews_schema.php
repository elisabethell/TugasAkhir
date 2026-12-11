<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('coach_reviews')) {
            Schema::create('coach_reviews', function (Blueprint $table) {
                $table->id();
                $table->string('reviewer_name', 80);
                $table->string('reviewer_role', 60)->nullable();
                $table->text('quote');
                $table->unsignedTinyInteger('rating')->nullable()->default(5);
                $table->boolean('is_visible')->default(true);
                $table->timestamps();
            });

            return;
        }

        if (!Schema::hasColumn('coach_reviews', 'rating')) {
            Schema::table('coach_reviews', function (Blueprint $table) {
                $table->unsignedTinyInteger('rating')->nullable()->default(5)->after('quote');
            });
        } else {
            Schema::table('coach_reviews', function (Blueprint $table) {
                $table->unsignedTinyInteger('rating')->nullable()->default(5)->change();
            });
        }
    }

    public function down(): void
    {
        // Additive safety migration; no destructive rollback required.
    }
};
