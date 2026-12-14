<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table): void {
            $table->timestamp('reminder_attempted_at')->nullable()->after('confirmation_mode');
            $table->timestamp('reminder_sent_at')->nullable()->after('reminder_attempted_at');
            $table->index(['status', 'starts_at', 'reminder_attempted_at'], 'appointments_reminder_scan_index');
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table): void {
            $table->dropIndex('appointments_reminder_scan_index');
            $table->dropColumn(['reminder_attempted_at', 'reminder_sent_at']);
        });
    }
};
