<?php

class Person
{
    protected string $name;
    protected int $age;

    public function __construct(string $name, int $age)
    {
        $this->name = $name;
        $this->age = $age;
    }

    public function introduce(): string
    {
        return "Jmenuji se {$this->name} a je mi {$this->age} let.";
    }
}
