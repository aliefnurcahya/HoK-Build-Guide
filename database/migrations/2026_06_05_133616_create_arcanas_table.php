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
        Schema::create('arcanas', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->enum('tier', ['1', '2', '3']);
            $table->string('icon')->nullable();
            $table->json('stat_bonuses'); // {"physical_attack": 3, "crit_chance": 0.5}
            $table->integer('gold_per_piece');
            $table->integer('max_stack')->default(10);
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('arcanas');
    }
};
