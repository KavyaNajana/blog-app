<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "blog"
);

if(!$conn){
    die("Connection Failed");
}

?>
<html>
    <link rel="stylesheet" href="style.css">
</html>