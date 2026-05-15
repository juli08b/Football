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
        Schema::create('goals', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('description')->nullable();

            // Primera llave foránea: game_id
            $table->foreignId('game_id')
                ->nullable()
                ->constrained('games')
                ->onDelete('set null')
                ->onUpdate('set null');

            // Segunda llave foránea: player_id
            $table->foreignId('player_id')
                ->nullable()
                ->constrained('players')
                ->onDelete('set null')
                ->onUpdate('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('goals');
    }
};
