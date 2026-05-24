<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('offers', function (Blueprint $table) {
            $table->id();
            $table->char('uuid', 36)->collation('utf8mb4_unicode_ci')->index();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('status', ['active', 'inactive'])->default('active')->collation('utf8mb4_unicode_ci');

            // Offer validity
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();

            // Specialities (multiple IDs stored as JSON)
            $table->json('speciality_ids')->nullable();

            // Discount details
            $table->decimal('discount', 8, 2)->nullable();
            $table->enum('discount_type', ['percentage', 'fixed'])->nullable()->collation('utf8mb4_unicode_ci');

            // Upload relation
            $table->foreignId('upload_id')->nullable()->constrained('uploads')->onDelete('set null');

            $table->timestamps();
            $table->softDeletes(); // Adds deleted_at column
        });
    }

    /**
    * Reverse the migrations.
    */
    public function down(): void
    {
        Schema::dropIfExists('offers');
    }
};
