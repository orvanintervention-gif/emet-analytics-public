<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('project_requests', function (Blueprint $table): void {
            $table->longText('assistant_transcript')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('project_requests', function (Blueprint $table): void {
            $table->dropColumn('assistant_transcript');
        });
    }
};
