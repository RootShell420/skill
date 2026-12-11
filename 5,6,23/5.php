
<?php
$day = 3;

switch ($day) {
case 1: echo "Monday"; break;
case 2: echo "Tuesday"; break;
case 3: echo "Wednesday"; break;
case 4: echo "Thursday"; break;
case 5: echo "Friday"; break;
case 6: echo "Saturday"; break;
case 7: echo "Sunday"; break;
default: echo "Invalid Day";
}

echo "<br>";

$a = 12;
$b = 4;
$op = "*";

switch ($op) {
 case "+": $result = $a + $b; break;
 case "-": $result = $a - $b; break;
 case "*": $result = $a * $b; break;
 case "/": $result = $a / $b; break;
 default: $result = "Invalid Operator";
}

echo "Result = $result";
?>
