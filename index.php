<?php
require '../includes/functions.php';
require_admin();

$pageTitle     = 'Dashboard';
$announcements = get_announcements();
$showActions   = true;               
$flash         = take_flash();

include '../includes/admin_header.php';
?>

<main class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Announcements</h1>
    <a href="add.php" class="btn btn-primary">+ Add announcement</a>
  </div>

  <?php if ($flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['msg']) ?></div>
  <?php endif; ?>

  <div class="row g-4">
    <?php foreach ($announcements as $a): ?>
      <div class="col-md-6 col-lg-4">
        <?php include '../includes/announcement_card.php'; ?>
      </div>
    <?php endforeach; ?>
    <?php if (empty($announcements)): ?>
      <p class="text-muted">No announcements yet.</p>
    <?php endif; ?>
  </div>
</main>

<?php include '../includes/footer.php'; ?>