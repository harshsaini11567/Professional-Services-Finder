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
        Schema::create('users', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid();
            $table->string('name');
            $table->string('email')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->nullable();
            $table->string('country_code')->nullable();
            $table->string('phone')->nullable();
            $table->boolean('phone_varified')->nullable();

            $table->text('about')->nullable();
            $table->decimal('experience', 3, 1)->nullable();
            // service_category
            $table->decimal('price', 8,2)->nullable();
            $table->enum('price_type', array_keys(config('constant.price_type')));
            // fav place
            $table->unsignedBigInteger('country_id')->nullable();
            $table->unsignedBigInteger('city_id')->nullable();
            $table->unsignedBigInteger('state_id')->nullable();

           
            $table->string('stripe_user_id')->nullable();
            $table->string('twint_user_id')->nullable();
            
            $table->enum('login_type',['google','normal','apple'])->default('normal');
            $table->text('social_user_id')->nullable();
            $table->text('device_token')->nullable();
            
            $table->boolean('is_approved')->nullable();
            $table->enum('status', array_keys(config('constant.status')))->default('active');
            $table->boolean('is_ban')->default(false);
            $table->enum('language', array_keys(config('constant.languages')))->default('en');
            $table->enum('gender', array_keys(config('constant.gender')))->nullable();
            $table->boolean('contact_reveal')->default(true)->nullable();
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
