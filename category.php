
<?php
require 'db.php';

$category = $_GET['category'] ?? '';

$stmt = $pdo->prepare(
    "SELECT * FROM articles WHERE category = ?"
);
$stmt->execute([$category]);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Category News</title>
</head>
<body>

<h1>Category News</h1>

<?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>

    <h2><?php echo htmlspecialchars($row['title']); ?></h2>
    <p><?php echo htmlspecialchars($row['content']); ?></p>

<?php } ?>

</body>
</html>
