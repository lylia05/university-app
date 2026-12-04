<?php
require 'functions.php';

// Si on n'est PAS connecté, on renvoie vers le login
if (!is_admin()) {
    header('Location: login.php');
    exit;
}

$pageTitle = 'Manage Announcements';
// On récupère toutes les annonces
$announcements = get_announcements(50); 

require 'admin_header.php';
?>

<main class="container flex-grow-1">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2">Announcements</h1>
        <a href="add.php" class="btn btn-primary">+ Add announcement</a>
    </div>

    <div class="row">
        <?php if ($announcements): ?>
            <?php foreach ($announcements as $ann): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body d-flex flex-column">
                            
                            <div class="d-flex justify-content-between mb-2">
                                <span class="badge bg-primary"><?= e($ann['category'] ?? 'General') ?></span>
                                <small class="text-muted"><?= date('d/m/Y', strtotime($ann['created_at'] ?? 'now')) ?></small>
                            </div>
                            
                            <h5 class="card-title"><?= e($ann['title'] ?? 'No title') ?></h5>
                            <p class="card-text flex-grow-1"><?= e(substr($ann['content'] ?? '', 0, 100)) ?>...</p>
                            
                            <p class="mb-3 small">
                                <strong>Department:</strong> <?= e($ann['department_name'] ?? 'N/A') ?>
                            </p>
                            
                            <div class="mt-auto d-flex gap-2">
                                <a href="edit.php?id=<?= $ann['id'] ?>" class="btn btn-outline-primary btn-sm w-50">Edit</a>
                                <a href="delete.php?id=<?= $ann['id'] ?>" class="btn btn-outline-danger btn-sm w-50" onclick="return confirm('Are you sure?')">Delete</a>
                            </div>
                            
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12"><p>No announcements found.</p></div>
        <?php endif; ?>
    </div>
</main>

<?php require 'footer.php'; ?>
