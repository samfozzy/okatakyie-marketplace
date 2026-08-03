<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('currencies', function (Blueprint $table) {
            $table->string('code', 3)->primary();       // USD, GBP, EUR, CNY (GHS is base)
            $table->string('symbol', 5);
            $table->string('name', 40);
            $table->decimal('rate_per_ghs', 12, 6);      // 1 GHS = X units of this currency
            $table->boolean('is_active')->default(true);
            $table->timestamp('rates_updated_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('currencies');
    }
};
