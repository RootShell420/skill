
<?php

// Create Cookie
if(isset($_POST["username"])) {
    setcookie("user", $_POST["username"], time() + 86400, "/");
    header("Location: cookie.php");
    exit;
}

// Delete Cookie
if(isset($_GET["delete"])) {
    setcookie("user", "", time() - 3600, "/");
    header("Location: cookie.php");
    exit;
}

?>

<html>
<body>

<h2>PHP Cookies</h2>

<?php

if(isset($_COOKIE["user"])) {

    echo "Welcome " . $_COOKIE["user"];

    echo "<br><a href='?delete=1'>Delete Cookie</a>";

} else {

?>

<form method="post">
    Enter Name:
    <input type="text" name="username">
    <input type="submit" value="Set Cookie">
</form>

<?php
}
?>

</body>
</html>
