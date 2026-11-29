<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('daily_reports', function (Blueprint $table) {
            $table->uuid('uid')->nullable()->after('id');
        });

        DB::table('daily_reports')
            ->select('id')
            ->orderBy('id')
            ->chunkById(100, function ($reports) {
                foreach ($reports as $report) {
                    DB::table('daily_reports')
                        ->where('id', $report->id)
                        ->update(['uid' => (string) Str::uuid()]);
                }
            });

        Schema::table('daily_reports', function (Blueprint $table) {
            $table->unique('uid');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('daily_reports', function (Blueprint $table) {
            $table->dropUnique(['uid']);
            $table->dropColumn('uid');
        });
    }
};
