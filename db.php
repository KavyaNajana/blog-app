<?php

/* ---------------- DATABASE CONNECTION ---------------- */

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "blog_db"
);

/* ---------------- CHECK CONNECTION ---------------- */

if(!$conn)
{
    die("Connection Failed : " . mysqli_connect_error());
}

?>