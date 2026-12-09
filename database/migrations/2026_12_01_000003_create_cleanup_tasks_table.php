<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cleanup_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->unique()->constrained('environmental_reports')->cascadeOnDelete();
            $table->foreignId('officer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('assigned_by')->constrained('users')->cascadeOnDelete();
            $table->dateTime('sla_deadline');
            $table->decimal('allocated_budget', 12, 2)->default(0);
            $table->text('equipment_notes')->nullable();
            $table->enum('task_status', ['scheduled', 'on_site', 'completed'])->default('scheduled');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cleanup_tasks');
    }
};