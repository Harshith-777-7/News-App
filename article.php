
<?php
require 'db.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
$stmt->execute([$id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Article</title>
</head>
<body>

<?php if ($row) { ?>

    <h1><?php echo htmlspecialchars($row['title']); ?></h1>
    <p><?php echo htmlspecialchars($row['category']); ?></p>
    <p><?php echo htmlspecialchars($row['content']); ?></p>

<?php } else { ?>

    <p>Article not found.</p>

<?php } ?>

<a href="index.php">Home</a>

</body>
</html>
