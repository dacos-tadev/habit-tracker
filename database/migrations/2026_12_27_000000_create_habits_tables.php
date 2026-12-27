<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('habits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name', 100);
            $table->timestamps();
        });

        Schema::create('habit_frequencies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('habit_id')->constrained()->cascadeOnDelete();
            $table->date('effective_from');
            // Un bit por día desde el lunes; vacío es mensual (ADR 0012).
            $table->unsignedTinyInteger('weekdays')->nullable();
            $table->unique(['habit_id', 'effective_from']);
        });
        DB::statement('alter table habit_frequencies add constraint habit_frequencies_weekdays check (weekdays between 1 and 127)');

        Schema::create('completions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('habit_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->unique(['habit_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('completions');
        Schema::dropIfExists('habit_frequencies');
        Schema::dropIfExists('habits');
    }
};
