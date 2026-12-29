<?php
// Name: BESS KUUKUA ASEDA BASSAW | ID: 22485193 | Question 3
declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}