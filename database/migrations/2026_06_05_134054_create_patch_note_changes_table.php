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
        Schema::create('patch_note_changes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patch_note_id')->constrained()->onDelete('cascade');
            $table->string('changeable_type'); // 'hero' or 'item'
            $table->integer('changeable_id');
            $table->enum('change_type', ['buff', 'nerf', 'rework', 'new']);
            $table->text('description');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patch_note_changes');
    }
};
