<?php
function db() {
    static $pdo = null;
    if ($pdo === null) {
        $url = getenv("DATABASE_URL");
        if ($url) {
            $parts = parse_url($url);
            $dsn = sprintf("pgsql:host=%s;port=%s;dbname=%s", $parts["host"], $parts["port"] ?? 5432, ltrim($parts["path"], "/"));
            $pdo = new PDO($dsn, $parts["user"], $parts["pass"]);
        } else {
            $pdo = new PDO("pgsql:host=db;dbname=univ;port=5432", "postgres", "postgres");
        }
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }
    return $pdo;
}
?>
