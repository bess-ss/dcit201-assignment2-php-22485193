<?php
//Name: BESS KUUKUA ASEDA BASSAW | ID: 22485193 | Question 1
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

function show(string $label, bool $result): void
{
    echo $label . ': ' . ($result ? 'true' : 'false') . PHP_EOL;
}

$record = new StudentRecord('22376493', '  Lauren Bastian  ');
echo 'Name: ' . $record->getName() . PHP_EOL;
echo 'Average with no scores: ' . $record->getAverageScore() . PHP_EOL;

show('Add DCIT 201', $record->addScore('DCIT 201', 85));
show('Add DCIT 203', $record->addScore('DCIT 203', 72));
show('Add MATH 223', $record->addScore('MATH 223', 64));
show('Score above 100', $record->addScore('DCIT 207', 101));
show('Score below 0', $record->addScore('DCIT 207', -1));
show('Duplicate course', $record->addScore('DCIT 201', 90));
show('Bad course code', $record->addScore('dcit201', 60));

echo 'DCIT 201 score: ' . $record->getScore('DCIT 201') . PHP_EOL;
echo 'Courses: ' . $record->getScoreCount() . PHP_EOL;
echo 'Average: ' . $record->getAverageScore() . PHP_EOL;

foreach (['DCIT 201', 'DCIT 203', 'MATH 223', 'CBAS 210'] as $code) {
    echo "$code grade: " . $record->getGrade($code) . PHP_EOL;
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}

try {
    new StudentRecord('123', 'Kofi');
} catch (InvalidArgumentException $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}

try {
    echo $record->scores['DCIT 201'];
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}

try {
    $record->studentId = '11111111';
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
