<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Inventory fields the forecaster reads (your own shops hold stock)
        Schema::table('products', function (Blueprint $t) {
            if (!Schema::hasColumn('products','stock_on_hand'))    $t->integer('stock_on_hand')->default(0);
            if (!Schema::hasColumn('products','reorder_lead_days')) $t->integer('reorder_lead_days')->nullable();
        });

        // Live traffic log — becomes the training set for the learned intent model
        Schema::create('intent_logs', function (Blueprint $t) {
            $t->id();
            $t->string('message', 500);
            $t->string('intent', 40);
            $t->decimal('confidence', 4, 2);
            $t->string('handled_by', 12);
            $t->string('corrected_intent', 40)->nullable();  // human can relabel → gold labels
            $t->timestamp('created_at')->nullable();
            $t->index(['intent','created_at']);
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('intent_logs');
        Schema::table('products', fn (Blueprint $t) => $t->dropColumn(['stock_on_hand','reorder_lead_days']));
    }
};
