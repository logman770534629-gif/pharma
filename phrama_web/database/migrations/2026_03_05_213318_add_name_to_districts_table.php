<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('districts', function (Blueprint $table) {
            $table->string('name')->after('id');
        });

        // إضافة district_id لجدول الصيدليات
        if (!Schema::hasColumn('pharmacies', 'district_id')) {
            Schema::table('pharmacies', function (Blueprint $table) {
                $table->unsignedBigInteger('district_id')->nullable()->after('address');
                $table->foreign('district_id')->references('id')->on('districts')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::table('pharmacies', function (Blueprint $table) {
            $table->dropForeign(['district_id']);
            $table->dropColumn('district_id');
        });

        Schema::table('districts', function (Blueprint $table) {
            $table->dropColumn('name');
        });
    }
};