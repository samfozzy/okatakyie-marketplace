<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Nightly-built recommendation pairs: "customers also bought" + similar items.
        Schema::create('product_recommendations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('recommended_id')->constrained('products')->cascadeOnDelete();
            $table->string('kind', 30);                 // co_purchase | similar | trending_category
            $table->unsignedInteger('score')->default(0);
            $table->timestamps();
            $table->unique(['product_id', 'recommended_id', 'kind']);
            $table->index(['product_id', 'score']);
        });

        Schema::create('wishlists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['user_id', 'product_id']);
        });

        // Every marketing email logged: cadence caps, opens/clicks, and proof of consent.
        Schema::create('email_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('kind', 40);                 // medaase, digest, abandoned_cart, confirm_reminder...
            $table->string('subject');
            $table->timestamp('sent_at');
            $table->timestamp('opened_at')->nullable();
            $table->timestamp('clicked_at')->nullable();
            $table->index(['user_id', 'kind', 'sent_at']);
        });

        Schema::create('marketing_preferences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete()->unique();
            $table->boolean('digest_enabled')->default(true);
            $table->enum('digest_cadence', ['weekly', 'biweekly'])->default('weekly');
            $table->boolean('abandoned_cart_enabled')->default(true);
            $table->timestamp('unsubscribed_all_at')->nullable(); // one-click unsubscribe (RFC 8058)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('marketing_preferences');
        Schema::dropIfExists('email_logs');
        Schema::dropIfExists('wishlists');
        Schema::dropIfExists('product_recommendations');
    }
};
