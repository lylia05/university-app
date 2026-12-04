<?php
require 'functions.php';
$pageTitle = 'Add announcement';

$categories = db()->query("SELECT * FROM category ORDER BY name")->fetchAll();
$departments = db()->query("SELECT * FROM department ORDER BY name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $title = trim($_POST['title'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $id_cat = $_POST['id_category'] ?? null;
    $id_dept = !empty($_POST['id_department']) ? $_POST['id_department'] : null;

    if ($title && $desc && $id_cat) {
        $st = db()->prepare("INSERT INTO announcement (title, description, id_category, id_department, id_admin) VALUES (:t, :d, :c, :dep, :a)");
        $st->execute([':t' => $title, ':d' => $desc, ':c' => $id_cat, ':dep' => $id_dept, ':a' => $_SESSION['admin_id']]);
        header('Location: index.php');
        exit;
    }
}
include 'admin_header.php';
?>

<main class="container pb-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Add announcement</h1>
    <a href="index.php" class="btn btn-outline-secondary">← Back</a>
  </div>

  <form method="post" class="bg-white p-4 rounded shadow-sm border">
    <?= csrf_field() ?>
    
    <div class="mb-3">
      <label class="form-label">Title</label>
      <input type="text" name="title" class="form-control" required>
    </div>

    <div class="row mb-3">
      <div class="col-md-6">
        <label class="form-label">Category</label>
        <select name="id_category" class="form-select" required>
          <option value="">Choose...</option>
          <?php foreach ($categories as $c): ?>
            <option value="<?= $c['id_category'] ?>"><?= e($c['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-6">
        <label class="form-label">Department</label>
        <select name="id_department" class="form-select">
          <option value="">General (no department)</option>
          <?php foreach ($departments as $d): ?>
            <option value="<?= $d['id_department'] ?>"><?= e($d['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div class="mb-4">
      <label class="form-label">Description</label>
      <textarea name="description" class="form-control" rows="5" required></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Add</button>
    <a href="index.php" class="btn btn-outline-secondary">Cancel</a>
  </form>
</main>

<?php include 'footer.php'; ?>
