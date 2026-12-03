<?php
require 'functions.php';
$pageTitle = 'Home';
$latest = get_announcements(6);
include 'header.php';
?>

<section class="bg-dark text-white text-center py-5">
  <div class="container py-4">
    <h1 class="display-5">Welcome to M’Hamed Bougara University of Boumerdès</h1>
    <p class="lead"> A distinguished institution dedicated to higher education and scientific research. With a rich academic heritage, the university offers diverse programs across multiple fields of study. It fosters innovation, knowledge, and excellence through education and research. Discover a campus committed to shaping future generations and contributing to society.</p>
    <a href="departments.php" class="btn btn-h btn-lg">Our departments</a>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <h2 class="mb-4">Latest announcements</h2>
  </div>

  <?php if (empty($latest)): ?>
    <div class="container"><p class="text-muted">No announcements yet.</p></div>
  <?php else: ?>
    <div class="slider">
      <div class="slider-track">
        <?php for ($i = 0; $i < 2; $i++): ?>
          <?php foreach ($latest as $a): ?>
            <div class="slide"><?php include 'announcement_card.php'; ?></div>
          <?php endforeach; ?>
        <?php endfor; ?>
      </div>
    </div>
  <?php endif; ?>

  <div class="container mt-4">
    <a href="announcements.php" class="btn btn-outline-primary">All announcements</a>
  </div>
</section>

<?php include 'footer.php'; ?>
