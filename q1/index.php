<?php

declare(strict_types=1);

namespace JetBrains\PhpStorm;

require_once __DIR__ . '/studentrecord.php';

$record = new StudentRecord('22471301', '  Daphne Etornam Konglo  ');

echo "Student: {$record->getName()} ({$record->studentid})\n";

// Valid scores
echo 'Add DCIT 201 (84.5): ' . ($record->addscore('DCIT 201', 84.5) ? 'true' : 'false') . "\n";
echo 'Add DCIT 207 (76.0): ' . ($record->addscore('DCIT 207', 76.0) ? 'true' : 'false') . "\n";
echo 'Add UGRC 150 (62.0): ' . ($record->addscore('UGRC 150', 62.0) ? 'true' : 'false') . "\n";

// Invalid / rejected additions
echo 'Reject > 100 (105.0): ' . ($record->addscore('STAT 221', 105.0) ? 'true' : 'false') . "\n";
echo 'Reject duplicate (DCIT 201): ' . ($record->addscore('DCIT 201', 90.0) ? 'true' : 'false') . "\n";
echo 'Reject bad format (DCIT201): ' . ($record->addscore('DCIT201', 80.0) ? 'true' : 'false') . "\n";

echo "Courses recorded: {$record->getcoursecount()}\n";
echo 'Average: ' . number_format($record->getaverage(), 2) . "\n";
echo 'Grade DCIT 201: ' . $record->getgrade('DCIT 201') . "\n";
echo 'Grade DCIT 207: ' . $record->getgrade('DCIT 207') . "\n";
echo 'Grade MATH 223 (missing): ' . $record->getgrade('MATH 223') . "\n";

try {
    $record->setName('   ');
} catch (Throwable $e) {
    echo 'Caught empty name: ' . $e->getMessage() . "\n";
}


try {
    $record->scores;
} catch (Throwable $e) {
    echo 'Caught private $scores access: ' . $e->getMessage() . "\n";
}

try {
    $record->studentid = '99999999';
} catch (Throwable $e) {
    echo 'Caught readonly $studentId write: ' . $e->getMessage() . "\n";
}