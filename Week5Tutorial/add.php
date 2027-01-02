<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';
require_once __DIR__ . '/upload.php';

$errors = [];
$name = '';
$description = '';
$years = '';
$weeks = '';
$level = '';
$image = '';

$stmt = $pdo->prepare('SELECT LevelID, LevelName FROM CourseLevels');
$stmt->execute();
$levels = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $years = $_POST['years'] ?? '';
    $weeks = $_POST['weeks'] ?? '';
    $level = $_POST['level'] ?? '';
    $image = trim($_POST['image'] ?? '');

    if ($name === '' || mb_strlen($name) > 150) {
        $errors[] = 'Course name is required and must fit the name column.';
    }

    if (filter_var($years, FILTER_VALIDATE_INT) === false || (int)$years < 1) {
        $errors[] = 'Enter a valid number of years.';
    }

    if (filter_var($weeks, FILTER_VALIDATE_INT) === false || (int)$weeks < 1) {
        $errors[] = 'Enter a valid number of weeks.';
    }

    if (!in_array((string)$level, array_map('strval', array_column($levels, 'LevelID')), true)) {
        $errors[] = 'Select a valid course level.';
    }

    if ($image !== '' && (
        !filter_var($image, FILTER_VALIDATE_URL) ||
        !in_array(strtolower(parse_url($image, PHP_URL_SCHEME) ?? ''), ['http', 'https'], true)
    )) {
        $errors[] = 'Enter a valid image URL.';
    }

    $uploadedImage = null;

    if (!$errors) {
        try {
            $uploadedImage = saveCourseImage($_FILES['imageFile'] ?? null);
            $image = $uploadedImage ?? $image;
        } catch (RuntimeException $e) {
            $errors[] = $e->getMessage();
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO Courses
                 (CourseName, Description, TotalYears, DurationWeeks, LevelID, CourseImage)
                 VALUES (:name, :description, :years, :weeks, :level, :image)'
            );

            $stmt->execute([
                'name' => $name,
                'description' => $description,
                'years' => $years,
                'weeks' => $weeks,
                'level' => $level,
                'image' => $image === '' ? null : $image
            ]);

            header('Location: index.php#Courses');
            exit;
        } catch (PDOException $e) {
            removeCourseImage($uploadedImage);
            $image = trim($_POST['image'] ?? '');
            error_log($e->getMessage());
            $errors[] = 'The course could not be saved. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add Course</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<section>
    <h1>Add Course</h1>

    <?php if ($errors): ?>
        <ul class="errors">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <?= csrfField() ?>
        <p>
            <label for="name">Course Name</label><br>
            <input type="text" id="name" name="name"
                   value="<?= htmlspecialchars($name) ?>">
        </p>

        <p>
            <label for="description">Description</label><br>
            <textarea id="description" name="description"><?= htmlspecialchars($description) ?></textarea>
        </p>

        <p>
            <label for="years">Total Years</label><br>
            <input type="number" id="years" name="years"
                   value="<?= htmlspecialchars((string)$years) ?>">
        </p>

        <p>
            <label for="weeks">Duration Weeks</label><br>
            <input type="number" id="weeks" name="weeks"
                   value="<?= htmlspecialchars((string)$weeks) ?>">
        </p>

        <p>
            <label for="level">Course Level</label><br>
            <select id="level" name="level">
                <option value="">Select level</option>
                <?php foreach ($levels as $item): ?>
                    <option value="<?= (int)$item['LevelID'] ?>"
                        <?= (string)$level === (string)$item['LevelID'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($item['LevelName']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>

        <p>
            <label for="image">Image URL</label><br>
            <input type="url" id="image" name="image"
                   placeholder="https://example.com/image.jpg"
                   value="<?= htmlspecialchars($image) ?>">
        </p>

        <p>
            <label for="imageFile">Choose Image</label><br>
            <input type="file" id="imageFile" name="imageFile"
                   accept="image/jpeg,image/png,image/webp">
            <small>JPG, PNG or WebP, maximum 2 MB.</small>
        </p>

        <p><button type="submit">Add</button></p>
    </form>

    <a href="index.php#Courses" class="btn">Back to Courses</a>
</section>
</body>
</html>
