
<?php
require 'db.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
$stmt->execute([$id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if (isset($_POST['submit'])) {
    $title = $_POST['title'];
    $category = $_POST['category'];
    $content = $_POST['content'];

    $stmt = $pdo->prepare(
        "UPDATE articles SET title=?, category=?, content=? WHERE id=?"
    );
    $stmt->execute([$title, $category, $content, $id]);

    header("Location: index.php");
    exit;
}
?>

<form method="POST">
    <input type="text" name="title"
           value="<?php echo htmlspecialchars($row['title']); ?>" required>

    <input type="text" name="category"
           value="<?php echo htmlspecialchars($row['category']); ?>" required>

    <textarea name="content" required><?php echo htmlspecialchars($row['content']); ?></textarea>

    <button type="submit" name="submit">Update Article</button>
</form>
