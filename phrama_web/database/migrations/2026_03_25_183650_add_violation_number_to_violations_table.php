<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('violations', function (Blueprint $table) {
            $table->string('violation_number', 20)->nullable()->after('id');
        });

        // Populate existing records with VIO-YYYY-XXXX format
        $violations = \Illuminate\Support\Facades\DB::table('violations')->orderBy('created_at', 'asc')->get();
        $yearCounters = [];

        foreach ($violations as $violation) {
            $year = \Carbon\Carbon::parse($violation->created_at)->format('Y');
            if (!isset($yearCounters[$year])) {
                $yearCounters[$year] = 1;
            }

            $number = sprintf("VIO-%s-%04d", $year, $yearCounters[$year]);
            \Illuminate\Support\Facades\DB::table('violations')->where('id', $violation->id)->update(['violation_number' => $number]);

            $yearCounters[$year]++;
        }

        // Make it unique after populating (so we don't violate constraint during creation)
        Schema::table('violations', function (Blueprint $table) {
            $table->unique('violation_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('violations', function (Blueprint $table) {
            $table->dropUnique(['violation_number']);
            $table->dropColumn('violation_number');
        });
    }
};