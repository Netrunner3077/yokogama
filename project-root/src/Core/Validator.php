<?php

declare(strict_types=1);

namespace App\Core;

final class Validator
{
    public static function phone(string $value): bool
    {
        $digits = preg_replace('~\D~', '', $value) ?? '';
        if (strlen($digits) < 10 || strlen($digits) > 15) {
            return false;
        }

        return preg_match('~\A\+?[\d\s\-\(\)]{10,25}\z~u', $value) === 1;
    }

    public static function email(string $value): bool
    {
        return filter_var($value, FILTER_VALIDATE_EMAIL) !== false && mb_strlen($value, 'UTF-8') <= 150;
    }

    public static function time(string $value): bool
    {
        return preg_match('~\A([01]\d|2[0-3]):[0-5]\d\z~', $value) === 1;
    }

    public static function date(string $value): bool
    {
        $date = \DateTimeImmutable::createFromFormat('Y-m-d', $value);

        return $date !== false && $date->format('Y-m-d') === $value;
    }

    public static function length(string $value, int $min, int $max): bool
    {
        $length = mb_strlen(trim($value), 'UTF-8');

        return $length >= $min && $length <= $max;
    }
}
