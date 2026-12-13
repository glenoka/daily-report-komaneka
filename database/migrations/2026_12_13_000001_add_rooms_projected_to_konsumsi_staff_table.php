<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('konsumsi_staff', function (Blueprint $table) {
            $table->unsignedInteger('rooms_projected')->nullable()->after('occ');
        });
    }

    public function down(): void
    {
        Schema::table('konsumsi_staff', function (Blueprint $table) {
            $table->dropColumn('rooms_projected');
        });
    }
};
