<?php
// app/Services/PaystackService.php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class PaystackService
{
    public function initializeTransaction(array $data)
    {
        return Http::withToken(env('PAYSTACK_SECRET_KEY'))
            ->post(env('PAYSTACK_BASE_URL') . '/transaction/initialize', $data)
            ->json();
    }

    public function verifyTransaction(string $reference)
    {
        return Http::withToken(env('PAYSTACK_SECRET_KEY'))
            ->get(env('PAYSTACK_BASE_URL') . '/transaction/verify/' . $reference)
            ->json();
    }
}