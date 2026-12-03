<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/db.php';

function e($string) { return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8'); }
function is_admin() { return isset($_SESSION['admin_id']); }

function csrf_check() {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
        die("Erreur de sécurité (CSRF). Rechargez la page.");
    }
}

function csrf_field() {
    if (empty($_SESSION['csrf_token'])) { $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); }
    return '<input type="hidden" name="csrf_token" value="' . $_SESSION['csrf_token'] . '">';
}

// --- LES FONCTIONS QUI MANQUAIENT ---
function get_announcements($limit = 10) {
    // On utilise COALESCE pour éviter les erreurs si created_at n'existe pas
    $stmt = db()->prepare("SELECT * FROM announcements ORDER BY created_at DESC LIMIT :limit");
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_departments() {
    $stmt = db()->query("SELECT * FROM departments");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_announcement_by_id($id) {
    $stmt = db()->prepare("SELECT * FROM announcements WHERE id = :id");
    $stmt->execute(['id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
