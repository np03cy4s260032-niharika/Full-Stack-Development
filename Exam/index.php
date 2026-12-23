<?php
require __DIR__ . '/connect.php';

$Movies = $pdo->query("SELECT * FROM exam_movies ORDER BY MOVIE_ID")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Movie</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h1 id="title">exam_Movies</h1>

<form id="form" method="post" action="add.php">
  <input type="text" name="name" placeholder="Movie Name" required>
  <input type="number" name="price" placeholder="Price" min="0" step="0.01" required>
  <input type="submit" value="Add movie">
</form>
<br>

<table id="table">
  <tr>
    <th>movieID</th>
    <th>title</th>
    <th>rating</th>
  </tr>
  <?php foreach ($movies as $movie): ?>
  <tr>
    <td><?= htmlspecialchars($movie['movie_ID']) ?></td>
    <td><?= htmlspecialchars($movie['movie_NAME']) ?></td>
    <td><?= htmlspecialchars($movie['rating']) ?></td>
    <td>
      <a href="edit.php?id=<?= urlencode($movie['MOVIE_ID']) ?>">Edit</a>
      <form method="post" action="delete.php" style="display:inline"
            onsubmit="return confirm('Delete this movie?')">
        <input type="hidden" name="id" value="<?= htmlspecialchars($movie['MOVIE_ID']) ?>">
        <input type="submit" value="Delete">
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table>

</body>
</html>