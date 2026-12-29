<?php
// Name: BESS KUUKUA ASEDA BASSAW | ID: 22485193 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    if (!is_dir('output')) {
        mkdir('output');
    }
    $path = 'output/' . $basename . '.' . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));
    return $path;
}

$rows = [
    ['ID' => '22575937', 'Name' => 'Temperence Brennan', 'Score' => 85],
    ['ID' => '22496193', 'Name' => 'Seeley Booth', 'Score' => 72],
    ['ID' => '22562288', 'Name' => 'Daniel Hodgins', 'Score' => 64],
];

$exporters = [
    new CsvExporter('Lab Scores', '2026-12-29'),
    new MarkdownExporter('Lab Scores', '2026-12-29'),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . PHP_EOL;
    echo 'Saved to ' . saveReport($exporter, $rows, 'lab-scores') . PHP_EOL . PHP_EOL;
}

try {
    new ReportExporter('Lab Scores', '2026-12-29');
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}