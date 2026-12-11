
<?php
$products = array(
    (object)array("name" => "Laptop", "price" => 50000),
    (object)array("name" => "Mobile", "price" => 20000),
    (object)array("name" => "Tablet", "price" => 15000)
);

echo "Product Catalog<br><br>";

foreach ($products as $p) {
    echo "Product: " . $p->name . "<br>";
    echo "Price: " . $p->price . "<br><br>";
}
?>
