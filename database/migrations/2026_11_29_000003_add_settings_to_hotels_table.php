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
        Schema::table('hotels', function (Blueprint $table) {
            $table->text('whatsapp_header_template')->nullable()->after('is_active');
            $table->text('whatsapp_footer_template')->nullable()->after('whatsapp_header_template');
            $table->boolean('auto_backup_enabled')->default(false)->after('whatsapp_footer_template');
            $table->string('auto_backup_frequency', 20)->default('daily')->after('auto_backup_enabled');
            $table->string('auto_backup_time', 10)->default('23:00')->after('auto_backup_frequency');
            $table->unsignedInteger('auto_backup_retention')->default(7)->after('auto_backup_time');
            $table->timestamp('last_backup_at')->nullable()->after('auto_backup_retention');
            $table->string('last_backup_file')->nullable()->after('last_backup_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            $table->dropColumn([
                'whatsapp_header_template',
                'whatsapp_footer_template',
                'auto_backup_enabled',
                'auto_backup_frequency',
                'auto_backup_time',
                'auto_backup_retention',
                'last_backup_at',
                'last_backup_file',
            ]);
        });
    }
};
