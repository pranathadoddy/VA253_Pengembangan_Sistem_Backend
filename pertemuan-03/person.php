<?php

class Person {
    var string $name;

    function __construct(string $newName) {
        $this->name = $newName;
    }

    function sayHello() {
        echo "Hello, my name is " . $this->name . PHP_EOL;
    }
}

$person = new Person("John Doe");
$person->sayHello();

$person2 = new Person("Jane Doe");
$person2->sayHello();

//echo "name : ". $person->name.PHP_EOL;

//var_dump($person);