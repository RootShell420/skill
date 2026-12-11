
<?php
$a = array(
    array(1, 2),
    array(3, 4)
);

$b = array(
    array(5, 6),
    array(7, 8)
);

for ($i = 0; $i < 2; $i++) {
    for ($j = 0; $j < 2; $j++) {
        $c[$i][$j] = $a[$i][$j] + $b[$i][$j];
    }
}

echo "Addition of Matrices:<br>";

for ($i = 0; $i < 2; $i++) {
    for ($j = 0; $j < 2; $j++) {
        echo $c[$i][$j] . " ";
    }
    echo "<br>";
}
?>
