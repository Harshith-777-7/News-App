
<?php
require 'db.php';

$keyword = $_GET['keyword'] ?? '';

$stmt = $pdo->prepare(
    "SELECT * FROM articles WHERE title LIKE ?"
);

$stmt->execute(["%$keyword%"]);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search News</title>
</head>
<body>

<h1>Search News</h1>

<form method="GET">
    <input type="text" name="keyword" placeholder="Search by title">
    <button type="submit">Search</button>
</form>

<?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>

    <h2><?php echo htmlspecialchars($row['title']); ?></h2>
    <p><?php echo htmlspecialchars($row['category']); ?></p>
    <p><?php echo htmlspecialchars($row['content']); ?></p>

<?php } ?>

<a href="index.php">Home</a>

</body>
</html>
