<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            
            $table->decimal('price', 10, 2)->nullable();
            $table->string('currency')->default('CHF');

            $table->string('stripe_product_id')->nullable(); // Stripe Product ID
            $table->string('stripe_price_id')->nullable();

            $table->boolean('is_active')->default(true);
            $table->string('plan_slug')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('plan_translations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('plan_id');
            $table->string('locale'); // 'en', 'fr', 'de', 'it'
            $table->string('name');
            $table->longText('description');

            $table->unique(['plan_id', 'locale']); // Prevent duplicate translation
            $table->foreign('plan_id')->references('id')->on('plans')->onDelete('cascade');
            $table->timestamps();
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('plan_translations');
        Schema::dropIfExists('plans');
    }

};
