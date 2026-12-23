<?php
require __DIR__ . '/connect.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php#database-resources');
    exit;
}
$id = (int)($_POST['resource_id'] ?? 0);
if ($id < 1) exit('Invalid resource ID.');

$get = $pdo->prepare('SELECT Image FROM Resources WHERE ResourceId = :id');
$get->execute(['id' => $id]);
$resource = $get->fetch();
if ($resource) {
    $delete = $pdo->prepare('DELETE FROM Resources WHERE ResourceId = :id');
    $delete->execute(['id' => $id]);
    if (!empty($resource['Image'])) {
        $imagePath = __DIR__ . '/uploads/' . basename($resource['Image']);
        if (is_file($imagePath)) unlink($imagePath);
    }
}
header('Location: index.php#database-resources');
exit;