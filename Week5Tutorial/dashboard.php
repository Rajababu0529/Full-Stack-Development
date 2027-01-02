<?php
require __DIR__ . '/auth_check.php';
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard</title><link rel="stylesheet" href="style.css"></head>
<body><section>
    <h1>Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!</h1>
    <p><a href="index.php#Courses">View courses</a> | <a href="add.php">Add course</a></p>
    <form method="post" action="logout.php">
        <?= csrfField() ?>
        <button type="submit">Logout</button>
    </form>
</section></body></html>
