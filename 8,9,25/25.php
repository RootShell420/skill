
<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "college");

if (!$conn) {
    die("Connection Failed");
}

if (isset($_POST['register'])) {
    $u = $_POST['username'];
    $p = $_POST['password'];

    $sql = "INSERT INTO users (username, password)
            VALUES ('$u', '$p')";

    mysqli_query($conn, $sql);
    echo "Registration Successful<br>";
}

if (isset($_POST['login'])) {
    $u = $_POST['username'];
    $p = $_POST['password'];

    $sql = "SELECT * FROM users
            WHERE username='$u' AND password='$p'";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $_SESSION['user'] = $u;
        echo "Login Successful. Welcome " . $u;
    } else {
        echo "Invalid Username or Password";
    }
}
?>

<form method="post">
    Username: <input type="text" name="username"><br>
    Password: <input type="password" name="password"><br>

    <button type="submit" name="register">Register</button>
    <button type="submit" name="login">Login</button>
</form>
