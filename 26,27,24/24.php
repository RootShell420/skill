
<?php
$conn = mysqli_connect("localhost", "root", "", "college");

if (!$conn) {
    die("Connection Failed");
}

// Update Record
$sql = "UPDATE students SET age=22 WHERE id=1";
mysqli_query($conn, $sql);
echo "Record Updated Successfully<br>";

// Delete Record
$sql = "DELETE FROM students WHERE id=2";
mysqli_query($conn, $sql);
echo "Record Deleted Successfully";
?>
