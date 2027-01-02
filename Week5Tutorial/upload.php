<?php

function saveCourseImage(?array $file): ?string
{
    if ($file === null || ($file['error'] ?? null) === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if (($file['error'] ?? null) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Image upload failed.');
    }

    if ($file['size'] > 2 * 1024 * 1024) {
        throw new RuntimeException('Image must be 2 MB or smaller.');
    }

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    if (!isset($allowed[$mime])) {
        throw new RuntimeException('Only JPG, PNG and WebP are allowed.');
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    $path = __DIR__ . '/uploads/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $path)) {
        throw new RuntimeException('Could not save the image. Check uploads folder permissions.');
    }

    return $filename;
}

function removeCourseImage(?string $filename): void
{
    if ($filename === null ||
        !preg_match('/\A[a-f0-9]{32}\.(jpg|png|webp)\z/', $filename)) {
        return;
    }

    $path = __DIR__ . '/uploads/' . $filename;

    if (is_file($path) && !@unlink($path)) {
        error_log('Could not remove course image.');
    }
}