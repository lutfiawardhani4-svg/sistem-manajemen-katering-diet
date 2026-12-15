<?php

namespace App\Traits;

trait FormatsRupiah
{
    public static function rupiah(int|float $amount): string
    {
        return 'Rp'.number_format($amount, 0, ',', '.');
    }
}
