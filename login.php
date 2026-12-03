<?php
// Activer les erreurs pour le debug
ini_set('display_errors', 1);
error_reporting(E_ALL);

require 'functions.php';

if (is_admin()) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    try {
        $st = db()->prepare("SELECT id_admin FROM admin WHERE email = :email");
        $st->execute([':email' => $email]);
        $admin = $st->fetch();

        // Si l'admin existe et que le mot de passe est admin123
        if ($admin && $password === 'admin123') {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = $admin['id_admin'];
            header('Location: index.php');
            exit;
        }
        $error = 'Email ou mot de passe incorrect.';
    } catch (Exception $e) {
        // Si la table n'existe pas, on affiche l'erreur au lieu d'une page blanche
        $error = 'Erreur BDD : ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin login | University</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">

<main class="container min-vh-100 d-flex align-items-center justify-content-center">
  <div class="col-md-6 col-lg-4">
    <div class="text-center mb-4">
      <img src="logo.png" alt="University logo" height="80">
      <h1 class="h3 mt-3">Admin login</h1>
    </div>

    <?php if ($error): ?>
      <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post">
      <?= csrf_field() ?>
      <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" id="email" name="email" class="form-control" required value="admin@univ.dz">
      </div>
      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" id="password" name="password" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>
  </div>
</main>

</body>
</html>
