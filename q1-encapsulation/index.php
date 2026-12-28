<?php
declare(strict_types=1);

/*
Name: Noah Abalo
Student ID: 22453602
Question 1: Encapsulation - Student Academic Record
*/

require_once 'StudentRecord.php';

echo "===== STUDENT ACADEMIC RECORD =====\n\n";

$student = new StudentRecord("22453602", "Noah Abalo");

echo "Student ID: " . $student->studentId . "\n";
echo "Student Name: " . $student->getName() . "\n\n";

echo "Adding scores:\n";
var_dump($student->addScore("DCIT 201", 85.0));
var_dump($student->addScore("DCIT 202", 78.0));
var_dump($student->addScore("DCIT 203", 69.0));

echo "\nInvalid score above 100:\n";
var_dump($student->addScore("DCIT 204", 105.0));

echo "\nDuplicate course:\n";
var_dump($student->addScore("DCIT 201", 90.0));

echo "\nInvalid course code:\n";
var_dump($student->addScore("dcit201", 80.0));

echo "\nCourse Count: " . $student->getCourseCount() . "\n";
echo "Average Score: " . $student->getAverage() . "\n";

echo "\nGrades:\n";
echo "DCIT 201: " . $student->getGrade("DCIT 201") . "\n";
echo "DCIT 202: " . $student->getGrade("DCIT 202") . "\n";
echo "DCIT 203: " . $student->getGrade("DCIT 203") . "\n";
echo "DCIT 204: " . $student->getGrade("DCIT 204") . "\n";

echo "\nTesting empty name:\n";
try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Caught exception: " . $e->getMessage() . "\n";
}
echo "\nTesting private scores:\n";
try {
    var_dump($student->scores);
} catch (Error $e) {
    echo "Caught error: " . $e->getMessage() . "\n";
}
echo "\nTesting readonly student ID:\n";
try {
    $student->studentId = "12345678";
} catch (Error $e) {
    echo "Caught error: " . $e->getMessage() . "\n";
}
echo "\nTesting invalid student ID:\n";
try {
    $invalidStudent = new StudentRecord("1234", "Test Student");
} catch (InvalidArgumentException $e) {
    echo "Caught exception: " . $e->getMessage() . "\n";
}
