<?php
include_once 'Person.php';

class Student extends Person
{
    private string $className;
    private bool $present;

    public function __construct(string $name, int $age, string $className)
    {
        parent::__construct($name, $age);
        $this->className = $className;
        $this->present = false;
    }

    public function attend(): void
    {
        $this->present = true;
    }

    public function getInfo(): string
    {
        $status = $this->present ? "přítomen" : "nepřítomen";
        return "{$this->name} ({$this->className}) je {$status}.";
    }
}
