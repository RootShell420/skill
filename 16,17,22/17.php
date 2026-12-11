
<?php

$file = "students.txt";

// Create and Write
$f = fopen($file, "w");
fwrite($f, "Arun - CSE\n");
fwrite($f, "Bala - IT\n");
fclose($f);

// Append
$f = fopen($file, "a");
fwrite($f, "Ravi - MCA\n");
fclose($f);

// Read
echo "File Contents:<br>";

$f = fopen($file, "r");

while(!feof($f)) {
    echo fgets($f) . "<br>";
}

fclose($f);

// Delete
unlink($file);

echo "File Deleted Successfully";

?>
