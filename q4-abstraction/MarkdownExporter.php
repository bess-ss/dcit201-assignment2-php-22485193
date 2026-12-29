<?php
// Name: BESS KUUKUA ASEDA BASSAW | ID: 22485193 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $separator = array_fill(0, count($columns), '---');
        return '# ' . $this->title . PHP_EOL . PHP_EOL
            . $this->formatRow($columns) . PHP_EOL
            . $this->formatRow($separator);
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', $row) . ' |';
    }

    protected function formatFooter(int $count): string
    {
        return PHP_EOL . parent::formatFooter($count);
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}