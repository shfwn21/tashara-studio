<?php

namespace App\Support;

class Money
{
    public static function rp($amount): string
    {
        return 'Rp ' . number_format((float) $amount, 0, ',', '.');
    }
}
