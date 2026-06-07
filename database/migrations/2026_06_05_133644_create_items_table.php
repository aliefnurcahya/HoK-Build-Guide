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
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->enum('category', ['Attack', 'Defense', 'Magic', 'Jungling', 'Movement', 'Support']);
            $table->integer('gold_cost');
            $table->string('icon')->nullable();
            $table->json('stats'); // {"physical_attack": 80, "crit_chance": 20}
            $table->string('passive_name')->nullable();
            $table->text('passive_description')->nullable();
            $table->text('active_description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
