
<?php
$conn = mysqli_connect("localhost", "root", "", "college");

if (!$conn) {
    die("Connection Failed");
}

$sql = "SELECT * FROM students";
$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {
    echo $row['id'] . " ";
    echo $row['name'] . " ";
    echo $row['age'] . "<br>";
}
?>
