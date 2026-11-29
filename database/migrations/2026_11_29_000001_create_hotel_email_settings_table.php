<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hotel_email_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->unique()->constrained()->cascadeOnDelete();
            $table->boolean('is_enabled')->default(false);
            $table->boolean('auto_send_on_publish')->default(true);
            $table->string('smtp_host')->default('smtp.office365.com');
            $table->unsignedInteger('smtp_port')->default(587);
            $table->string('smtp_encryption', 16)->default('tls');
            $table->string('smtp_username')->nullable();
            $table->text('smtp_password')->nullable();
            $table->string('from_name')->nullable();
            $table->string('from_address')->nullable();
            $table->text('to_recipients')->nullable();
            $table->text('cc_recipients')->nullable();
            $table->string('subject_template')->default('Daily Report - {hotel_name} - {report_date}');
            $table->timestamps();
        });

        Schema::table('daily_reports', function (Blueprint $table) {
            $table->timestamp('email_sent_at')->nullable()->after('completed_at');
            $table->text('email_sent_to')->nullable()->after('email_sent_at');
        });
    }

    public function down(): void
    {
        Schema::table('daily_reports', function (Blueprint $table) {
            $table->dropColumn(['email_sent_at', 'email_sent_to']);
        });

        Schema::dropIfExists('hotel_email_settings');
    }
};
