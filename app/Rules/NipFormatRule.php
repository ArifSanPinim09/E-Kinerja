<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class NipFormatRule implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // NIP format: YYYYMMDD + 6 digits (total 14 digits)
        if (!preg_match('/^\d{8}\d{6}$/', $value)) {
            $fail('Format NIP tidak valid. NIP harus terdiri dari 14 digit (YYYYMMDD + 6 digit).');
            return;
        }

        // Extract date parts
        $year = substr($value, 0, 4);
        $month = substr($value, 4, 2);
        $day = substr($value, 6, 2);

        // Validate date
        if (!checkdate((int)$month, (int)$day, (int)$year)) {
            $fail('Format NIP tidak valid. Tanggal lahir dalam NIP tidak valid.');
        }
    }
}
