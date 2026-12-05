<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('match_games', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tournament_id')->constrained()->cascadeOnDelete();

            $table->foreignId('team_one_id')
                ->nullable()
                ->constrained('teams')
                ->nullOnDelete();

            $table->foreignId('team_two_id')
                ->nullable()
                ->constrained('teams')
                ->nullOnDelete();

            $table->foreignId('winner_team_id')
                ->nullable()
                ->constrained('teams')
                ->nullOnDelete();

            $table->string('round');
            $table->dateTime('scheduled_at')->nullable();
            $table->integer('score_one')->default(0);
            $table->integer('score_two')->default(0);
            $table->string('status')->default('Scheduled');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('match_games');
    }
};