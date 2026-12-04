<?php
require '../functions.php';
if (!is_admin()) { header('Location: login.php'); exit; }
$pageTitle = 'Admin Dashboard';
$announcements = get_announcements();
include 'admin_header.php';
?>
<main class="container pb-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Announcements</h1>
    <a href="add.php" class="btn btn-primary">+ Add announcement</a>
  </div>
  <div class="row g-4">
    <?php foreach ($announcements as $a): ?>
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <div class="d-flex justify-content-between mb-2">
              <span class="badge bg-primary"><?= e($a['category_name'] ?? 'General') ?></span>
              <small class="text-muted"><?= date('d/m/Y', strtotime($a['published_at'])) ?></small>
            </div>
            <h5 class="card-title"><?= e($a['title']) ?></h5>
            <p class="card-text"><?= e($a['description']) ?></p>
            <p class="text-muted small mt-3">
    Department: <?= e($a['department_name'] ?? '') ?>
</p>
          </div>
          <div class="card-footer bg-white border-top-0 d-flex gap-2">
            <a href="edit.php?id=<?= $a['id_announcement'] ?>" class="btn btn-sm btn-outline-primary w-50">Edit</a>
            <a href="delete.php?id=<?= $a['id_announcement'] ?>" class="btn btn-sm btn-outline-danger w-50" onclick="return confirm('Are you sure?');">Delete</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</main>
<?php include __DIR__ . '/../footer.php'; ?>
