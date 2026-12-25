<?php

namespace App\Support;

class Text
{
    /**
     * @return array<int, string>
     */
    public static function lines(?string $value): array
    {
        if ($value === null || trim($value) === '') {
            return [];
        }

        $lines = preg_split('/\R+/', trim($value)) ?: [];

        return array_values(array_filter(array_map('trim', $lines), fn (string $line) => $line !== ''));
    }

    /**
     * @return array<int, string>|null
     */
    public static function optionalLines(?string $value): ?array
    {
        $lines = self::lines($value);

        return $lines === [] ? null : $lines;
    }
}
