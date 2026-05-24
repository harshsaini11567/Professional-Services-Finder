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
        Schema::create('report_reason_translations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('report_reason_id');
            $table->string('locale'); // 'en', 'fr', 'de', 'it'
            $table->string('title');

            $table->unique(['report_reason_id', 'locale']); // Prevent duplicate translation
            $table->foreign('report_reason_id')->references('id')->on('report_reasons')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('report_reason_translations');
    }
};
