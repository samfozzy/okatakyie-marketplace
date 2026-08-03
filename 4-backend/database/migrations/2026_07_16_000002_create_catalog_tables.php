<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('name', 120);
            $table->string('slug', 140)->unique();
            $table->text('description')->nullable();            // indexable SEO copy
            $table->string('image_path')->nullable();
            $table->string('glow_color', 7)->default('#D4AF37'); // design-system ring color
            $table->unsignedSmallInteger('sort')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description');
            $table->unsignedInteger('price_pesewas');           // all money in pesewas
            $table->unsignedInteger('compare_at_pesewas')->nullable();
            $table->unsignedInteger('stock')->default(0);
            $table->string('region_of_origin', 60)->nullable(); // signature filter
            $table->boolean('is_handmade')->default(false);
            $table->boolean('price_includes_delivery')->default(false);
            $table->boolean('ships_international')->default(false);
            $table->decimal('weight_kg', 8, 2)->nullable();     // courier rating input
            $table->enum('status', ['draft', 'pending_review', 'active', 'suspended'])->default('draft');
            $table->boolean('is_featured')->default(false);     // homepage curation
            $table->boolean('is_selected')->default(false);     // "Ɔkatakyie Selected" curation badge
            $table->string('seo_title')->nullable();
            $table->string('seo_description')->nullable();
            $table->decimal('rating', 3, 2)->default(0);
            $table->unsignedInteger('sales_count')->default(0);
            $table->timestamps();
            $table->index(['status', 'category_id']);
            $table->fullText(['name', 'description']);          // MySQL full-text search (launch)
        });

        Schema::create('product_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('name', 120);                        // e.g. "Full Cloth (12 yd)"
            $table->json('options')->nullable();                // {size:..., color:...}
            $table->integer('price_delta_pesewas')->default(0); // +/- vs base price
            $table->unsignedInteger('stock')->default(0);
            $table->timestamps();
        });

        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->morphs('reviewable');                       // products or riders
            $table->foreignId('order_id')->nullable();
            $table->unsignedTinyInteger('rating');              // 1..5
            $table->text('body')->nullable();
            $table->json('photo_paths')->nullable();
            $table->boolean('is_approved')->default(true);
            $table->timestamps();
            $table->unique(['user_id', 'reviewable_type', 'reviewable_id', 'order_id'], 'one_review_per_order');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('product_variants');
        Schema::dropIfExists('product_images');
        Schema::dropIfExists('products');
        Schema::dropIfExists('categories');
    }
};
