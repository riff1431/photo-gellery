<?php

include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title'] ?? '');
    $description = mysqli_real_escape_string($conn, $_POST['description'] ?? '');

    if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        header("Location: index.php?status=upload_error");
        exit;
    }

    $file = $_FILES['image'];
    $maxSize = 5 * 1024 * 1024; // 5MB
    if ($file['size'] > $maxSize) {
        header("Location: index.php?status=too_big");
        exit;
    }

    $allowed = ['jpg','jpeg','png','gif'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) {
        header("Location: index.php?status=invalid_type");
        exit;
    }

    $uploads_dir = 'uploads/';
    if (!is_dir($uploads_dir)) mkdir($uploads_dir, 0755, true);

    $newName = time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $target = $uploads_dir . $newName;

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        header("Location: index.php?status=upload_error");
        exit;
    }

    $sql = "INSERT INTO photos (title, description, filename) VALUES ('$title', '$description', '$newName')";
    if (mysqli_query($conn, $sql)) {
        header("Location: index.php?status=uploaded");
        exit;
    } else {
        // remove uploaded file if DB insert fails
        if (file_exists($target)) unlink($target);
        header("Location: index.php?status=upload_error");
        exit;
    }
}
?>
