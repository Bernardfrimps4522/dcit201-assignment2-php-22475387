<?php
declare(strict_types=1);
// Name: Bernard Owusu Frimpong | Student ID: 22475387 | Question 1

require __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('10912345', '  Ama Mensah  ');
echo "Student: {$record->getName()} ({$record->studentId})\n";
echo "Average with no scores: {$record->getAverage()}\n\n";

$tests = [
    ['DCIT 201', 85], ['DCIT 203', 72.5], ['MATH 223', 64],
    ['DCIT 205', 105], ['DCIT 205', -1], ['DCIT 201', 90], ['dcit201', 50],
];
foreach ($tests as [$code, $score]) {
    $result = $record->addScore($code, $score) ? 'added' : 'rejected';
    echo "addScore('$code', $score): $result\n";
}

echo "\nCourses: {$record->getCourseCount()}\n";
echo "DCIT 201 score: {$record->getScore('DCIT 201')}\n";
echo "Average: {$record->getAverage()}\n";
foreach (['DCIT 201', 'DCIT 203', 'MATH 223', 'STAT 111'] as $code) {
    echo "Grade for $code: {$record->getGrade($code)}\n";
}
echo "\n";

$record->setName('  Ama K. Mensah ');
echo "New name: {$record->getName()}\n";

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Caught: {$e->getMessage()}\n";
}

try {
    new StudentRecord('1234', 'Kofi');
} catch (InvalidArgumentException $e) {
    echo "Caught: {$e->getMessage()}\n";
}

try {
    echo count($record->scores);
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}

try {
    $record->studentId = '00000000';
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}
