<?php

namespace App\Services;


class Base62
{
     protected static string $chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';

    public static function encode(int $num): string
    {
        $base = strlen(self::$chars);
        $result = '';

        while ($num > 0) {
            $result = self::$chars[$num % $base] . $result;
            $num = intdiv($num, $base);
        }

        return $result ?: '0';
    }
     }
