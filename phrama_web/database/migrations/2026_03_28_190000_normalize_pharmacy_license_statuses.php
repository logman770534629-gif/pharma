<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::table('pharmacies')
            ->whereIn('license_status', ['active', 'مرخص'])
            ->update(['license_status' => 'active']);

        DB::table('pharmacies')
            ->whereIn('license_status', ['pending', 'قيد المعاملة'])
            ->update(['license_status' => 'pending']);

        DB::table('pharmacies')
            ->whereIn('license_status', ['new', 'جديد'])
            ->update(['license_status' => 'new']);

        DB::table('pharmacies')
            ->whereIn('license_status', ['expired', 'منتهي', 'غير مرخص'])
            ->update(['license_status' => 'expired']);
    }

    public function down(): void
    {
        DB::table('pharmacies')
            ->where('license_status', 'active')
            ->update(['license_status' => 'مرخص']);

        DB::table('pharmacies')
            ->where('license_status', 'pending')
            ->update(['license_status' => 'قيد المعاملة']);

        DB::table('pharmacies')
            ->where('license_status', 'new')
            ->update(['license_status' => 'جديد']);

        DB::table('pharmacies')
            ->where('license_status', 'expired')
            ->update(['license_status' => 'منتهي']);
    }
};
