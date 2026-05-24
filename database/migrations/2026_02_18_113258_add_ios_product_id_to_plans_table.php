<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up() {
        Schema::table('plans', function (Blueprint $table) 
        { 
            $table->longText('ios_product_id')->collation('utf8mb4_unicode_ci')->nullable()->after('stripe_price_id'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down() { 
        Schema::table('plans', function (Blueprint $table)
        { 
            $table->dropColumn('ios_product_id'); 
        }); 
    }
};
