
<?php
$numbers = array(40, 10, 30, 20, 50);

sort($numbers);

echo "Ascending Order:<br>";

foreach ($numbers as $n) {
    echo $n . " ";
}

rsort($numbers);

echo "<br>Descending Order:<br>";

foreach ($numbers as $n) {
    echo $n . " ";
}
?>
