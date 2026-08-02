<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

return new class extends Migration {
    public function up(): void
    {
        // ═══════════════════════════════════════════════════════
        // 1) SoftDeletes + حقول الإلغاء
        // ═══════════════════════════════════════════════════════
        Schema::table('violations', function (Blueprint $table) {
            $table->softDeletes(); // deleted_at
            $table->unsignedBigInteger('cancelled_by')->nullable()->after('closed_at');
            $table->timestamp('cancelled_at')->nullable()->after('cancelled_by');
            $table->text('cancellation_reason')->nullable()->after('cancelled_at');

            $table->foreign('cancelled_by')->references('id')->on('users')->nullOnDelete();
        });

        // ═══════════════════════════════════════════════════════
        // 2) تغيير CASCADE → RESTRICT
        //    يمنع حذف صيدلية أو نوع مخالفة إذا كانت مرتبطة بمخالفات
        // ═══════════════════════════════════════════════════════
        Schema::table('violations', function (Blueprint $table) {
            // حذف المفاتيح القديمة
            $table->dropForeign(['pharmacy_id']);
            $table->dropForeign(['violation_type_id']);

            // إعادة إنشائها بـ RESTRICT
            $table->foreign('pharmacy_id')->references('id')->on('pharmacies')->onDelete('restrict');
            $table->foreign('violation_type_id')->references('id')->on('violation_types')->onDelete('restrict');
        });

        // ═══════════════════════════════════════════════════════
        // 3) إنشاء صلاحيات المخالفات المستقلة
        // ═══════════════════════════════════════════════════════
        $permissions = [
            'view violations',
            'add violations',
            'update violations',
            'cancel violations',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        // منح pharmacist صلاحيتي view + add
        $pharmacistRole = Role::where('name', 'pharmacist')->first();
        if ($pharmacistRole) {
            $pharmacistRole->givePermissionTo(['view violations', 'add violations']);
        }

        // super-admin يحصل تلقائيًا على الكل
        $superAdminRole = Role::where('name', 'super-admin')->first();
        if ($superAdminRole) {
            $superAdminRole->givePermissionTo($permissions);
        }
    }

    public function down(): void
    {
        // إرجاع المفاتيح إلى CASCADE
        Schema::table('violations', function (Blueprint $table) {
            $table->dropForeign(['pharmacy_id']);
            $table->dropForeign(['violation_type_id']);

            $table->foreign('pharmacy_id')->references('id')->on('pharmacies')->onDelete('cascade');
            $table->foreign('violation_type_id')->references('id')->on('violation_types')->onDelete('cascade');
        });

        // حذف أعمدة الإلغاء و SoftDeletes
        Schema::table('violations', function (Blueprint $table) {
            $table->dropForeign(['cancelled_by']);
            $table->dropColumn(['cancelled_by', 'cancelled_at', 'cancellation_reason']);
            $table->dropSoftDeletes();
        });

        // حذف الصلاحيات
        Permission::whereIn('name', [
            'view violations',
            'add violations',
            'update violations',
            'cancel violations',
        ])->delete();
    }
};