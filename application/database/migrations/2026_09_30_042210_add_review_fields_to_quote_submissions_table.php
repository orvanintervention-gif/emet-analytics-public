<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('quote_submissions', function (Blueprint $table): void {
            $table->date('quote_date')->nullable();
            $table->timestamp('transmission_authorized_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quote_submissions', function (Blueprint $table): void {
            $table->dropColumn(['quote_date', 'transmission_authorized_at']);
        });
    }
};
