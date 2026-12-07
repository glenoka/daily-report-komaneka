<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('konsumsi_staff', function (Blueprint $table) {
            $table->date('report_date')->nullable()->after('hotel_id');
            $table->index('hotel_id');
        });

        DB::table('konsumsi_staff')
            ->whereNull('report_date')
            ->update(['report_date' => now()->toDateString()]);

        Schema::table('konsumsi_staff', function (Blueprint $table) {
            $table->dropUnique(['hotel_id']);
            $table->date('report_date')->nullable(false)->change();
            $table->unique(['hotel_id', 'report_date']);
        });
    }

    public function down(): void
    {
        Schema::table('konsumsi_staff', function (Blueprint $table) {
            $table->dropUnique(['hotel_id', 'report_date']);
            $table->unique('hotel_id');
            $table->dropIndex(['hotel_id']);
            $table->dropColumn('report_date');
        });
    }
};
