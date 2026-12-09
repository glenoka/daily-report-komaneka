<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('konsumsi_staff', function (Blueprint $table) {
            $table->decimal('occ', 5, 2)->nullable()->after('report_date');
            $table->unsignedInteger('ea')->nullable()->after('occ');
            $table->unsignedInteger('ed')->nullable()->after('ea');
        });
    }

    public function down(): void
    {
        Schema::table('konsumsi_staff', function (Blueprint $table) {
            $table->dropColumn(['occ', 'ea', 'ed']);
        });
    }
};
