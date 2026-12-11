
<?php
require 'db.php';

if (isset($_POST['submit'])) {
    $title = trim($_POST['title']);
    $category = trim($_POST['category']);
    $content = trim($_POST['content']);
    $image = "";

    if (isset($_FILES['image']) &&
        $_FILES['image']['error'] == 0) {

        $image = basename($_FILES['image']['name']);

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            "uploads/" . $image
        );
    }

    if ($title != "" && $category != "" && $content != "") {
        $stmt = $pdo->prepare(
            "INSERT INTO articles (title, category, content, image)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->execute([$title, $category, $content, $image]);

        echo "Article added successfully";
    } else {
        echo "All fields are required";
    }
}
?>

<h2>Add Article</h2>

<form method="POST" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="Title" required>
    <input type="text" name="category" placeholder="Category" required>
    <textarea name="content" placeholder="Content" required></textarea>
    <input type="file" name="image" accept="image/*">
    <button type="submit" name="submit">Add Article</button>
</form>
