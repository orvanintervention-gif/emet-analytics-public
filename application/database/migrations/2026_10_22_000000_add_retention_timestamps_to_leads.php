<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leads', function (Blueprint $table): void {
            $table->timestamp('last_inbound_contact_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->index(['status', 'last_inbound_contact_at'], 'leads_status_last_inbound_contact_idx');
            $table->index(['status', 'closed_at'], 'leads_status_closed_at_idx');
        });

        DB::table('leads')->whereNull('last_inbound_contact_at')->update([
            'last_inbound_contact_at' => DB::raw('created_at'),
        ]);

        DB::table('leads')->whereIn('status', ['perdu', 'refuse'])->whereNull('closed_at')->update([
            'closed_at' => DB::raw('updated_at'),
        ]);
    }

    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table): void {
            $table->dropIndex('leads_status_last_inbound_contact_idx');
            $table->dropIndex('leads_status_closed_at_idx');
            $table->dropColumn(['last_inbound_contact_at', 'closed_at']);
        });
    }
};
