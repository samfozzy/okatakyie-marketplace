<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Admin-editable pricing: fee = base + per_km * road_km (+ size surcharge), per vehicle.
        Schema::create('delivery_rates', function (Blueprint $table) {
            $table->id();
            $table->enum('vehicle_type', ['motorbike', 'pickup', 'truck'])->unique();
            $table->unsignedInteger('base_pesewas');            // e.g. 800  = GH₵8
            $table->unsignedInteger('per_km_pesewas');          // e.g. 200  = GH₵2.00/km
            $table->unsignedInteger('min_fare_pesewas')->default(0);   // short-hop floor
            $table->unsignedInteger('wait_per_min_pesewas')->default(30); // after free minutes
            $table->unsignedTinyInteger('free_wait_minutes')->default(5);
            $table->unsignedSmallInteger('platform_bps')->default(2000); // platform 20%
            $table->timestamps();
        });

        Schema::create('deliveries', function (Blueprint $table) {
            $table->id();
            $table->string('number', 20)->unique();             // DLV-5533
            $table->foreignId('order_id')->nullable()->constrained();   // null = standalone courier job
            $table->foreignId('customer_id')->constrained('users');
            $table->foreignId('rider_profile_id')->nullable()->constrained();
            $table->enum('vehicle_type', ['motorbike', 'pickup', 'truck']);
            $table->string('package_size', 20)->default('small');
            $table->decimal('pickup_lat', 10, 7);
            $table->decimal('pickup_lng', 10, 7);
            $table->string('pickup_text');
            $table->decimal('dropoff_lat', 10, 7);
            $table->decimal('dropoff_lng', 10, 7);
            $table->string('dropoff_text');
            $table->decimal('road_km', 8, 2)->nullable();       // from Distance Matrix
            $table->unsignedInteger('fee_pesewas');
            $table->char('otp', 4);                             // receiver handover code
            $table->string('pickup_photo_path')->nullable();
            $table->string('proof_photo_path')->nullable();
            $table->string('status', 30)->default('searching');
            // searching > assigned > at_pickup > in_transit > delivered | cancelled | unassigned_alert
            $table->timestamp('assigned_at')->nullable();
            $table->timestamp('picked_up_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamps();
            $table->index(['status', 'vehicle_type']);
        });

        Schema::create('courier_shipments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained();
            $table->enum('carrier', ['dhl', 'fedex', 'sf_express']);
            $table->string('destination_country', 60);
            $table->decimal('weight_kg', 8, 2);
            $table->unsignedInteger('quoted_pesewas');          // from admin rate tables (Phase 1)
            $table->string('tracking_number')->nullable();
            $table->string('status', 40)->default('quoted');
            $table->timestamps();
        });

        // Phase-1 international pricing: admin-maintained zone/weight rate tables.
        Schema::create('courier_rates', function (Blueprint $table) {
            $table->id();
            $table->enum('carrier', ['dhl', 'fedex', 'sf_express']);
            $table->string('zone', 60);                         // e.g. UK/Europe, USA, China
            $table->decimal('max_kg', 8, 2);
            $table->unsignedInteger('price_pesewas');
            $table->unsignedSmallInteger('eta_days_min')->default(5);
            $table->unsignedSmallInteger('eta_days_max')->default(8);
            $table->timestamps();
            $table->unique(['carrier', 'zone', 'max_kg']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courier_rates');
        Schema::dropIfExists('courier_shipments');
        Schema::dropIfExists('deliveries');
        Schema::dropIfExists('delivery_rates');
    }
};
