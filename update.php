<?php

include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $title = mysqli_real_escape_string($conn, $_POST['title'] ?? '');
    $description = mysqli_real_escape_string($conn, $_POST['description'] ?? '');
    $old_filename = $_POST['old_filename'] ?? '';
    $new_filename = $old_filename;

    // If new file provided
    if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['image'];
        $maxSize = 5 * 1024 * 1024;
        if ($file['size'] > $maxSize) {
            header("Location: edit.php?id=$id&status=too_big");
            exit;
        }

        $allowed = ['jpg','jpeg','png','gif'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed)) {
            header("Location: edit.php?id=$id&status=invalid_type");
            exit;
        }

        $uploads_dir = 'uploads/';
        if (!is_dir($uploads_dir)) mkdir($uploads_dir, 0755, true);

        $new_filename = time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $target = $uploads_dir . $new_filename;

        if (!move_uploaded_file($file['tmp_name'], $target)) {
            header("Location: edit.php?id=$id&status=upload_error");
            exit;
        }

        // delete old file
        if ($old_filename && file_exists($uploads_dir . $old_filename)) {
            unlink($uploads_dir . $old_filename);
        }
    }

    $sql = "UPDATE photos SET title='$title', description='$description', filename='$new_filename' WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
        header("Location: index.php?status=updated");
        exit;
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}
?>
