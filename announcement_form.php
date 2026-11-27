<form method="post" novalidate>
  <?= csrf_field() ?>

  <div class="mb-3">
    <label for="title" class="form-label">Title</label>
    <input type="text" id="title" name="title" maxlength="200"
           class="form-control <?= isset($errors['title']) ? 'is-invalid' : '' ?>"
           value="<?= e($values['title']) ?>">
    <div class="invalid-feedback"><?= e($errors['title'] ?? '') ?></div>
  </div>

  <div class="row">
    <div class="col-md-6 mb-3">
      <label for="id_category" class="form-label">Category</label>
      <select id="id_category" name="id_category"
              class="form-select <?= isset($errors['id_category']) ? 'is-invalid' : '' ?>">
        <option value="">Choose...</option>
        <?php foreach ($categories as $c): ?>
          <option value="<?= (int)$c['id_category'] ?>"
            <?= (int)$values['id_category'] === (int)$c['id_category'] ? 'selected' : '' ?>>
            <?= e($c['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
      <div class="invalid-feedback"><?= e($errors['id_category'] ?? '') ?></div>
    </div>

    <div class="col-md-6 mb-3">
      <label for="id_department" class="form-label">Department</label>
      <select id="id_department" name="id_department" class="form-select">
        <option value="0">General (no department)</option>
        <?php foreach ($departments as $d): ?>
          <option value="<?= (int)$d['id_department'] ?>"
            <?= (int)$values['id_department'] === (int)$d['id_department'] ? 'selected' : '' ?>>
            <?= e($d['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>

  <div class="mb-3">
    <label for="description" class="form-label">Description</label>
    <textarea id="description" name="description" rows="6"
              class="form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?>"><?= e($values['description']) ?></textarea>
    <div class="invalid-feedback"><?= e($errors['description'] ?? '') ?></div>
  </div>

  <button type="submit" class="btn btn-primary"><?= e($submitLabel) ?></button>
  <a href="index.php" class="btn btn-outline-secondary">Cancel</a>
</form>