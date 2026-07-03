<?php
session_start();
include 'db.php';

/* ---------------- SEARCH ---------------- */

$search = "";

if(isset($_GET['search']))
{
    $search = $_GET['search'];
}

/* ---------------- PAGINATION ---------------- */

$limit = 3;

$page = isset($_GET['page']) ? $_GET['page'] : 1;

$start = ($page - 1) * $limit;

/* ---------------- FETCH POSTS ---------------- */

$query = "SELECT * FROM posts
          WHERE title LIKE '%$search%'
          OR content LIKE '%$search%'
          ORDER BY id DESC
          LIMIT $start, $limit";

$result = mysqli_query($conn, $query);

/* ---------------- TOTAL POSTS ---------------- */

$total_query = "SELECT COUNT(*) AS total FROM posts
                WHERE title LIKE '%$search%'
                OR content LIKE '%$search%'";

$total_result = mysqli_query($conn, $total_query);

$total_row = mysqli_fetch_assoc($total_result);

$total_posts = $total_row['total'];

$total_pages = ceil($total_posts / $limit);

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

<div class="nav">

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

<!-- SEARCH FORM -->

<form method="GET" class="search-form">

<input type="text"
       name="search"
       placeholder="Search posts..."
       value="<?php echo $search; ?>">

<button type="submit">
Search
</button>

</form>

<br>

<!-- DISPLAY POSTS -->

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

<!-- PAGINATION -->

<div class="pagination">

<?php

for($i = 1; $i <= $total_pages; $i++)
{
?>

<a href="?page=<?php echo $i; ?>&search=<?php echo $search; ?>">

<?php echo $i; ?>

</a>

<?php
}
?>

</div>

</div>

</body>
</html>