<?php
require '../includes/functions.php';
require_admin();

[$categories, $departments] = form_lists();
$values = ['title' => '', 'description' => '', 'id_category' => 0, 'id_department' => 0];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    [$values, $errors] = validate_announcement($_POST);

    if (!$errors) {
        $st = db()->prepare(
            "INSERT INTO announcement (title, description, id_category, id_department, id_admin)
             VALUES (:t, :d, :c, :dep, :a)"
        );
        $st->execute([
            ':t'   => $values['title'],
            ':d'   => $values['description'],
            ':c'   => $values['id_category'],
            ':dep' => $values['id_department'] ?: null,   
            ':a'   => $_SESSION['admin_id'],
        ]);
        flash('Announcement added.');
        header('Location: index.php');
        exit;
    }
}

$pageTitle   = 'Add announcement';
$submitLabel = 'Add';
include '../includes/admin_header.php';
?>

<main class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Add announcement</h1>
        <a href="index.php" class="btn btn-outline-secondary">&larr; Back</a>
    </div>
  <?php include '../includes/announcement_form.php'; ?>
</main>

<?php include '../includes/footer.php'; ?>