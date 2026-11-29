<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('maintenance_requests', function (Blueprint $table) {
            $table->timestamp('requester_confirmed_at')
                ->nullable()
                ->after('closed_at');

            $table->timestamp('resolution_rejected_at')
                ->nullable()
                ->after('requester_confirmed_at');

            $table->text('resolution_feedback')
                ->nullable()
                ->after('resolution_rejected_at');
        });
    }

    public function down(): void
    {
        Schema::table('maintenance_requests', function (Blueprint $table) {
            $table->dropColumn([
                'requester_confirmed_at',
                'resolution_rejected_at',
                'resolution_feedback',
            ]);
        });
    }
};