<form method="post">
    <input type="text" name="username">
    <button type="submit">Submit</button>
    <label for="html">HTML</label><br>
</form>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['username'] ?? '');
    echo "Hello, " . htmlspecialchars($name);
}

