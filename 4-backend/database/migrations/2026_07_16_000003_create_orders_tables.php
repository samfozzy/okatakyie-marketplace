<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $table->uuid('session_token')->nullable()->index(); // guest carts
            $table->timestamps();
        });

        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cart_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_variant_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedSmallInteger('qty')->default(1);
            $table->timestamps();
            $table->unique(['cart_id', 'product_id', 'product_variant_id']);
        });

        // One customer checkout = one parent order, split into one sub-order per vendor.
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();                     // Hubtel clientReference
            $table->string('number', 20)->unique();             // OKT-20841
            $table->foreignId('parent_id')->nullable()->constrained('orders')->nullOnDelete();
            $table->foreignId('user_id')->constrained();
            $table->foreignId('vendor_profile_id')->nullable()->constrained(); // null on parent
            $table->foreignId('address_id')->nullable()->constrained('addresses');
            $table->unsignedInteger('subtotal_pesewas')->default(0);   // products only
            $table->unsignedInteger('delivery_pesewas')->default(0);
            $table->unsignedInteger('discount_pesewas')->default(0);
            $table->unsignedInteger('total_pesewas')->default(0);
            $table->string('status', 30)->default('pending_payment');
            // pending_payment > paid > packing > in_transit > delivered > released | disputed | refunded | cancelled
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('delivered_at')->nullable();      // starts the 3-day window
            $table->timestamp('escrow_release_due_at')->nullable();
            $table->timestamp('released_at')->nullable();
            $table->timestamps();
            $table->index(['status', 'escrow_release_due_at']); // auto-release scan
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained();
            $table->foreignId('product_variant_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');                             // snapshot at purchase time
            $table->unsignedInteger('unit_pesewas');
            $table->unsignedSmallInteger('qty');
            $table->unsignedInteger('line_total_pesewas');
            $table->timestamps();
        });

        Schema::create('order_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('event', 60);                        // paid, rider_assigned, delivered...
            $table->json('meta')->nullable();
            $table->foreignId('actor_id')->nullable();          // user who triggered, null = system
            $table->timestamp('created_at');
        });

        Schema::create('disputes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('opened_by')->constrained('users');
            $table->text('reason');
            $table->json('evidence_paths')->nullable();          // buyer's photos
            $table->json('vendor_evidence')->nullable();          // auto-attached: pickup + proof-of-delivery photos
            $table->boolean('buyer_flagged')->default(false);     // repeat-disputer risk marker for arbitration
            $table->enum('status', ['open', 'resolved_refund', 'resolved_partial', 'resolved_release'])->default('open');
            $table->text('resolution_note')->nullable();
            $table->foreignId('resolved_by')->nullable()->constrained('users');
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });

        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->foreignId('vendor_profile_id')->nullable()->constrained(); // null = platform coupon
            $table->enum('type', ['percent', 'fixed']);
            $table->unsignedInteger('value');                   // percent (1-100) or pesewas
            $table->unsignedInteger('min_order_pesewas')->default(0);
            $table->unsignedInteger('max_uses')->nullable();
            $table->unsignedInteger('used_count')->default(0);
            $table->timestamp('expires_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coupons');
        Schema::dropIfExists('disputes');
        Schema::dropIfExists('order_events');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('cart_items');
        Schema::dropIfExists('carts');
    }
};
