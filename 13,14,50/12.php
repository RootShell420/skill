
<html>
<body>

<h2>Student Details</h2>

<form method="post" action="">

Name:
<input type="text" name="name">
<br><br>

Email:
<input type="text" name="email">
<br><br>

Gender:
<input type="radio" name="gender" value="Male"> Male
<input type="radio" name="gender" value="Female"> Female
<br><br>

<input type="submit" name="submit" value="Submit">

</form>

<?php

if(isset($_POST["submit"])) {

    $name = $_POST["name"];
    $email = $_POST["email"];
    $gender = $_POST["gender"];

    echo "<h3>Student Details</h3>";

    echo "Name = " . $name . "<br>";
    echo "Email = " . $email . "<br>";
    echo "Gender = " . $gender;

}

?>

</body>
</html>
