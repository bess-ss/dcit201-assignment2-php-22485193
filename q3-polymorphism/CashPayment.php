<?php
// Name: BESS KUUKUA ASEDA BASSAW | ID: 22485193 | Question 3
declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return 'Cash';
    }

    public function getFee(float $amount): float
    {
        return 0;
    }
}