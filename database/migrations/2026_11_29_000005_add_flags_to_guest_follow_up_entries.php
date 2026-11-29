<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('guest_follow_up_entries', function (Blueprint $table) {
            $table->boolean('flag_warning')->default(false)->after('note');
            $table->boolean('flag_danger')->default(false)->after('flag_warning');
        });
    }

    public function down(): void
    {
        Schema::table('guest_follow_up_entries', function (Blueprint $table) {
            $table->dropColumn(['flag_warning', 'flag_danger']);
        });
    }
};
