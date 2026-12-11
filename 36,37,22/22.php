
<?php
// Connect to MySQL
$conn = mysqli_connect("localhost", "root", "");

if (!$conn) {
    die("Connection failed");
}

// Create Database
$sql = "CREATE DATABASE IF NOT EXISTS college";
mysqli_query($conn, $sql);

// Select Database
mysqli_select_db($conn, "college");

// Create Table
$sql = "CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50),
    age INT
)";
mysqli_query($conn, $sql);

// Insert Record
$sql = "INSERT INTO students (name, age)
        VALUES ('Jithu', 20)";

if (mysqli_query($conn, $sql)) {
    echo "Database Created Successfully<br>";
    echo "Table Created Successfully<br>";
    echo "Record Inserted Successfully";
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
