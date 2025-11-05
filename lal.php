<?php

require_once 'vendor/autoload.php';

use Lena\Zad99\PasswordValidator;

$password = readline("Введите пароль: ");

if (PasswordValidator::validate($password)) {
    echo "Пароль подходит.";
} else {
    echo "Пароль не подходит.";
}
