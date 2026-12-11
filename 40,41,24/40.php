
<!DOCTYPE html>
<html>
<body>

<form method="POST">
    Enter Text:
    <input type="text" name="text"><br><br>

    Select Color:
    <select name="color">
        <option value="red">Red</option>
        <option value="blue">Blue</option>
        <option value="green">Green</option>
    </select><br><br>

    <button type="submit" name="submit">Format</button>
</form>

<?php
if (isset($_POST['submit'])) {
    $text = htmlspecialchars($_POST['text']);
    $color = $_POST['color'];

    echo "<h2 style='color:$color;'>$text</h2>";
}
?>

</body>
</html>
