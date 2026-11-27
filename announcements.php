<?php
require 'includes/functions.php';
$pageTitle = 'Announcements';
$announcements = get_announcements();
include 'includes/header.php';
?>

<main class="container py-5">
  <h1 class="mb-4">Announcements</h1>
  <div class="row g-4">
    <?php foreach ($announcements as $a): ?>
      <div class="col-md-6 col-lg-4">
        <?php include 'includes/announcement_card.php'; ?>
      </div>
    <?php endforeach; ?>
    <?php if (empty($announcements)): ?>
      <p class="text-muted">No announcements yet.</p>
    <?php endif; ?>
  </div>
</main>

<?php include 'includes/footer.php'; ?>