<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fixed fee options (instead of free-entry/default amounts) and per-gateway tax.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payment_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('payment_settings', 'amount_options')) {
                // [{"label": "...", "inr": 2500, "usd": 50}, ...]
                $table->text('amount_options')->nullable()->after('instructions');
            }
            if (!Schema::hasColumn('payment_settings', 'paypal_tax_percent')) {
                $table->decimal('paypal_tax_percent', 5, 2)->default(0)->after('paypal_client_secret');
            }
            if (!Schema::hasColumn('payment_settings', 'razorpay_tax_percent')) {
                $table->decimal('razorpay_tax_percent', 5, 2)->default(0)->after('razorpay_display_name');
            }
        });

        // The old default amounts are replaced by amount_options. (SQLite can't drop
        // columns on Laravel 8 without doctrine/dbal, so leave them there.)
        foreach (['default_amount_inr', 'default_amount_usd'] as $old) {
            if (Schema::getConnection()->getDriverName() !== 'sqlite' && Schema::hasColumn('payment_settings', $old)) {
                Schema::table('payment_settings', function (Blueprint $table) use ($old) {
                    $table->dropColumn($old);
                });
            }
        }

        Schema::table('payments', function (Blueprint $table) {
            if (!Schema::hasColumn('payments', 'base_amount')) {
                $table->decimal('base_amount', 12, 2)->default(0)->after('currency');  // price of the selected option
            }
            if (!Schema::hasColumn('payments', 'tax_percent')) {
                $table->decimal('tax_percent', 5, 2)->default(0)->after('base_amount'); // gateway tax applied
            }
            if (!Schema::hasColumn('payments', 'tax_amount')) {
                $table->decimal('tax_amount', 12, 2)->default(0)->after('tax_percent');
            }
        });
    }

    public function down(): void
    {
        $drop = function (string $table, array $columns) {
            $existing = array_values(array_filter($columns, fn ($c) => Schema::hasColumn($table, $c)));
            if ($existing) {
                Schema::table($table, fn (Blueprint $t) => $t->dropColumn($existing));
            }
        };

        $drop('payments', ['base_amount', 'tax_percent', 'tax_amount']);
        $drop('payment_settings', ['amount_options', 'paypal_tax_percent', 'razorpay_tax_percent']);

        Schema::table('payment_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('payment_settings', 'default_amount_inr')) {
                $table->decimal('default_amount_inr', 12, 2)->nullable();
            }
            if (!Schema::hasColumn('payment_settings', 'default_amount_usd')) {
                $table->decimal('default_amount_usd', 12, 2)->nullable();
            }
        });
    }
};
