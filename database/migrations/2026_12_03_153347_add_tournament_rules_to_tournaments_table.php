<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tournaments', function (Blueprint $table) {
            $table->unsignedInteger('min_teams')->default(15);
            $table->timestamp('registration_deadline_at')->nullable();
            $table->timestamp('schedule_announced_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('tournaments', function (Blueprint $table) {
            $table->dropColumn([
                'min_teams',
                'registration_deadline_at',
                'schedule_announced_at',
                'cancelled_at',
            ]);
        });
    }
};