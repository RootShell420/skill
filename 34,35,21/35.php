
<?php
$a = array(10, 20, 30);
$b = array(40, 50, 60);

// Merge two arrays
$merge = array_merge($a, $b);

echo "Merged Array:<br>";

print_r($merge);

// Split array into smaller arrays
$split = array_chunk($merge, 2);

echo "<br>Split Array:<br>";

print_r($split);
?>
