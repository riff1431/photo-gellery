<?php

include 'db.php';

$id = $_GET['id'] ?? null;
if (!$id) die("Invalid photo ID.");

$id = (int)$id;
$res = mysqli_query($conn, "SELECT * FROM photos WHERE id = $id");
$photo = mysqli_fetch_assoc($res);
if (!$photo) die("Photo not found!");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Photo</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .gallery-img { width:100%; height:250px; object-fit:cover; border-radius:10px; }
  </style>
</head>
<body class="bg-light">
<div class="container py-5">
  <h2 class="text-center mb-4">✏️ Edit Photo</h2>
  <div class="card p-4 shadow-sm">
    <form action="update.php" method="POST" enctype="multipart/form-data">
      <input type="hidden" name="id" value="<?= $photo['id'] ?>">
      <input type="hidden" name="old_filename" value="<?= htmlspecialchars($photo['filename']) ?>">

      <div class="mb-3">
        <label class="form-label">Title:</label>
        <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($photo['title']) ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Description:</label>
        <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($photo['description']) ?></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label">Current Image:</label><br>
        <img src="uploads/<?= htmlspecialchars($photo['filename']) ?>" alt="Current" class="gallery-img mb-3">
      </div>

      <div class="mb-3">
        <label class="form-label">Upload New Image (optional):</label>
        <input type="file" name="image" class="form-control" accept="image/*">
      </div>

      <div class="d-flex justify-content-between">
        <a href="index.php" class="btn btn-secondary">⬅ Back</a>
        <button type="submit" class="btn btn-primary">💾 Update</button>
      </div>
    </form>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
