
<?php

if(isset($_POST["submit"])) {

    $name = $_FILES["file"]["name"];
    $tmp = $_FILES["file"]["tmp_name"];

    if(move_uploaded_file($tmp, "uploads/".$name)) {
        echo "File Uploaded Successfully";
    } else {
        echo "File Upload Failed";
    }

}

?>

<html>
<body>

<h2>File Upload</h2>

<form method="post" enctype="multipart/form-data">

Select File:
<input type="file" name="file">

<br><br>

<input type="submit" name="submit" value="Upload">

</form>

</body>
</html>
