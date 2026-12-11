
<?php

class Shape {
    function area() {
        echo "Area of Shape<br>";
    }
}

class Circle extends Shape {
    function area() {
        echo "Area of Circle<br>";
    }
}

class Rectangle extends Shape {
    function area() {
        echo "Area of Rectangle<br>";
    }
}

$c = new Circle();
$r = new Rectangle();

$c->area();
$r->area();

?>
