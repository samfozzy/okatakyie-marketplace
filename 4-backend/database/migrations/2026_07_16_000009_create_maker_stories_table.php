<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // "Stories from the Makers" — short vertical videos (30-60s) of artisans at work.
        // Filmed for TikTok/Reels/Shorts, embedded on the homepage and product pages,
        // each ending with a shop link. The acquisition engine, not an SEO afterthought.
        Schema::create('maker_stories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title', 140);                 // "The Hands of Bonwire"
            $table->string('video_url');                  // hosted mp4 / YouTube / TikTok embed
            $table->string('thumbnail_path')->nullable();
            $table->unsignedSmallInteger('duration_seconds')->default(30);
            $table->unsignedInteger('views')->default(0);
            $table->boolean('is_published')->default(false);
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maker_stories');
    }
};
