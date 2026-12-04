<?php
require 'functions.php';

// Si on est connecté, on va dans le dossier admin
if (is_admin()) {
    header('Location: admin/index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    try {
        $st = db()->prepare("SELECT id_admin, password_hash FROM admin WHERE email = :email");
        $st->execute([':email' => $email]);
        $admin = $st->fetch();

        // Si tu es sûr que dans ta base le mot de passe est "admin123" en clair :
        if ($admin && ($password === 'admin123' || password_verify($password, $admin['password_hash']))) {
            $_SESSION['admin_id'] = $admin['id_admin'];
            header('Location: admin/index.php'); // <-- REDIRECTION VERS LE DOSSIER ADMIN
            exit;
        }
        $error = 'Email ou mot de passe incorrect.';
    } catch (Exception $e) {
        $error = 'Erreur BDD : ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin login | University</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">
<main class="container min-vh-100 d-flex align-items-center justify-content-center">
  <div class="col-md-6 col-lg-4">
    <div class="text-center mb-4">
      <img src="logo.png" alt="Logo" height="80">
      <h1 class="h3 mt-3">Admin login</h1>
    </div>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required value="admin@university.dz">
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>
  </div>
</main>
</body>
</html>
