<?php
require 'functions.php';

if (!is_admin()) {
    header('Location: login.php');
    exit;
}

$id = $_GET['id'] ?? null;

if ($id) {
    $st = db()->prepare("DELETE FROM announcement WHERE id_announcement = :id");
    $st->execute([':id' => $id]);
}

header('Location: admin.php');
exit;
