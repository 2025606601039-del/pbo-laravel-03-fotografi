<?php

namespace App\Traits;

use Illuminate\Support\Str;

trait FormatsRupiah
{
    public function formatRupiah(int $amount): string
    {
        return 'Rp '.number_format($amount, 0, ',', '.');
    }

    public function generateReferenceCode(string $prefix = 'TRX'): string
    {
        return strtoupper($prefix).'-'.now()->format('Ymd').'-'.Str::upper(Str::random(8));
    }
}
