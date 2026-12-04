<?php
// Les ".." veulent dire "remonte d'un dossier pour trouver functions.php"
require '../functions.php';

// Si on n'est pas connecté, retour au login
if (!is_admin()) {
    header('Location: ../login.php');
    exit;
}

// On récupère les annonces depuis la base
try {
    $announcements = get_announcements(50);
} catch (Exception $e) {
    $announcements = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard | Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../style.css">
</head>
<body class="bg-light">

<!-- Le fameux menu noir avec "View website" -->
<nav class="navbar navbar-expand-md navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="index.php">
      <img src="../logo.png" alt="Logo" height="60">
    </a>
    <div class="d-flex ms-auto">
      <a href="../index.php" class="btn btn-outline-light btn-sm me-2">View website</a>
      <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<main class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2">Announcements</h1>
        <a href="add.php" class="btn btn-primary">+ Add announcement</a>
    </div>

    <div class="row">
        <?php if (!empty($announcements)): ?>
            <?php foreach ($announcements as $ann): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body d-flex flex-column">
                            
                            <div class="d-flex justify-content-between mb-2">
                                <span class="badge bg-primary">General</span>
                            </div>
                            
                            <h5 class="card-title"><?= e($ann['title'] ?? 'Sans titre') ?></h5>
                            <p class="card-text flex-grow-1"><?= e(substr($ann['content'] ?? '', 0, 100)) ?>...</p>
                            
                            <div class="mt-auto d-flex gap-2">
                                <a href="edit.php?id=<?= $ann['id'] ?>" class="btn btn-outline-primary btn-sm w-50">Edit</a>
                                <a href="delete.php?id=<?= $ann['id'] ?>" class="btn btn-outline-danger btn-sm w-50" onclick="return confirm('Supprimer ?')">Delete</a>
                            </div>
                            
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12"><p>Aucune annonce trouvée.</p></div>
        <?php endif; ?>
    </div>
</main>

</body>
</html>
