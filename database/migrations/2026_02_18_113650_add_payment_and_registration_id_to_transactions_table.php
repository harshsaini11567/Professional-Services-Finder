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
        Schema::table('transactions', function (Blueprint $table) 
        { 
            $table->string('payment_id', 255)->collation('utf8mb4_unicode_ci')->nullable()->after('subscription_id');
            $table->string('registration_id', 255)->collation('utf8mb4_unicode_ci')->nullable()->after('payment_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) 
        {
            $table->dropColumn(['payment_id', 'registration_id']); 
        });
    }
};
