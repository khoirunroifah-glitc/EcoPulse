<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('eco_zones', function (Blueprint $table) {
            $table->id();
            $table->string('zone_code', 30)->unique();
            $table->string('district', 100);
            $table->string('location_name', 150);
            $table->enum('facility_type', ['rth_taman', 'tps3r', 'drainase', 'biopori']);
            $table->decimal('green_area_m2', 10, 2)->default(0);
            $table->enum('condition_status', ['baik', 'perlu_perawatan', 'kritis'])->default('baik');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('eco_zones');
    }
};