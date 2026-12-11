
<?php

$fruits = array("Mango", "Apple", "Banana");

echo "Indexed Array<br>";
foreach ($fruits as $f) {
    echo $f . "<br>";
}

$student = array(
    "name" => "Anitha",
    "dept" => "CSE",
    "year" => 2
);

echo "<br>Associative Array<br>";
foreach ($student as $key => $value) {
    echo "$key : $value<br>";
}

$marks = array(
    array(80, 90),
    array(70, 85)
);

echo "<br>Multidimensional Array<br>";

for ($i = 0; $i < 2; $i++) {
    for ($j = 0; $j < 2; $j++) {
        echo $marks[$i][$j] . " ";
    }
    echo "<br>";
}

?>
