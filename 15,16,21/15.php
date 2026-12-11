
<?php

session_start();

// Create Session
if(isset($_POST["username"])) {
    $_SESSION["username"] = $_POST["username"];
}

// Destroy Session
if(isset($_GET["logout"])) {
    session_unset();
    session_destroy();
    header("Location: session.php");
    exit;
}

?>

<html>
<body>

<h2>PHP Sessions</h2>

<?php

if(isset($_SESSION["username"])) {

    echo "Welcome " . $_SESSION["username"];

    echo "<br><a href='?logout=1'>Logout</a>";

} else {

?>

<form method="post">
    Enter Name:
    <input type="text" name="username">
    <input type="submit" value="Login">
</form>

<?php
}
?>

</body>
</html>
