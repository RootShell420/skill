
<?php
class Employee {
    public $name = "xxx";
    public $salary = 20000;
}

class SalarySlip extends Employee {
    public function display() {
        echo "Employee Salary Slip<br>";
        echo "Name: " . $this->name . "<br>";
        echo "Basic Salary: " . $this->salary . "<br>";
        echo "Bonus: 2000<br>";
        echo "Total Salary: " . ($this->salary + 2000);
    }
}

$obj = new SalarySlip();
$obj->display();
?>
