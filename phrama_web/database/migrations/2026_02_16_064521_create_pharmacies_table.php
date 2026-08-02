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
        Schema::create('pharmacies', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // اسم الصيدلية/المخزن
            $table->string('address'); // العنوان
            $table->string('owner_name'); // اسم المالك
            $table->string('owner_phone')->nullable(); // رقم هاتف المالك
            $table->string('owner_qualification')->nullable(); // المؤهل العلمي للمالك
            $table->string('practice_status')->nullable(); // المزاولة (الحالة)

            $table->string('license_status'); // حالة الترخيص
            $table->string('license_number')->nullable(); // رقم الترخيص
            $table->date('issue_date')->nullable(); // تاريخ الإصدار
            $table->date('expiry_date')->nullable(); // تاريخ الانتهاء

            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pharmacies');
    }
};
