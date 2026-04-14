<?php

namespace App\Services;

use Illuminate\Support\Str;

class OrderCodeService
{
    public function makeOrderCode(): string
    {
        return 'ABJ-'.now()->format('Ymd').'-'.strtoupper(Str::random(4));
    }

    public function makePaymentCode(): string
    {
        return 'PAY-'.now()->format('Ymd').'-'.strtoupper(Str::random(4));
    }

    public function makeAccessToken(): string
    {
        return hash('sha256', Str::uuid()->toString().Str::random(20));
    }
}
