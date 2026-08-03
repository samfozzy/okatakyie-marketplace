<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Inter-city legs travel on consolidated routes (van/bus corridors), not per-km
        // rider pricing — a 250 km Kumasi->Accra parcel at moto rates would cost GH₵510.
        // Riders handle the same-city first/last mile; corridors use these flat rates.
        Schema::create('intercity_rates', function (Blueprint $table) {
            $table->id();
            $table->string('origin_city', 60);
            $table->string('destination_city', 60);
            $table->unsignedInteger('small_pesewas');    // parcel
            $table->unsignedInteger('large_pesewas');    // large box
            $table->unsignedInteger('bulky_pesewas');    // furniture-class
            $table->unsignedTinyInteger('eta_days_min')->default(1);
            $table->unsignedTinyInteger('eta_days_max')->default(3);
            $table->unsignedInteger('local_leg_pesewas')->default(1200);       // door service per end (parcel)
            $table->unsignedInteger('local_leg_bulky_pesewas')->default(2500); // bulky needs pickup/truck legs
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(['origin_city', 'destination_city']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('intercity_rates');
    }
};
