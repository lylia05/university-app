<?php
require 'includes/functions.php';
$pageTitle = 'Departments';

$departments = db()->query("SELECT * FROM department ORDER BY name")->fetchAll();

$specialties = [];
foreach (db()->query("SELECT id_department, name FROM specialty ORDER BY name") as $s) {
    $specialties[$s['id_department']][] = $s['name'];
}

include 'includes/header.php';
?>

<main class="container py-5">
  <h1 class="mb-4">Departments</h1>
  <div class="row g-4">
    <?php foreach ($departments as $d): ?>
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm">
          <?php if (!empty($d['photo'])): ?>
            <img src="<?= e($d['photo']) ?>" class="card-img-top dept-img" alt="<?= e($d['name']) ?>"
                 onerror="this.style.display='none'">
          <?php endif; ?>
          <div class="card-body">
            <h5 class="card-title"><?= e($d['name']) ?></h5>
            <p class="card-text"><?= e($d['description']) ?></p>
            <?php if (!empty($specialties[$d['id_department']])): ?>
              <h6>Specialties</h6>
              <ul class="mb-0">
                <?php foreach ($specialties[$d['id_department']] as $s): ?>
                  <li><?= e($s) ?></li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</main>

<?php include 'includes/footer.php'; ?>