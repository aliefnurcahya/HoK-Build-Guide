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
        Schema::create('heroes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->enum('role', ['Tank', 'Fighter', 'Assassin', 'Mage', 'Marksman', 'Support']);
            $table->string('specialty');
            $table->enum('difficulty', ['Easy', 'Medium', 'Hard']);
            $table->text('lore')->nullable();
            $table->string('image')->nullable();
            
            // Base stats
            $table->integer('base_hp');
            $table->integer('base_mana');
            $table->integer('base_attack');
            $table->integer('base_defense');
            $table->integer('base_magic_defense');
            $table->decimal('base_attack_speed', 4, 2);
            $table->integer('base_move_speed');
            
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('heroes');
    }
};
