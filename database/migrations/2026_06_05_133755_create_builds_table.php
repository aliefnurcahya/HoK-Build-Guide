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
        Schema::create('builds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('hero_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->enum('playstyle', ['Early', 'Mid', 'Late', 'AllAround']);
            $table->enum('difficulty', ['Easy', 'Medium', 'Hard']);
            $table->foreignId('battle_spell_id')->nullable()->constrained()->onDelete('set null');
            $table->json('arcana_config'); // { "tier1": [{arcana_id, count}], "tier2": [...], "tier3": [...] }
            $table->json('item_order'); // [item_id, item_id, ...] max 6
            $table->json('skill_order'); // ["S1","S2","S1","ULT","S1",...] array 15 entries
            $table->enum('status', ['draft', 'published', 'pending', 'rejected'])->default('draft');
            $table->integer('views_count')->default(0);
            $table->integer('likes_count')->default(0);
            $table->string('patch_version')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('builds');
    }
};
