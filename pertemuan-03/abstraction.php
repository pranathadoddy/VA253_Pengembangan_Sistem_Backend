<?php

// Abstract class

abstract class Shape {
    abstract public function area();
}

class Rectangle extends Shape {
    private float $width;
    private float $height;

    public function __construct(float $width, float $height) {
        $this->width = $width;
        $this->height = $height;
    }

    public function area() {
        return $this->width * $this->height;
    }
}

class Circle extends Shape {
    private float $radius;

    public function __construct(float $radius) {
        $this->radius = $radius;
    }

    public function area() {
        return pi() * pow($this->radius, 2);
    }
}

class Triangle extends Shape {
    private float $base;
    private float $height;

    public function __construct(float $base, float $height) {
        $this->base = $base;
        $this->height = $height;
    }

    public function area() {
        return 0.5 * $this->base * $this->height;
    }
}

class ShapePrinter {
    public function printArea(Shape $shape) {
        echo "Area: " . $shape->area() . PHP_EOL;
    }
}


$rectangle = new Rectangle(5, 10);
$circle = new Circle(5);
$triangle = new Triangle(5, 10);

$printer = new ShapePrinter();
$printer->printArea($rectangle);
$printer->printArea($circle);
$printer->printArea($triangle);