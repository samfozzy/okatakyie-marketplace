<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('users');
            $table->foreignId('vendor_profile_id')->nullable()->constrained();
            $table->foreignId('product_id')->nullable()->constrained();  // Alibaba-style pinned context
            $table->foreignId('order_id')->nullable()->constrained();
            $table->timestamp('last_message_at')->nullable();
            $table->timestamps();
            $table->unique(['customer_id', 'vendor_profile_id', 'order_id']);
        });

        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained()->cascadeOnDelete();
            $table->foreignId('sender_id')->nullable()->constrained('users'); // null = system message
            $table->enum('kind', ['text', 'image', 'product_card', 'system'])->default('text');
            $table->text('body');                               // masked/filtered before save
            $table->json('meta')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            $table->index(['conversation_id', 'created_at']);
        });

        // First-party behavior tracking (consent-gated) feeding recommendations + email digests.
        Schema::create('browsing_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->uuid('session_token')->nullable()->index();
            $table->string('event', 30);                        // view, search, cart_add, wishlist
            $table->foreignId('product_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('search_term')->nullable();
            $table->timestamp('created_at');
            $table->index(['user_id', 'event']);
        });

        Schema::create('email_campaigns', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('kind', 40);                         // personalized_digest, abandoned_cart...
            $table->string('subject');
            $table->longText('template');
            $table->enum('status', ['draft', 'scheduled', 'sending', 'sent'])->default('draft');
            $table->timestamp('scheduled_for')->nullable();
            $table->timestamps();
        });

        // CMS: legal pages, hero slides, ad slots — everything the Admin edits without code.
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 80)->unique();               // terms-customers, privacy, vendor-agreement
            $table->string('title');
            $table->longText('body');
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('hero_slides', function (Blueprint $table) {
            $table->id();
            $table->string('eyebrow', 120)->nullable();
            $table->string('headline');
            $table->string('subtext')->nullable();
            $table->string('image_path');
            $table->string('cta_label', 60)->nullable();
            $table->string('cta_url')->nullable();
            $table->unsignedSmallInteger('sort')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('ad_slots', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();               // A1, A2, N1 (native)
            $table->string('location', 60);                     // homepage_top, homepage_grid
            $table->boolean('is_active')->default(false);       // dormant until Admin activates
            $table->timestamps();
        });

        // Renamed from 'ad_campaigns' to avoid a table-creation collision: the Growth
        // engine's migration (2026_08_01_000002_add_growth_tables.php) also creates a
        // table named 'ad_campaigns' with an entirely different schema (outbound Meta/
        // Google ad campaigns, not on-site placements). That migration runs second and
        // would fatal-error on 'table already exists'. Confirmed this on-site-placement
        // concept (AdSlot/site_ad_placements) has zero references anywhere else in the
        // app - no controller or service uses it - so renaming rather than deleting
        // preserves it for future use without blocking migrations today.
        Schema::create('site_ad_placements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ad_slot_id')->constrained();
            $table->string('advertiser');
            $table->string('creative_path');
            $table->string('target_url');
            $table->timestamp('starts_at');
            $table->timestamp('ends_at');
            $table->unsignedInteger('impressions')->default(0);
            $table->unsignedInteger('clicks')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->string('key', 80)->primary();               // escrow_hours, vendor_fee_pesewas...
            $table->text('value');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
        Schema::dropIfExists('site_ad_placements');
        Schema::dropIfExists('ad_slots');
        Schema::dropIfExists('hero_slides');
        Schema::dropIfExists('pages');
        Schema::dropIfExists('email_campaigns');
        Schema::dropIfExists('browsing_events');
        Schema::dropIfExists('messages');
        Schema::dropIfExists('conversations');
    }
};
