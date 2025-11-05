<?php

use Lena\Zad99\PasswordValidator;
use PHPUnit\Framework\TestCase;

class PasswordValidatorTest extends TestCase
{
    public function validate(bool $expected, string $password): void
    {
        $this->assertEquals($expected, PasswordValidator::validate($password));
    }

    public function passportmenu(): array
    {
        return [
            ['Pasword0', true],
            ['12345678', false],
            ['Lordd 521', false],
            ['Llltoppgg1', true],
            ['MyXaDgan', false],
            ['ProhoroV1989', true],
        ];
    }
}
