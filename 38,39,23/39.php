
<?php
$marks = 120;

try {
    if ($marks < 0 || $marks > 100) {
        throw new Exception("Marks out of range");
    }

    echo "Marks = " . $marks;
}
catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
