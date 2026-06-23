<?php
session_start();
include 'db.php';

$result = mysqli_query($conn,"SELECT * FROM posts");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Blog Application</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h1>Blog Application</h1>

<!-- Navigation -->

<div style="margin-bottom:20px;">

<a href="index.php">Home</a>

<a href="create.php">Add Post</a>

<?php
if(isset($_SESSION['user']))
{
?>

<a href="logout.php">Logout</a>

<?php
}
else
{
?>

<a href="login.php">Login</a>

<a href="register.php">Register</a>

<?php
}
?>

</div>

<!-- Welcome User -->

<?php
if(isset($_SESSION['user']))
{
    echo "<h3>Welcome ".$_SESSION['user']."</h3>";
}
?>

<hr><br>

<!-- Display Posts -->

<?php
while($row=mysqli_fetch_assoc($result))
{
?>

<div class="post">

<h2>
<?php echo $row['title']; ?>
</h2>

<p>
<?php echo $row['content']; ?>
</p>

<br>

<a href="edit.php?id=<?php echo $row['id']; ?>">
Edit
</a>

<a href="delete.php?id=<?php echo $row['id']; ?>">
Delete
</a>

</div>

<?php
}
?>

</div>

</body>
</html>