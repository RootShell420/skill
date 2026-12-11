
<?php
function findLargest() {

    function largest($a, $b) {
        if ($a > $b) {
            return $a;
        } else {
            return $b;
        }
    }

    $result = largest(20, 30);

    echo "Largest Number = " . $result;
}

findLargest();
?>
