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
        Schema::create('favorite_place_translations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('favorite_place_id');
            $table->string('locale'); // 'en', 'fr', 'de', 'it'
            $table->string('name');

            $table->unique(['favorite_place_id', 'locale']); // Prevent duplicate translation
            $table->foreign('favorite_place_id')->references('id')->on('favorite_places')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('favorite_place_translations');
    }
};
