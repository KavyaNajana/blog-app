<?php
include 'db.php';

if(isset($_POST['submit']))
{
    $title=$_POST['title'];
    $content=$_POST['content'];

    mysqli_query($conn,
    "INSERT INTO posts(title,content)
    VALUES('$title','$content')");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Post</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h1>Add New Post</h1>

<form method="POST">

<input type="text"
name="title"
placeholder="Enter Title">

<textarea
name="content"
placeholder="Enter Content"></textarea>

<button name="submit">
Add Post
</button>

</form>

<br>

<a class="top-btn" href="index.php">
Back
</a>

</div>

</body>
</html>