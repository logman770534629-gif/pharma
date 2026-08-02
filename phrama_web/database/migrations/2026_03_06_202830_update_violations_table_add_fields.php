<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('violations', function (Blueprint $table) {
            $table->string('severity')->default('medium')->after('description'); // خطيرة/متوسطة/بسيطة
            $table->string('status')->default('pending')->after('severity'); // بانتظار إجراء/جاري التنفيذ/مُنفّذة
            $table->text('action_taken')->nullable()->after('status'); // الإجراء المتخذ
            $table->unsignedBigInteger('user_id')->nullable()->after('action_taken'); // من سجّل المخالفة
            $table->timestamp('closed_at')->nullable()->after('user_id'); // تاريخ الإغلاق

            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('pharmacy_id')->references('id')->on('pharmacies')->onDelete('cascade');
            $table->foreign('violation_type_id')->references('id')->on('violation_types')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('violations', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['pharmacy_id']);
            $table->dropForeign(['violation_type_id']);
            $table->dropColumn(['severity', 'status', 'action_taken', 'user_id', 'closed_at']);
        });
    }
};