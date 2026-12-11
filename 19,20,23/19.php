<?php
class Student {

    public $name;
    public $age;

    function display() {
        echo "Name: " . $this->name . "<br>";
        echo "Age: " . $this->age;
    }
}

// Create object
$s1 = new Student();

// Assign values
$s1->name = "Arun";
$s1->age = 20;

// Call method
$s1->display();
?>
