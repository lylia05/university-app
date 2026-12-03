<?php
$base      = '';
$pageTitle = $pageTitle ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> | Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">
      <img src="logo.png" alt="" height="80">
    </a>
    <div class="d-flex align-items-center gap-3">
      <!-- C'EST ICI LA MODIFICATION : on pointe vers departments.php -->
      <a href="departments.php" class="btn btn-outline-light btn-sm">View website</a>
      
      <a href="logout.php" class="text-white fs-4" title="Logout"
         onclick="return confirm('Are you sure you want to log out?');">
        <i class="bi bi-box-arrow-right"></i>
      </a>
    </div>
  </div>
</nav>
