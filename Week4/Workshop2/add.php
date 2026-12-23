
<?php
require __DIR__ . '/connect.php';

$id = (int) ($_GET['id'] ?? $_POST['resource_id'] ?? 0);

if ($id < 1) {
    exit('Invalid resource ID.');
}

$get = $pdo->prepare(
    'SELECT * FROM Resources WHERE ResourceId = :id'
);

$get->execute(['id' => $id]);

$resource = $get->fetch();

if (!$resource) {
    exit('Resource not found.');
}

$courses = $pdo->query(
    'SELECT CourseId, CourseName FROM Course ORDER BY CourseName'
)->fetchAll();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $courseId = (int) ($_POST['course_id'] ?? 0);

    $newImage = '';

    $check = $pdo->prepare(
        'SELECT COUNT(*) FROM Course WHERE CourseId = :id'
    );

    $check->execute(['id' => $courseId]);

    if (
        $title === '' ||
        $description === '' ||
        $courseId < 1 ||
        (int) $check->fetchColumn() === 0
    ) {
        $error = 'Please complete all fields and select a valid course.';

    } else {

        if (
            isset($_FILES['file']) &&
            $_FILES['file']['error'] !== UPLOAD_ERR_NO_FILE
        ) {

            if ($_FILES['file']['error'] !== UPLOAD_ERR_OK) {

                $error = 'There was a problem uploading the image.';

            } elseif ($_FILES['file']['size'] > 2 * 1024 * 1024) {

                $error = 'The image must be 2MB or smaller.';

            } else {

                $finfo = new finfo(FILEINFO_MIME_TYPE);

                $mime = $finfo->file($_FILES['file']['tmp_name']);

                $allowed = [
                    'image/jpeg' => 'jpg',
                    'image/png' => 'png',
                    'image/webp' => 'webp'
                ];

                if (!isset($allowed[$mime])) {

                    $error = 'Only JPG, PNG and WEBP images are allowed.';

                } else {

                    $newImage = bin2hex(random_bytes(16))
                        . '.' . $allowed[$mime];

                    if (
                        !move_uploaded_file(
                            $_FILES['file']['tmp_name'],
                            __DIR__ . '/uploads/' . $newImage
                        )
                    ) {
                        $error = 'The image could not be uploaded.';
                        $newImage = '';
                    }
                }
            }
        }

        if ($error === '') {

            $imageToSave = $newImage !== ''
                ? $newImage
                : $resource['Image'];

            try {

                $update = $pdo->prepare(
                    'UPDATE Resources
                    SET Title = :title,
                        Description = :description,
                        CourseId = :course_id,
                        Image = :image
                    WHERE ResourceId = :id'
                );

                $update->execute([
                    'title' => $title,
                    'description' => $description,
                    'course_id' => $courseId,
                    'image' => $imageToSave,
                    'id' => $id
                ]);

                if ($newImage !== '' && !empty($resource['Image'])) {

                    $oldPath = __DIR__ . '/uploads/'
                        . basename($resource['Image']);

                    if (is_file($oldPath)) {
                        unlink($oldPath);
                    }
                }

                header('Location: index.php#database-resources');
                exit;

            } catch (PDOException $e) {

                if (
                    $newImage !== '' &&
                    is_file(__DIR__ . '/uploads/' . $newImage)
                ) {
                    unlink(__DIR__ . '/uploads/' . $newImage);
                }

                $error = 'The resource could not be updated.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Resource - StudyNest</title>

    <link rel="stylesheet" href="style.css">

    <link rel="stylesheet" href="workshop4-additions.css">

</head>

<body>

    <header>

        <h1>StudyNest</h1>

        <p>Edit a Learning Resource</p>

    </header>

    <main class="workshop4-form-page">

        <section>

            <h2>Edit Resource</h2>

            <?php if ($error): ?>

                <p class="workshop4-error">
                    <?= htmlspecialchars($error) ?>
                </p>

            <?php endif; ?>

            <form
                method="post"
                enctype="multipart/form-data"
                class="workshop4-form"
            >

                <input
                    type="hidden"
                    name="resource_id"
                    value="<?= $id ?>"
                >

                <label for="title">Resource Title</label>

                <input
                    id="title"
                    type="text"
                    name="title"
                    required
                    value="<?= htmlspecialchars($_POST['title'] ?? $resource['Title']) ?>"
                >

                <label for="description">Description</label>

                <textarea
                    id="description"
                    name="description"
                    rows="5"
                    required
                ><?= htmlspecialchars($_POST['description'] ?? $resource['Description']) ?></textarea>

                <label for="course_id">Course</label>

                <select
                    id="course_id"
                    name="course_id"
                    required
                >

                    <?php foreach ($courses as $course): ?>

                        <option
                            value="<?= (int) $course['CourseId'] ?>"
                            <?= (string) ($_POST['course_id'] ?? $resource['CourseId']) === (string) $course['CourseId'] ? 'selected' : '' ?>
                        >
                            <?= htmlspecialchars($course['CourseName']) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

                <?php
                if (
                    !empty($resource['Image']) &&
                    is_file(
                        __DIR__ . '/uploads/' .
                        basename($resource['Image'])
                    )
                ):
                ?>

                    <p>Current image:</p>

                    <img
                        class="workshop4-resource-image"
                        src="uploads/<?= htmlspecialchars(basename($resource['Image'])) ?>"
                        alt="Current resource image"
                    >

                <?php endif; ?>

                <label for="file">
                    Choose a new image (optional; JPG, PNG or WEBP; maximum 2MB)
                </label>

                <input
                    id="file"
                    type="file"
                    name="file"
                    accept=".jpg,.jpeg,.png,.webp"
                >

                <button type="submit">
                    Save Changes
                </button>

                <a href="index.php#database-resources">
                    Cancel
                </a>

            </form>

        </section>

    </main>

</body>

</html>
