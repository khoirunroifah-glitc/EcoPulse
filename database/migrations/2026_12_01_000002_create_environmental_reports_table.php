<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('environmental_reports', function (Blueprint $table) {
            $table->id();
            $table->string('report_ticket', 40)->unique();
            $table->foreignId('reporter_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('eco_zone_id')->constrained('eco_zones')->cascadeOnDelete();
            $table->enum('incident_category', ['sampah_liar', 'drainase_tersumbat', 'kerusakan_rth', 'pencemaran_air']);
            $table->enum('severity', ['low', 'medium', 'high', 'critical']);
            $table->text('description');
            $table->decimal('estimated_waste_kg', 8, 2)->default(0);
            $table->string('before_photo_path')->nullable();
            $table->enum('status', ['pending', 'assigned', 'resolved', 'rejected'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('environmental_reports');
    }
};