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
        Schema::create('suspect_knowledge', function (Blueprint $table) {
            $table->foreignId('suspect_id')->constrained()->cascadeOnDelete();
            $table->foreignId('timeline_event_id')->constrained()->cascadeOnDelete();
            $table->string('source');
            $table->boolean('willing_to_share')->default(true);

            $table->primary(['suspect_id', 'timeline_event_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suspect_knowledge');
    }
};
