<?php
// Name: BESS KUUKUA ASEDA BASSAW | ID: 22485193 | Question 4
declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}