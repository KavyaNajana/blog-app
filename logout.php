<?php

session_start();

session_destroy();

header("Location:login.php");

?>

<html>
    <link rel="stylesheet" href="style.css">
</html>