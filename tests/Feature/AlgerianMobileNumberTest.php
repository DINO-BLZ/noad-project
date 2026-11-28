<?php

namespace Tests\Feature;

use App\Rules\AlgerianMobileNumber;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AlgerianMobileNumberTest extends TestCase
{
    #[DataProvider('validNumbers')]
    public function test_valid_algerian_mobile_numbers_are_normalized(string $input, string $expected): void
    {
        $this->assertSame($expected, AlgerianMobileNumber::normalize($input));
    }

    public static function validNumbers(): array
    {
        return [
            '05 local' => ['0555123456', '0555123456'],
            '06 local' => ['0661234567', '0661234567'],
            '07 local' => ['0771234567', '0771234567'],
            'international plus' => ['+213555123456', '0555123456'],
            'international 00' => ['00213555123456', '0555123456'],
            'spaces and hyphens' => ['0555-12 34 56', '0555123456'],
        ];
    }

    #[DataProvider('invalidNumbers')]
    public function test_invalid_numbers_are_not_normalized(string $input): void
    {
        $this->assertNull(AlgerianMobileNumber::normalize($input));
    }

    public static function invalidNumbers(): array
    {
        return [
            'wrong prefix' => ['0455123456'],
            'too short' => ['055512345'],
            'too long' => ['05551234567'],
            'letters' => ['abc'],
            'empty' => [''],
        ];
    }
}
