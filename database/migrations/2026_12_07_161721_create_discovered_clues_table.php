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
        Schema::create('discovered_clues', function (Blueprint $table) {
            $table->foreignId('investigation_id')->constrained()->cascadeOnDelete();
            $table->foreignId('clue_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->primary(['investigation_id', 'clue_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('discovered_clues');
    }
};
