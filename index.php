
<?php
require 'db.php';

$result = $pdo->query("SELECT * FROM articles");
?>

<!DOCTYPE html>
<html>
<head>
    <title>News App</title>
</head>
<body>

<h1>Latest News</h1>

<?php while ($row = $result->fetch(PDO::FETCH_ASSOC)) { ?>

    <h2><?php echo $row['title']; ?></h2>
    <p><?php echo $row['category']; ?></p>
    <p><?php echo $row['content']; ?></p>

<?php } ?>

</body>
</html>
