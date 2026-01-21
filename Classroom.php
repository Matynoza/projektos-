<?php
include_once 'Student.php';

class Classroom
{
    private string $room;
    private int $capacity;
    private array $students;

    public function __construct(string $room, int $capacity)
    {
        $this->room = $room;
        $this->capacity = $capacity;
        $this->students = [];
    }

    public function addStudent(Student $student): void
    {
        if (count($this->students) < $this->capacity) {
            $this->students[] = $student;
        }
    }

    public function listStudents(): void
    {
        echo "Třída {$this->room}:<br>";
        foreach ($this->students as $student) {
            echo $student->getInfo() . "<br>";
        }
    }
}
