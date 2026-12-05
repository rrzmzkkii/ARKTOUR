<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tournaments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->string('name');
            $table->string('game');
            $table->text('description')->nullable();
            $table->string('format')->default('Single Elimination');
            $table->integer('max_teams')->default(16);
            $table->decimal('prize_pool', 12, 2)->default(0);
            $table->date('registration_start');
            $table->date('registration_end');
            $table->date('start_date');
            $table->string('status')->default('Upcoming');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tournaments');
    }
};