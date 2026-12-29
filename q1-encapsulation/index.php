<?php
// Name: Iibimiteeny Blossom aliodi
// Student ID: 22440481
// Question 1
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('22440481', 'Iibimiteeny Blossom aliodi');
echo "Student: {$record->getName()} ({$record->studentId})\n\n";

$tests = [
    ['DCIT 201', 85],
    ['DCIT 203', 72.5],
    ['MATH 223', 58],
    ['DCIT 205', 105], // above 100
    ['DCIT 201', 60],  // duplicate
    ['dcit201', 70],   // bad format
];

foreach ($tests as [$code, $score]) {
    $result = $record->addScore($code, $score) ? 'added' : 'rejected';
    echo "$code ($score): $result\n";
}

echo "\nCourses: {$record->getCourseCount()}\n";
echo "Average: {$record->getAverage()}\n";
echo "DCIT 201 score: {$record->getScore('DCIT 201')}\n";

foreach (['DCIT 201', 'DCIT 203', 'MATH 223', 'STAT 111'] as $code) {
    echo "Grade for $code: {$record->getGrade($code)}\n";
}
echo "\n";

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Empty name: {$e->getMessage()}\n";
}

try {
    print_r($record->scores);
} catch (Error $e) {
    echo "Private access: {$e->getMessage()}\n";
}

try {
    $record->studentId = '12345678';
} catch (Error $e) {
    echo "Readonly change: {$e->getMessage()}\n";
}

try {
    new StudentRecord('123', 'Test');
} catch (InvalidArgumentException $e) {
    echo "Bad ID: {$e->getMessage()}\n";
}
