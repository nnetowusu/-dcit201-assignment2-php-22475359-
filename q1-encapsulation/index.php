<?php
// Nana-Nhyira Ennepa Owusu(22475359)
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

echo "--- 1. Creating Record & Adding Scores ---\n";
$record = new StudentRecord('12345678', '  Ama Mensah  ');
echo "Student: {$record->getName()} (ID: {$record->studentId})\n";

$results = [
    'valid DCIT 201 (84.5)'      => $record->addScore('DCIT 201', 84.5),
    'valid MATH 101 (72.0)'      => $record->addScore('MATH 101', 72.0),
    'valid STAT 102 (58.4)'      => $record->addScore('STAT 102', 58.4),
    'score > 100 (105.0)'        => $record->addScore('CSIT 203', 105.0),
    'duplicate DCIT 201 (90.0)'  => $record->addScore('DCIT 201', 90.0),
    'bad format (dcit201)'       => $record->addScore('dcit201', 80.0),
    'bad format (DCIT-201)'      => $record->addScore('DCIT-201', 80.0),
];

foreach ($results as $label => $added) {
    echo sprintf("  %-28s => %s\n", $label, $added ? 'accepted' : 'rejected');
}

echo "\n--- 2. Average & Grades ---\n";
echo "Courses recorded: " . $record->getCourseCount() . "\n";
echo "Average score: " . number_format($record->getAverage(), 2) . "\n";

foreach (['DCIT 201', 'MATH 101', 'STAT 102', 'CSIT 203'] as $course) {
    $score = $record->getScore($course);
    $grade = $record->getGrade($course);
    $scoreText = $score === null ? 'none' : number_format($score, 1);
    echo "  {$course}: score={$scoreText}, grade={$grade}\n";
}

echo "\n--- 3. Encapsulation & Validation Checks ---\n";

try {
    $record->setName('   ');
    echo "  ERROR: Empty name was accepted.\n";
} catch (\InvalidArgumentException $e) {
    echo "  Caught empty name: " . $e->getMessage() . "\n";
}

try {
    $prop = 'scores';
    $record->$prop;
    echo "  ERROR: \$scores was accessible.\n";
} catch (\Error $e) {
    echo "  Caught private \$scores access: " . $e->getMessage() . "\n";
}

try {
    $record->studentId = '87654321';
    echo "  ERROR: \$studentId was modified.\n";
} catch (\Error $e) {
    echo "  Caught readonly \$studentId mutation: " . $e->getMessage() . "\n";
}

