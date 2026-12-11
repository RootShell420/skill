
<?php
$conn = mysqli_connect("localhost", "root", "", "college");

if (!$conn) {
    die("Connection failed");
}

if (isset($_POST['search'])) {

    $name = mysqli_real_escape_string($conn, $_POST['name']);

    $sql = "SELECT * FROM students WHERE name LIKE '%$name%'";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {

        while ($row = mysqli_fetch_assoc($result)) {
            echo $row['id'] . " ";
            echo $row['name'] . " ";
            echo $row['age'] . "<br>";
        }

    } else {
        echo "No Records Found";
    }
}
?>

<form method="POST" action="">
    Enter Name:
    <input type="text" name="name">
    <button type="submit" name="search">Search</button>
</form>
