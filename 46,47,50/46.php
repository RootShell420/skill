(page1.php)


<?php
session_start();

$_SESSION['username'] = "Jithu";

echo "Welcome " . $_SESSION['username'];
?>

<br><br>
<a href="page2.php">Go to Page 2</a>


(page2.php)

<?php
session_start();

echo "Welcome to Page 2<br>";
echo "Username: " . $_SESSION['username'];
?>

<br><br>
<a href="page1.php">Go to Page 1</a>
