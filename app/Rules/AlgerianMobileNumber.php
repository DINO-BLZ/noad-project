<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class AlgerianMobileNumber implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (self::normalize($value) === null) {
            $fail('Le numéro doit être un mobile algérien valide (05, 06 ou 07, ou indicatif +213/00213).');
        }
    }

    public static function normalize(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $number = preg_replace('/[\s-]+/', '', $value);

        if ($number === null) {
            return null;
        }

        if (preg_match('/^\+213([567][0-9]{8})$/', $number, $matches) === 1
            || preg_match('/^00213([567][0-9]{8})$/', $number, $matches) === 1) {
            return '0'.$matches[1];
        }

        return preg_match('/^0[567][0-9]{8}$/', $number) === 1
            ? $number
            : null;
    }
}
