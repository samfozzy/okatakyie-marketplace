<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone', 20)->nullable()->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->enum('role', ['customer', 'vendor', 'rider', 'admin'])->default('customer');
            $table->boolean('is_active')->default(true);
            $table->string('two_factor_secret')->nullable();
            $table->rememberToken();
            $table->timestamps();
            $table->index('role');
        });

        Schema::create('vendor_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('shop_name')->unique();
            $table->string('slug')->unique();
            $table->text('story')->nullable();
            $table->string('logo_path')->nullable();
            $table->string('banner_path')->nullable();
            $table->string('region', 60)->nullable();          // e.g. Ashanti
            $table->decimal('latitude', 10, 7)->nullable();     // shop GPS pin
            $table->decimal('longitude', 10, 7)->nullable();
            $table->enum('nationality', ['ghanaian', 'foreign'])->default('ghanaian');
            $table->string('ghana_card_path')->nullable();      // required KYC for Ghanaian vendors
            $table->string('passport_path')->nullable();        // required (certified) for foreign nationals
            $table->string('business_cert_path')->nullable();
            $table->enum('status', ['pending_payment', 'pending_kyc', 'approved', 'suspended'])
                  ->default('pending_payment');
            $table->unsignedInteger('registration_fee_pesewas')->default(30000); // GH₵300
            $table->timestamp('registration_paid_at')->nullable();
            $table->boolean('is_founding')->default(false);   // first-50 waiver cohort
            // Settlement destination for automatic payouts after escrow release
            $table->enum('settlement_network', ['mtn', 'telecel', 'at', 'bank'])->nullable();
            $table->string('settlement_momo_number', 20)->nullable();
            $table->string('settlement_bank_details')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->unsignedSmallInteger('commission_bps')->nullable(); // per-vendor override, basis points
            $table->decimal('rating', 3, 2)->default(0);
            $table->unsignedInteger('orders_count')->default(0);
            $table->timestamps();
        });

        Schema::create('rider_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('vehicle_type', ['motorbike', 'pickup', 'truck']);
            $table->string('vehicle_registration', 30);
            $table->string('license_path');                     // driver's licence — REQUIRED for every rider
            $table->enum('nationality', ['ghanaian', 'foreign'])->default('ghanaian');
            $table->string('ghana_card_path')->nullable();      // Ghanaian riders: Ghana Card
            $table->string('passport_path')->nullable();        // foreign riders: certified passport (+ licence above)
            $table->string('vehicle_photo_path')->nullable();
            $table->string('momo_number', 20);                  // payout destination
            $table->enum('status', ['pending', 'approved', 'suspended'])->default('pending');
            $table->boolean('is_online')->default(false);
            $table->decimal('latitude', 10, 7)->nullable();     // live GPS while online
            $table->decimal('longitude', 10, 7)->nullable();
            $table->timestamp('location_updated_at')->nullable();
            $table->decimal('rating', 3, 2)->default(0);
            $table->unsignedInteger('trips_count')->default(0);
            $table->timestamps();
            $table->index(['is_online', 'vehicle_type']);
        });

        Schema::create('addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('label', 40)->default('Home');
            $table->string('recipient_name');
            $table->string('recipient_phone', 20);
            $table->string('line1');
            $table->string('city', 80);
            $table->string('region', 60);
            $table->string('country', 60)->default('Ghana');
            $table->decimal('latitude', 10, 7)->nullable();     // GPS pin
            $table->decimal('longitude', 10, 7)->nullable();
            $table->boolean('is_default')->default(false);
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action', 120);                      // e.g. escrow.frozen
            $table->string('subject_type')->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->json('meta')->nullable();
            $table->string('ip', 45)->nullable();
            $table->timestamp('created_at');
            $table->index(['subject_type', 'subject_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('addresses');
        Schema::dropIfExists('rider_profiles');
        Schema::dropIfExists('vendor_profiles');
        Schema::dropIfExists('users');
    }
};
