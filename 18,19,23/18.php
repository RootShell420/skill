(header.php)

<?php
echo "<h1>ABC College</h1>";
echo "<a href='index.php'>Home</a>";
echo "<hr>";
?>


(index.php)

<?php
include "header.php";
?>

<h2>Welcome</h2>
<p>This is the home page.</p>

<?php
require "footer.php";
?>


(footer.php)


<?php
echo "<hr>";
echo "Copyright 2026 ABC College";
?>

