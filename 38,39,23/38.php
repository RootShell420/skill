
<?php
function wordFrequency($text) {

    $words = explode(" ", strtolower($text));
    $count = array();

    foreach ($words as $word) {
        if (isset($count[$word])) {
            $count[$word]++;
        } else {
            $count[$word] = 1;
        }
    }

    foreach ($count as $word => $frequency) {
        echo $word . " = " . $frequency . "<br>";
    }
}

wordFrequency("apple mango apple orange mango apple");
?>
