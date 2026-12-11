
<?php
$str = "Web Page Development";
echo "Original String = $str<br>";
echo "Length = " . strlen($str) . "<br>";
echo "Uppercase = " . strtoupper($str) . "<br>";
echo "Lowercase = " . strtolower($str) . "<br>";
echo "Reverse = " . strrev($str) . "<br>";
echo "Word Count = " . str_word_count($str) . "<br>";
echo "Replace = " . str_replace("Web", "PHP", $str) . "<br>";
echo "Substring = " . substr($str, 4, 4) . "<br>";
echo "Trim = " . trim("  PHP  ");
?>
