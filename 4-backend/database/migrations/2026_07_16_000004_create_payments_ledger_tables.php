<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->nullable()->constrained();
            $table->foreignId('user_id')->constrained();
            $table->string('purpose', 40)->default('order');    // order | vendor_registration | courier_job
            $table->unsignedInteger('amount_pesewas');
            $table->string('channel', 40)->nullable();          // mtn-momo, telecel-cash, card, ghqr
            $table->string('hubtel_checkout_id')->nullable()->index();
            $table->string('hubtel_transaction_id')->nullable()->index();
            $table->enum('status', ['initiated', 'pending', 'paid', 'failed', 'refunded'])->default('initiated');
            $table->json('callback_payload')->nullable();       // raw verified callback, for reconciliation
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });

        // Double-entry ledger: every money movement is two rows (debit + credit) sharing a txn_uuid.
        // Account holders: platform_escrow, platform_revenue, vendor wallets, rider wallets, hubtel_gateway.
        Schema::create('ledger_entries', function (Blueprint $table) {
            $table->id();
            $table->uuid('txn_uuid')->index();                  // groups the two legs
            $table->string('account', 40);                      // escrow | revenue | vendor | rider | gateway
            $table->foreignId('holder_id')->nullable();         // vendor_profile_id / rider_profile_id
            $table->enum('direction', ['debit', 'credit']);
            $table->unsignedInteger('amount_pesewas');
            $table->string('reference_type', 40)->nullable();   // order, payout, refund, registration
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->string('memo')->nullable();
            $table->timestamp('created_at');
            $table->index(['account', 'holder_id']);
            $table->index(['reference_type', 'reference_id']);
        });

        // Cached balances derived from the ledger (rebuilt nightly; ledger is the source of truth).
        Schema::create('wallets', function (Blueprint $table) {
            $table->id();
            $table->string('owner_type', 40);                   // vendor | rider
            $table->unsignedBigInteger('owner_id');
            $table->unsignedInteger('available_pesewas')->default(0);
            $table->unsignedInteger('held_pesewas')->default(0); // escrow not yet released
            $table->timestamps();
            $table->unique(['owner_type', 'owner_id']);
        });

        Schema::create('payouts', function (Blueprint $table) {
            $table->id();
            $table->string('owner_type', 40);
            $table->unsignedBigInteger('owner_id');
            $table->unsignedInteger('amount_pesewas');
            $table->string('destination', 40);                  // momo:0244..., bank:GH...
            $table->string('hubtel_transfer_id')->nullable();
            $table->enum('status', ['queued', 'processing', 'sent', 'failed'])->default('queued');
            $table->string('failure_reason')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users'); // four-eyes on large payouts
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });

        Schema::create('commission_rules', function (Blueprint $table) {
            $table->id();
            $table->string('scope', 20)->default('global');     // global | category | vendor
            $table->unsignedBigInteger('scope_id')->nullable();
            $table->unsignedSmallInteger('rate_bps');           // 2000 = 20%
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commission_rules');
        Schema::dropIfExists('payouts');
        Schema::dropIfExists('wallets');
        Schema::dropIfExists('ledger_entries');
        Schema::dropIfExists('payments');
    }
};
