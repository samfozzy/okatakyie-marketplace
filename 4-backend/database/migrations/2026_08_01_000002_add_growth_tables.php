<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ad_campaigns', function (Blueprint $t) {
            $t->id();
            $t->string('goal');
            $t->foreignId('product_id')->nullable();
            $t->string('headline')->nullable();
            $t->string('primary_text', 300)->nullable();
            $t->string('description')->nullable();
            $t->string('cta')->default('SHOP_NOW');
            $t->string('image_url')->nullable();
            $t->json('audience')->nullable();
            $t->integer('daily_budget_pesewas')->default(5000);
            $t->json('platforms')->nullable();
            $t->string('status')->default('draft');   // draft→approved→live|partial|paused
            $t->foreignId('approved_by')->nullable()->constrained('users');
            $t->json('results')->nullable();
            $t->timestamp('launched_at')->nullable();
            $t->timestamps();
            $t->index(['status']);
        });

        Schema::create('referrals', function (Blueprint $t) {
            $t->id();
            $t->foreignId('referrer_id')->constrained('users');
            $t->foreignId('referee_id')->constrained('users');
            $t->string('code');
            $t->string('status')->default('pending');   // pending→qualified
            $t->integer('referrer_reward_pesewas')->default(0);
            $t->integer('referee_reward_pesewas')->default(0);
            $t->timestamp('qualified_at')->nullable();
            $t->timestamps();
            $t->unique('referee_id');                    // one referral per new user
            $t->index(['referrer_id','status']);
        });

        Schema::create('store_credits', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained();
            $t->integer('amount_pesewas');
            $t->string('reason');
            $t->integer('balance_after');
            $t->timestamps();
            $t->index('user_id');
        });

        Schema::table('users', function (Blueprint $t) {
            if (!Schema::hasColumn('users','referral_code')) $t->string('referral_code')->nullable()->unique();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('store_credits');
        Schema::dropIfExists('referrals');
        Schema::dropIfExists('ad_campaigns');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('referral_code'));
    }
};
