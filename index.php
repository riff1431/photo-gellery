<?php

include 'db.php';

// Fetch photos
$res = mysqli_query($conn, "SELECT * FROM photos ORDER BY uploaded_on DESC");
$photos = mysqli_fetch_all($res, MYSQLI_ASSOC);

// messages
$status = $_GET['status'] ?? '';
$msg = '';
if ($status === 'uploaded') $msg = 'Image uploaded successfully!';
if ($status === 'deleted') $msg = 'Photo deleted successfully!';
if ($status === 'updated') $msg = 'Photo updated successfully!';
if ($status === 'upload_error') $msg = 'Error uploading image.';
if ($status === 'invalid_type') $msg = 'Invalid file type. Only JPG, PNG, GIF allowed.';
if ($status === 'too_big') $msg = 'File size exceeds 5MB limit.';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Photo Gallery App</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .gallery-img { width:100%; height:250px; object-fit:cover; border-radius:10px; }
  </style>
</head>
<body class="bg-light">
<div class="container mt-3">
  <?php if($msg): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <?= htmlspecialchars($msg) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>
</div>

<div class="container py-5">
  <h2 class="text-center mb-4">📸 Photo Gallery</h2>

  <!-- Upload Form -->
  <div class="card mb-4 p-4">
    <form action="upload.php" method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label class="form-label">Title:</label>
        <input type="text" name="title" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Description:</label>
        <textarea name="description" class="form-control"></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label">Select Image:</label>
        <input type="file" name="image" class="form-control" accept="image/*" required>
      </div>
      <button type="submit" class="btn btn-primary">Upload</button>
    </form>
  </div>

  <!-- Gallery Display -->
  <div class="row">
    <?php if(count($photos) === 0): ?>
      <div class="col-12">
        <div class="alert alert-info">No photos yet. Upload one!</div>
      </div>
    <?php endif; ?>

    <?php foreach($photos as $row): ?>
      <div class="col-md-4 mb-4">
        <div class="card shadow-sm">
          <img src="uploads/<?= htmlspecialchars($row['filename']) ?>" class="gallery-img" alt="<?= htmlspecialchars($row['title']) ?>">
          <div class="card-body">
            <h5><?= htmlspecialchars($row['title']) ?></h5>
            <p><?= nl2br(htmlspecialchars($row['description'])) ?></p>
            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm me-2">Edit</a>
            <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure to delete this photo?')">Delete</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
