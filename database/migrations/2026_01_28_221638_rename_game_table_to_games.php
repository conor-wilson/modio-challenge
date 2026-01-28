<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        # We need to do this to match Laravel conventions. Table names should be plural.
        Schema::rename('game', 'games');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::rename('games', 'game');
    }
};
