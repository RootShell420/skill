
<html>
<body>

<h2>Student Form</h2>

<form method="get" action="">
    Name:
    <input type="text" name="name">

    <br><br>

    Course:
    <input type="text" name="course">

    <br><br>

    <input type="submit" value="Submit">
</form>

<?php

if (isset($_GET["name"])) {

    $name = $_GET["name"];
    $course = $_GET["course"];

    echo "Name = " . $name . "<br>";
    echo "Course = " . $course;

}

?>

</body>
</html>
