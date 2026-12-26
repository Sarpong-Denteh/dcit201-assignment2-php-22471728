<?php
declare(strict_types=1);

// Name: DENTEH SARPONG | Student ID: 22471728 | Question: Q1 Encapsulation

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('22471728', '  Ama Mensah  ');

echo "Name: {$record->getName()}\n";
echo 'Valid DCIT 201 score: ' . ($record->addScore('DCIT 201', 82.5) ? 'added' : 'rejected') . "\n";
echo 'Valid MATH 101 score: ' . ($record->addScore('MATH 101', 76.0) ? 'added' : 'rejected') . "\n";
echo 'Above 100 score: ' . ($record->addScore('STAT 101', 101.0) ? 'added' : 'rejected') . "\n";
echo 'Below 0 score: ' . ($record->addScore('ECON 101', -5.0) ? 'added' : 'rejected') . "\n";
echo 'Duplicate course: ' . ($record->addScore('DCIT 201', 90.0) ? 'added' : 'rejected') . "\n";
echo 'Bad course code: ' . ($record->addScore('dcit201', 70.0) ? 'added' : 'rejected') . "\n";
echo "Course count: {$record->getCourseCount()}\n";
echo 'Average: ' . number_format($record->getAverage(), 2) . "\n";
echo "DCIT 201 grade: {$record->getGrade('DCIT 201')}\n";
echo "MATH 101 grade: {$record->getGrade('MATH 101')}\n";
echo "Missing course grade: {$record->getGrade('STAT 101')}\n";

try {
    $record->setName('   ');
} catch (InvalidArgumentException $error) {
    echo "Empty-name test: {$error->getMessage()}\n";
}

try {
    new StudentRecord('123', 'Test Student');
} catch (InvalidArgumentException $error) {
    echo "Invalid student-ID test: {$error->getMessage()}\n";
}

try {
    echo $record->scores;
} catch (Error $error) {
    echo "Private scores test: {$error->getMessage()}\n";
}

try {
    $record->studentId = '99999999';
} catch (Error $error) {
    echo "Readonly studentId test: {$error->getMessage()}\n";
}
