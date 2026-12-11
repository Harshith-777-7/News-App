
<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
?>

<h1>Admin Dashboard</h1>
<p>Welcome, Admin!</p>

<a href="index.php">View News</a>
<br>
<a href="logout.php">Logout</a>
