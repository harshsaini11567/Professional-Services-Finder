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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->uuid();
            $table->unsignedBigInteger('customer_id');
            $table->foreign('customer_id')->references('id')->on('users');
            $table->unsignedBigInteger('professional_id');
            $table->foreign('professional_id')->references('id')->on('users');
            $table->string('type')->nullable();
            $table->date('booking_date')->nullable();
            $table->string('time_slot')->nullable();
            $table->json('professional_data');
            $table->enum('status',array_keys(config('constant.booking_status')))->default('pending');

            $table->unsignedBigInteger('cancel_by')->nullable(); // Add this line first
            $table->foreign('cancel_by')->references('id')->on('users')->nullOnDelete();// ID of the user who canceled
            $table->timestamp('cancel_at')->nullable();           // When it was canceled
            $table->text('cancel_reason')->nullable();            // Reason for cancellation

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
