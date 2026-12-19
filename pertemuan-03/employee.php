<?php

//inheritance -> pewarisan
// parent class dan child class(subclass)

class Employee {
    //access modifier public 
    var string $name;

    //access modifier protected
    protected int $salary;

    //access modifier private
    private string $employeeId;

    function __construct(string $newName, int $newSalary = 0) {
        $this->name = $newName;
        $this->salary = $newSalary;
    }

    function printName() {
        echo "Employee name is " . $this->name . PHP_EOL;
    }

     

    //encapsulation -> pembatasan akses terhadap property dan method

    public function setEmployeeId(string $newEmployeeId) {
        if(strlen($newEmployeeId) < 5) {
            echo "Employee ID must be at least 5 characters long." . PHP_EOL;
            return;
        }
        $this->employeeId = $newEmployeeId;
    }

    public function getEmployeeId() {
        return $this->employeeId;
    }

    protected function calculateSalary() {
        return $this->salary;
    }  

    public function getPaySlip() {
        return "Salary: " . $this->calculateSalary() . PHP_EOL;
    }

}

class Manager extends Employee {
    function printCard(){
        //$this->printName();
        echo "Manager ID is " . $this->getEmployeeId() . PHP_EOL;
        echo "Manager name is " . $this->name . PHP_EOL;
         //echo "Manager salary is " . $this->calculateSalary() . PHP_EOL;
    }

    //overriding method
    protected function calculateSalary() {
        return $this->salary * 1.2; // Manager gets a 20% bonus
    }
}

class Staff extends Employee {
    function printCard(){
        echo "Staff ID is " . $this->getEmployeeId() . PHP_EOL;
        echo "Staff name is " . $this->name . PHP_EOL;
    }

    //overriding method
    protected function calculateSalary() {
        return $this->salary * 1.1; // Staff gets a 10% bonus
    }
}

$manager = new Manager("John Doe", 15_000_000);
echo $manager->name . PHP_EOL;
$manager->setEmployeeId("M0001");
$manager->printCard();

//polymorphism -> kemampuan suatu object untuk memiliki banyak bentuk

$employee = new Employee("Jane Doe", 10_000_000);

function printEmployeeDetails(Employee $employee) {
    echo "Employee name: " . $employee->name . PHP_EOL;
    echo $employee->getPaySlip();
}

printEmployeeDetails($manager);
printEmployeeDetails($employee);
$staff = new Staff("Alice Smith", 8_000_000);
$staff->setEmployeeId("S0001");
printEmployeeDetails($staff);

//$manager->calculateSalary(); //error karena method calculateSalary() memiliki access modifier protected

