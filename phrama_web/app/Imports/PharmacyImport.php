<?php

namespace App\Imports;

use App\Models\Pharmacy;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Carbon\Carbon;

class PharmacyImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        // تخطي الصفوف الفارغة
        if (empty($row['name'])) {
            return null;
        }

        return new Pharmacy([
            'name' => $row['name'] ?? null,
            'owner_name' => $row['owner_name'] ?? null,
            'owner_qualification' => $row['owner_qualification'] ?? null,
            'address' => $row['address'] ?? null,
            'license_status' => $row['license_status'] ?? null,
            'license_number' => $row['license_number'] ?? null,
            'issue_date' => $this->parseDate($row['issue_date'] ?? $row['lisense_issued'] ?? $row['license_issued'] ?? null),
            'expiry_date' => $this->parseDate($row['expiry_date'] ?? $row['license_expiry'] ?? null),
            'notes' => $row['notes'] ?? null,
            'owner_phone' => $row['owner_phone'] ?? null,
        ]);
    }

    /**
     * تحويل التاريخ من أي صيغة إلى صيغة مقبولة
     */
    private function parseDate($value)
    {
        if (empty($value)) {
            return null;
        }

        try {
            // إذا كان رقم (Excel serial date)
            if (is_numeric($value)) {
                return Carbon::instance(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value))->format('Y-m-d');
            }

            return Carbon::parse($value)->format('Y-m-d');
        }
        catch (\Exception $e) {
            return null;
        }
    }
}