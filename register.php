<?php

include 'db.php';

if(isset($_POST['register']))
{
$username=$_POST['username'];

$password=password_hash(
$_POST['password'],
PASSWORD_DEFAULT
);

mysqli_query(
$conn,
"INSERT INTO users(username,password)
VALUES('$username','$password')"
);
}
?>

<form method="POST">

<input type="text"
name="username"
placeholder="Username">

<br><br>

<input type="password"
name="password"
placeholder="Password">

<br><br>

<button name="register">
Register
</button>

</form>