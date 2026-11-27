<div class="card h-100 shadow-sm">
  <div class="card-body">
    <div class="d-flex justify-content-between mb-2">
      <span class="badge bg-primary"><?= e($a['category']) ?></span>
      <small class="text-muted"><?= e(date('d/m/Y', strtotime($a['published_at']))) ?></small>
    </div>
    <h5 class="card-title"><?= e($a['title']) ?></h5>
    <p class="card-text"><?= nl2br(e($a['description'])) ?></p>
    <p class="small text-muted mb-0">Department: <?= $a['department'] ? e($a['department']) : 'General' ?></p>
  </div>

  <?php if (!empty($showActions)): ?>
  <div class="card-footer bg-white d-flex gap-2">
    <a href="edit.php?id=<?= (int)$a['id_announcement'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
    <form method="post" action="delete.php" onsubmit="return confirm('Delete this announcement?');">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= (int)$a['id_announcement'] ?>">
      <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
    </form>
  </div>
  <?php endif; ?>
</div>