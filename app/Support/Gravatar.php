<?php

namespace App\Support;

class Gravatar
{
    public static function get(?string $email = '', string $config = 'default'): string
    {
        $hash = md5(strtolower(trim((string) $email)));

        return "https://www.gravatar.com/avatar/{$hash}?s=80&d=mm&r=g";
    }
}
