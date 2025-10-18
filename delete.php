<?php

include 'db.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: index.php");
    exit;
}

$res = mysqli_query($conn, "SELECT filename FROM photos WHERE id = $id");
$row = mysqli_fetch_assoc($res);
if ($row) {
    $file = $row['filename'];
    if ($file && file_exists('uploads/' . $file)) unlink('uploads/' . $file);
}

mysqli_query($conn, "DELETE FROM photos WHERE id = $id");
header("Location: index.php?status=deleted");
exit;
?>
