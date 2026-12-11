
<?php
$conn = mysqli_connect("localhost", "root", "");

if (!$conn) {
    die("Connection Failed");
}

$sql = "CREATE DATABASE IF NOT EXISTS college";
mysqli_query($conn, $sql);

mysqli_select_db($conn, "college");

$sql = "CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50),
    age INT
)";

if (mysqli_query($conn, $sql)) {
    echo "Database and Table Created Successfully";
}
?>
