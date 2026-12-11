
<?php
$students = array(
    array("name" => "Jithu", "age" => 20),
    array("name" => "Arun", "age" => 21),
    array("name" => "Vijay", "age" => 22)
);

echo "<table border='1'>";
echo "<tr><th>Name</th><th>Age</th></tr>";

foreach ($students as $student) {
    echo "<tr>";
    echo "<td>" . $student['name'] . "</td>";
    echo "<td>" . $student['age'] . "</td>";
    echo "</tr>";
}

echo "</table>";
?>
