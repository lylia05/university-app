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

function get_announcements($limit = null) {
    $sql = "SELECT a.*, c.name AS category_name, d.name AS department_name 
            FROM announcement a
            LEFT JOIN category c ON a.id_category = c.id_category
            LEFT JOIN department d ON a.id_department = d.id_department
            ORDER BY a.published_at DESC";
            
    if ($limit) {
        $sql .= " LIMIT " . (int)$limit;
    }
    
    return db()->query($sql)->fetchAll();
}

// --- CORRECTION ICI : nom de table "department" au singulier ---
function get_departments() {
    $stmt = db()->query("SELECT * FROM department");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_announcement_by_id($id) {
    $stmt = db()->prepare("SELECT * FROM announcement WHERE id = :id");
    $stmt->execute(['id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
