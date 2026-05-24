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
        Schema::create('scrappeds', function (Blueprint $table) {
            $table->id();
            $table->uuid();
            $table->string('name')->nullable();
            $table->string('address')->nullable();
            $table->string('rating')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('city')->nullable();
            $table->unsignedBigInteger('category_id');
            $table->foreign('category_id')->references('id')->on('service_categories')->onDelete('cascade');
            $table->enum('status',array_keys(config('constant.scrapped_user_status')))->default('pending');
            $table->enum('user_type',array_keys(config('constant.user_type')))->nullable();
            $table->boolean('is_mail_sent')->default(false);
            $table->boolean('is_mail_opened')->default(false);
            $table->boolean('is_clicked_on_ios_link')->default(false);
            $table->boolean('is_clicked_on_android_link')->default(false);
            $table->boolean('is_downloaded_app')->default(false);
            $table->boolean('is_onboard_user')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scrappeds');
    }
};
