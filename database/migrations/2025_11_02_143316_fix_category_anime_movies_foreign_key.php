<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // For SQLite, we need to recreate the table
        // First, get all existing data
        $existingData = DB::table('category_anime_movies')->get();

        // Drop the old table
        Schema::dropIfExists('category_anime_movies');

        // Recreate with correct foreign key
        Schema::create('category_anime_movies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->foreignId('anime_movie_id')->constrained('anime_movies')->onDelete('cascade');
        });

        // Restore the data
        foreach ($existingData as $row) {
            DB::table('category_anime_movies')->insert([
                'id' => $row->id,
                'category_id' => $row->category_id,
                'anime_movie_id' => $row->anime_movie_id,
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Get all existing data
        $existingData = DB::table('category_anime_movies')->get();

        // Drop the table
        Schema::dropIfExists('category_anime_movies');

        // Recreate with old foreign key (games) if needed
        Schema::create('category_anime_movies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->foreignId('anime_movie_id')->constrained('games')->onDelete('cascade');
        });

        // Restore the data
        foreach ($existingData as $row) {
            DB::table('category_anime_movies')->insert([
                'id' => $row->id,
                'category_id' => $row->category_id,
                'anime_movie_id' => $row->anime_movie_id,
            ]);
        }
    }
};
