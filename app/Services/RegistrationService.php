<?php

namespace App\Services;

class RegistrationService
{
    /**
     * Generate unique registration number
     * Format: REG-YYYY-0001
     */
    public function generateRegistrationNumber(): string
    {
        $year = now()->year;
        $prefix = "REG-{$year}-";
        
        // Get latest registration number for this year
        $latestNumber = \DB::table('applicant_profiles')
            ->where('registration_number', 'like', "{$prefix}%")
            ->orderByRaw('CAST(SUBSTRING(registration_number, LENGTH(?) + 1) AS UNSIGNED) DESC', [$prefix])
            ->value('registration_number');
        
        if ($latestNumber) {
            $number = (int) substr($latestNumber, strlen($prefix));
            $newNumber = $number + 1;
        } else {
            $newNumber = 1;
        }
        
        return $prefix . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }
}