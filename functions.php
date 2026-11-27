<?php
require_once __DIR__ . '/../config/db.php';
session_start();

function e($text) {
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}

function is_admin() {
    return !empty($_SESSION['admin_id']);
}

function require_admin() {
    if (!is_admin()) {
        header('Location: login.php');
        exit;
    }
}

function csrf_token() {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}
function csrf_field() {
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}
function csrf_check() {
    $sent = $_POST['csrf'] ?? '';
    if (!is_string($sent) || !hash_equals($_SESSION['csrf'] ?? '', $sent)) {
        http_response_code(400);
        exit('Invalid request.');
    }
}

function flash($msg, $type = 'success') {
    $_SESSION['flash'] = ['msg' => $msg, 'type' => $type];
}
function take_flash() {
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

function get_announcements($limit = null) {
    $sql = "SELECT a.id_announcement, a.title, a.description, a.published_at,
                   c.name AS category, d.name AS department
            FROM announcement a
            JOIN category c ON c.id_category = a.id_category
            LEFT JOIN department d ON d.id_department = a.id_department
            ORDER BY a.published_at DESC, a.id_announcement DESC";
    if ($limit !== null) {
        $sql .= ' LIMIT ' . (int)$limit;
    }
    return db()->query($sql)->fetchAll();
}

function form_lists() {
    $cats = db()->query("SELECT id_category, name FROM category ORDER BY name")->fetchAll();
    $deps = db()->query("SELECT id_department, name FROM department ORDER BY name")->fetchAll();
    return [$cats, $deps];
}

function validate_announcement($in) {
    $v = [
        'title'         => trim($in['title'] ?? ''),
        'description'   => trim($in['description'] ?? ''),
        'id_category'   => (int)($in['id_category'] ?? 0),
        'id_department' => (int)($in['id_department'] ?? 0),
    ];
    $err = [];
    if ($v['title'] === '') {
        $err['title'] = 'Title is required.';
    } elseif (mb_strlen($v['title']) > 200) {
        $err['title'] = 'Title must be 200 characters or less.';
    }
    if ($v['description'] === '') {
        $err['description'] = 'Description is required.';
    }
    if ($v['id_category'] <= 0) {
        $err['id_category'] = 'Choose a category.';
    }
    return [$v, $err];
}