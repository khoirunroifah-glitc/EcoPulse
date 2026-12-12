<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('restoration_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('task_id')->unique()->constrained('cleanup_tasks')->cascadeOnDelete();
            $table->foreignId('verified_by')->constrained('users')->cascadeOnDelete();
            $table->dateTime('completed_at');
            $table->decimal('actual_waste_collected_kg', 8, 2);
            $table->decimal('restored_area_m2', 10, 2);
            $table->decimal('actual_cost', 12, 2);
            $table->boolean('is_sla_met')->default(false);
            $table->string('after_photo_path')->nullable();
            $table->text('verification_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('restoration_logs');
    }
};
