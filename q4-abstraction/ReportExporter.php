<?php
// Name: BESS KUUKUA ASEDA BASSAW | ID: 22485193 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/TimeStampable.php';

abstract class ReportExporter implements Exportable
{
    use TimeStampable;

    public function __construct(protected string $title, protected string $date)
    {
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return $count . ' records. ' . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        $output = $this->formatHeader(array_keys($rows[0])) . PHP_EOL;
        foreach ($rows as $row) {
            $output .= $this->formatRow($row) . PHP_EOL;
    }
    return $output . $this->formatFooter(count($rows)) . PHP_EOL;
    }
}