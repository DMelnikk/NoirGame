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
        Schema::create('interrogation_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('interrogation_id')->constrained()->cascadeOnDelete();
            $table->string('role');
            $table->text('content');
            $table->string('locale', 2);
            $table->foreignId('presented_clue_id')->nullable()->constrained('clues')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interrogation_messages');
    }
};
