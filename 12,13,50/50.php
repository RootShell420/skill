
<?php
$conn = mysqli_connect("localhost", "root", "", "college");

if (!$conn) {
    die("Connection Failed");
}

$limit = 2;
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$start = ($page - 1) * $limit;

$sql = "SELECT * FROM students LIMIT $start, $limit";
$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {
    echo $row['id'] . " ";
    echo $row['name'] . " ";
    echo $row['age'] . "<br>";
}

echo "<a href='?page=1'>Page 1</a> ";
echo "<a href='?page=2'>Page 2</a>";
?>
