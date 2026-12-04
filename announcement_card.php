<div class="card h-100 shadow-sm">
  <div class="card-body">
    <div class="d-flex justify-content-between mb-2">
      <span class="badge bg-primary">
        <?= isset($a['category_name']) ? e($a['category_name']) : 'General' ?>
      </span>
      <small class="text-muted">
        <?= isset($a['published_at']) ? date('d/m/Y', strtotime($a['published_at'])) : '' ?>
      </small>
    </div>
    <h5 class="card-title"><?= e($a['title']) ?></h5>
    <p class="card-text"><?= e($a['description']) ?></p>
    <p class="text-muted small">
      Department: <?= isset($a['department_name']) && $a['department_name'] ? e($a['department_name']) : 'N/A' ?>
    </p>
  </div>
</div>
