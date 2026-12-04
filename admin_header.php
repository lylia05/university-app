<?php
$base = $base ?? '';
$pageTitle = $pageTitle ?? 'Admin Dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> | Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= $base ?>style.css">
</head>
<body class="bg-light d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-md navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="<?= $base ?>announcements.php">
      <img src="<?= $base ?>logo.png" alt="" height="60">
    </a>
    <div class="d-flex ms-auto align-items-center">
      <a href="<?= $base ?>index.php" class="btn btn-outline-light btn-sm me-3">View website</a>
      <a href="<?= $base ?>logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>
