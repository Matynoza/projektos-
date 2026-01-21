<?php
include_once 'Classroom.php';

$student1 = new Student("Jan", 16, "1.A");
$student2 = new Student("Petra", 17, "1.A");

$student1->attend();
$student2->attend();

$classroom = new Classroom("1.A", 30);

$classroom->addStudent($student1);
$classroom->addStudent($student2);

$classroom->listStudents();
