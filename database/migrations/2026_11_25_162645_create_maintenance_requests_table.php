<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_requests', function (Blueprint $table) {
            $table->id();

            // Request ownership
            $table->foreignId('property_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('requester_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Request details
            $table->string('title');
            $table->text('description');

            // Classification
            $table->enum('priority', ['urgent', 'high', 'medium', 'low'])
                ->default('medium');

            $table->enum('status', [
                'open',
                'in_progress',
                'resolved',
                'closed'
            ])->default('open');

            // First-response tracking
            $table->timestamp('first_response_at')->nullable();

            // Resolution tracking
            $table->timestamp('resolved_at')->nullable();

            $table->timestamps();

            // Improve common dashboard queries
            $table->index(['property_id', 'status']);
            $table->index(['requester_id', 'created_at']);
            $table->index(['priority', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_requests');
    }
};