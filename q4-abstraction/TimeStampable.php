<?php
// Name: BESS KUUKUA ASEDA BASSAW | ID: 22485193 | Question 4
declare(strict_types=1);

trait TimeStampable
{
    public function stamp(string $date): string
    {
        return 'Generated on' . $date;
    }    

}
