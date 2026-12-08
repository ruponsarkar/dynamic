<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('payment_settings')) {
            Schema::create('payment_settings', function (Blueprint $table) {
                $table->id();

                // General
                $table->text('instructions')->nullable();
                $table->decimal('default_amount_inr', 12, 2)->nullable();
                $table->decimal('default_amount_usd', 12, 2)->nullable();

                // PayPal (USD only)
                $table->boolean('paypal_enabled')->default(0);
                $table->string('paypal_mode', 10)->default('sandbox'); // sandbox | live
                $table->string('paypal_client_id')->nullable();
                $table->text('paypal_client_secret')->nullable(); // encrypted

                // Razorpay (INR + USD)
                $table->boolean('razorpay_enabled')->default(0);
                $table->boolean('razorpay_inr_enabled')->default(1);
                $table->boolean('razorpay_usd_enabled')->default(1);
                $table->string('razorpay_key_id')->nullable();
                $table->text('razorpay_key_secret')->nullable(); // encrypted
                $table->string('razorpay_display_name')->nullable();

                // QR (UPI)
                $table->boolean('qr_enabled')->default(0);
                $table->string('qr_image')->nullable();
                $table->string('qr_upi_id')->nullable();
                $table->string('qr_payee_name')->nullable();
                $table->text('qr_instructions')->nullable();

                // Bank transfer
                $table->boolean('bank_enabled')->default(0);
                $table->string('bank_account_name')->nullable();
                $table->string('bank_name')->nullable();
                $table->string('bank_account_number')->nullable();
                $table->string('bank_ifsc')->nullable();
                $table->string('bank_swift')->nullable();
                $table->string('bank_branch')->nullable();
                $table->text('bank_instructions')->nullable();

                $table->timestamps();
            });
        }

        if (!Schema::hasTable('payments')) {
            Schema::create('payments', function (Blueprint $table) {
                $table->id();
                $table->string('reference', 40)->unique();
                $table->string('name');
                $table->string('email');
                $table->string('phone', 30)->nullable();
                $table->unsignedBigInteger('j_id')->nullable();
                $table->string('manuscript_id', 100)->nullable();
                $table->string('purpose')->nullable();

                $table->string('method', 20);   // paypal | razorpay | qr | bank
                $table->string('currency', 3);  // INR | USD
                $table->decimal('amount', 12, 2);
                $table->string('status', 30)->default('created'); // created | paid | failed | pending_verification | rejected

                $table->string('gateway_order_id')->nullable()->index();
                $table->string('gateway_payment_id')->nullable();
                $table->text('gateway_response')->nullable();

                $table->string('transaction_ref')->nullable(); // UTR / bank ref for manual payments
                $table->string('proof_file')->nullable();
                $table->text('admin_note')->nullable();
                $table->timestamp('paid_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
        Schema::dropIfExists('payment_settings');
    }
};
