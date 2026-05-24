<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('user_subscriptions', function (Blueprint $table) {
            // After plan_id
            $table->unsignedBigInteger('scheduled_plan')
                  ->nullable()
                  ->after('plan_id')
                  ->comment('Stores the next scheduled plan after downgrade/upgrade');

            // After status
            $table->enum('billing_cycle', ['monthly', 'yearly'])
                  ->collation('utf8mb4_unicode_ci')
                  ->nullable()
                  ->after('status');

            $table->boolean('auto_renew')
                  ->default(1)
                  ->after('billing_cycle');

            $table->decimal('price', 10, 2)
                  ->nullable()
                  ->after('auto_renew');

            $table->longText('original_transaction_id')
                  ->collation('utf8mb4_unicode_ci')
                  ->nullable()
                  ->after('price');

            $table->longText('transaction_id')
                  ->collation('utf8mb4_unicode_ci')
                  ->nullable()
                  ->after('original_transaction_id');
        });
    }

    public function down()
    {
        Schema::table('user_subscriptions', function (Blueprint $table) {
            $table->dropColumn([
                'scheduled_plan',
                'billing_cycle',
                'auto_renew',
                'price',
                'original_transaction_id',
                'transaction_id'
            ]);
        });
    }
};
