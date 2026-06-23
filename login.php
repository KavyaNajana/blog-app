<?php

session_start();
include 'db.php';

if(isset($_POST['login']))
{
$username=$_POST['username'];
$password=$_POST['password'];

$result=mysqli_query(
$conn,
"SELECT * FROM users
WHERE username='$username'"
);

$user=mysqli_fetch_assoc($result);

if(password_verify(
$password,
$user['password']))
{
$_SESSION['user']=$username;

header("Location:index.php");
}
}
?>

<html>
    <link rel="stylesheet" href="style.css">
</html>

<form method="POST">

<input type="text"
name="username">

<br><br>

<input type="password"
name="password">

<br><br>

<button name="login">
Login
</button>

</form>