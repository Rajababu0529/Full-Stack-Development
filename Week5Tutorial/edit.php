<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';
require_once __DIR__ . '/upload.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, CourseName, Description, TotalYears,
            DurationWeeks, LevelID, CourseImage
     FROM Courses WHERE CourseID = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    exit('Record not found.');
}

$name = $record['CourseName'];
$description = $record['Description'] ?? '';
$years = $record['TotalYears'];
$weeks = $record['DurationWeeks'];
$level = $record['LevelID'];
$image = $record['CourseImage'] ?? '';
$errors = [];

if (!str_starts_with($image, 'https://') && !str_starts_with($image, 'http://')) {
    $image = '';
}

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
        $finalImage = $image === '' ? $record['CourseImage'] : $image;

        try {
            $stmt = $pdo->prepare(
                'UPDATE Courses
                 SET CourseName = :name,
                     Description = :description,
                     TotalYears = :years,
                     DurationWeeks = :weeks,
                     LevelID = :level,
                     CourseImage = :image
                 WHERE CourseID = :id'
            );

            $stmt->execute([
                'name' => $name,
                'description' => $description,
                'years' => $years,
                'weeks' => $weeks,
                'level' => $level,
                'image' => $finalImage,
                'id' => $id
            ]);

            if ($finalImage !== $record['CourseImage']) {
                removeCourseImage($record['CourseImage'] ?? null);
            }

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
    <title>Edit Course</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<section>
    <h1>Edit Course</h1>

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

        <p><button type="submit">Save changes</button></p>
    </form>

    <a href="index.php#Courses" class="btn">Back to Courses</a>
</section>
</body>
</html>
