
<?php
$dob = new DateTime("2005-05-10");
$today = new DateTime();

$age = $dob->diff($today);

echo "Your Age is: " . $age->y . " Years";
?>
