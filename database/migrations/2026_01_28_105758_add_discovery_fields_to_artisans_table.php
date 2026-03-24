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
        Schema::table('artisans', function (Blueprint $table) {
            $table->decimal('average_rating', 3, 2)->default(0.00)->after('status');
            $table->integer('reviews_count')->default(0)->after('average_rating');
            $table->decimal('hourly_rate', 10, 2)->nullable()->after('reviews_count');
            $table->integer('years_of_experience')->default(0)->after('hourly_rate');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('artisans', function (Blueprint $table) {
            $table->dropColumn(['average_rating', 'reviews_count', 'hourly_rate', 'years_of_experience']);
        });
    }
};
