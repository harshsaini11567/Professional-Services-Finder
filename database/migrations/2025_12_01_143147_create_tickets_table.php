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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->uuid();
            $table->string('ticket_number',6)->nullable(); // 6 digit
            $table->foreignId('user_id')->constrained()->onDelete('cascade');  // created_by/ticket_creator
            $table->dateTime('created_date')->nullable();
            $table->dateTime('closed_date')->nullable();
            $table->enum('status',array_keys(config('constant.ticket_status')))->default('open');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
