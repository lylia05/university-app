<?php
require '../includes/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $st = db()->prepare("DELETE FROM announcement WHERE id_announcement = :id");
    $st->execute([':id' => (int)($_POST['id'] ?? 0)]);
    flash('Announcement deleted.');
}

header('Location: index.php');
exit;