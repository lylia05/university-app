<?php
require '../includes/functions.php';
require_admin();

$id = (int)($_GET['id'] ?? 0);

$st = db()->prepare(
    "SELECT title, description, id_category, id_department
     FROM announcement WHERE id_announcement = :id"
);
$st->execute([':id' => $id]);
$row = $st->fetch();

if (!$row) {
    flash('Announcement not found.', 'danger');
    header('Location: index.php');
    exit;
}

[$categories, $departments] = form_lists();
$values = [
    'title'         => $row['title'],
    'description'   => $row['description'],
    'id_category'   => (int)$row['id_category'],
    'id_department' => (int)$row['id_department'],   
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    [$values, $errors] = validate_announcement($_POST);

    if (!$errors) {
        $st = db()->prepare(
            "UPDATE announcement
             SET title = :t, description = :d, id_category = :c, id_department = :dep
             WHERE id_announcement = :id"
        );
        $st->execute([
            ':t'   => $values['title'],
            ':d'   => $values['description'],
            ':c'   => $values['id_category'],
            ':dep' => $values['id_department'] ?: null,
            ':id'  => $id,
        ]);
        flash('Announcement updated.');
        header('Location: index.php');
        exit;
    }
}

$pageTitle   = 'Edit announcement';
$submitLabel = 'Save changes';
include '../includes/admin_header.php';
?>

<main class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Edit announcement</h1>
        <a href="index.php" class="btn btn-outline-secondary">&larr; Back</a>
    </div>
  <?php include '../includes/announcement_form.php'; ?>
</main>

<?php include '../includes/footer.php'; ?>