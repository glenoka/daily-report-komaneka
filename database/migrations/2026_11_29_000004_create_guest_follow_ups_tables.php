<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guest_follow_ups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->constrained()->cascadeOnDelete();
            $table->date('follow_up_date');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['hotel_id', 'follow_up_date']);
        });

        Schema::create('guest_follow_up_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guest_follow_up_id')->constrained()->cascadeOnDelete();
            $table->string('room_number', 20);
            $table->text('note')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['guest_follow_up_id', 'room_number']);
        });

        Schema::create('guest_follow_up_special_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guest_follow_up_id')->constrained()->cascadeOnDelete();
            $table->text('content')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('guest_follow_up_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guest_follow_up_id')->constrained()->cascadeOnDelete();
            $table->string('commit_hash', 12)->index();
            $table->string('target_type', 20); // 'room' | 'special_note'
            $table->string('target_label', 50);
            $table->unsignedBigInteger('target_id')->nullable();
            $table->text('old_value')->nullable();
            $table->text('new_value')->nullable();
            $table->string('action', 20)->default('updated'); // 'updated' | 'added' | 'deleted' | 'reverted'
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('user_name', 100);
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guest_follow_up_histories');
        Schema::dropIfExists('guest_follow_up_special_notes');
        Schema::dropIfExists('guest_follow_up_entries');
        Schema::dropIfExists('guest_follow_ups');
    }
};
