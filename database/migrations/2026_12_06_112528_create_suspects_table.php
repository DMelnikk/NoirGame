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
        Schema::create('suspects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('case_file_id')->constrained()->cascadeOnDelete();
            $table->json('name');
            $table->unsignedTinyInteger('age');
            $table->json('occupation');
            $table->json('relationship_to_victim');
            $table->json('public_bio');
            $table->text('personality');
            $table->unsignedTinyInteger('composure');
            $table->string('portrait_path')->nullable();
            $table->boolean('is_murderer')->default(false);
            $table->text('secret');
            $table->text('alibi_claim');
            $table->text('alibi_truth');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suspects');
    }
};
