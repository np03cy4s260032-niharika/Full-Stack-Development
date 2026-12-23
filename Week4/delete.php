
<?php
require 'connect.php';


$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: products.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $pdo->prepare(
            'DELETE FROM Products WHERE ProductID = ?'
        );
        $stmt->execute([$id]);
        header('Location: products.php');
        exit;
    } catch (PDOException $e) {
        $error = 'This product cannot be deleted. It may be in an order.';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Delete product</title>
</head>
<body>
    <?php if ($error): ?>
        <p><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <p>Are you sure you want to delete this product?</p>
    <form method="post">
        <button type="submit">Yes, delete</button>
        <a href="products.php">Cancel</a>
    </form>
</body>
</html>

In products.php, replace the whole table with this one. It adds Edit and Delete links:
<table>
    <tr><th>Name</th><th>Price</th><th>Actions</th></tr>
    <?php foreach ($products as $row): ?>
        <tr>
            <td><?= htmlspecialchars($row['ProductName']) ?></td>
            <td><?= htmlspecialchars($row['Price']) ?></td>
            <td>
                <a href="edit.php?id=<?= (int) $row['ProductID'] ?>">Edit</a>
                <a href="delete.php?id=<?= (int) $row['ProductID'] ?>">Delete</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

