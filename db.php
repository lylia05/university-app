<?php

function db() {
    static $pdo = null;
    if ($pdo === null) {
        $url = getenv('DATABASE_URL');
        
        if ($url) {
            $dbopts = parse_url($url);
            $host = $dbopts["host"];
            $port = $dbopts["port"] ?? 5432;
            $user = $dbopts["user"];
            $pass = $dbopts["pass"];
            $name = ltrim($dbopts["path"], '/');
            $ssl  = null;
        } else {
            $host = getenv('DB_HOST') ?: 'localhost';
            $port = getenv('DB_PORT') ?: '5432';
            $name = getenv('DB_NAME') ?: 'univ_announcements';
            $user = getenv('DB_USER') ?: 'postgres';
            $pass = getenv('DB_PASS') ?: 'Rania_Developer201207.';   
            $ssl  = getenv('DB_SSLMODE');
        }

        $dsn = "pgsql:host=$host;port=$port;dbname=$name" . ($ssl ? ";sslmode=$ssl" : '');
        
        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }
    return $pdo;
}
