
<?php

if (isset($_POST["submit"])) {

    $name = $_POST["name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $password = $_POST["password"];

    if (!preg_match("/^[A-Za-z ]{3,30}$/", $name)) {
        echo "Invalid Name<br>";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid Email<br>";
    }

    if (!preg_match("/^[0-9]{10}$/", $phone)) {
        echo "Invalid Phone Number<br>";
    }

    if (strlen($password) < 8) {
        echo "Password must be 8 characters<br>";
    }

    if (
        preg_match("/^[A-Za-z ]{3,30}$/", $name) &&
        filter_var($email, FILTER_VALIDATE_EMAIL) &&
        preg_match("/^[0-9]{10}$/", $phone) &&
        strlen($password) >= 8
    ) {
        echo "Registration Successful";
    }
}

?>

<html>
<body>

<h2>Registration Form</h2>

<form method="post" action="">

Name:
<input type="text" name="name"><br><br>

Email:
<input type="text" name="email"><br><br>

Phone:
<input type="text" name="phone"><br><br>

Password:
<input type="password" name="password"><br><br>

<input type="submit" name="submit" value="Register">

</form>

</body>
</html>
