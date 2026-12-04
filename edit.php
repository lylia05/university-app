<?php
require 'functions.php';
$pageTitle = 'Edit announcement';

$id = $_GET['id'] ?? null;
if (!$id) { header('Location: index.php'); exit; }

$categories = db()->query("SELECT * FROM category ORDER BY name")->fetchAll();
$departments = db()->query("SELECT * FROM department ORDER BY name")->fetchAll();

$st = db()->prepare("SELECT * FROM announcement WHERE id_announcement = :id");
$st->execute([':id' => $id]);
$a = $st->fetch();

if (!$a) { header('Location: index.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $title = trim($_POST['title'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $id_cat = $_POST['id_category'] ?? null;
    $id_dept = !empty($_POST['id_department']) ? $_POST['id_department'] : null;

    if ($title && $desc && $id_cat) {
        $update = db()->prepare("UPDATE announcement SET title=:t, description=:d, id_category=:c, id_department=:dep WHERE id_announcement=:id");
        $update->execute([':t' => $title, ':d' => $desc, ':c' => $id_cat, ':dep' => $id_dept, ':id' => $id]);
        header('Location: index.php');
        exit;
    }
}
include 'admin_header.php';
?>

<main class="container pb-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Edit announcement</h1>
    <a href="index.php" class="btn btn-outline-secondary">← Back</a>
  </div>

  <form method="post" class="bg-white p-4 rounded shadow-sm border">
    <?= csrf_field() ?>
    
    <div class="mb-3">
      <label class="form-label">Title</label>
      <input type="text" name="title" class="form-control" value="<?= e($a['title']) ?>" required>
    </div>

    <div class="row mb-3">
      <div class="col-md-6">
        <label class="form-label">Category</label>
        <select name="id_category" class="form-select" required>
          <?php foreach ($categories as $c): ?>
            <option value="<?= $c['id_category'] ?>" <?= $c['id_category'] == $a['id_category'] ? 'selected' : '' ?>>
              <?= e($c['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-6">
        <label class="form-label">Department</label>
        <select name="id_department" class="form-select">
          <option value="">General (no department)</option>
          <?php foreach ($departments as $d): ?>
            <option value="<?= $d['id_department'] ?>" <?= $d['id_department'] == $a['id_department'] ? 'selected' : '' ?>>
              <?= e($d['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div class="mb-4">
      <label class="form-label">Description</label>
      <textarea name="description" class="form-control" rows="5" required><?= e($a['description']) ?></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Save changes</button>
    <a href="index.php" class="btn btn-outline-secondary">Cancel</a>
  </form>
</main>

<?php include 'footer.php'; ?>
