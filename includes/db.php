<?php
// includes/db.php
// Ajuste as variáveis abaixo para seu ambiente
$db_host = '127.0.0.1';
$db_name = 'fluxport';
$db_user = 'root';
$db_pass = ''; // altere conforme seu setup
$dsn = "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4";

$pdo = null;
try {
    $pdo = new PDO($dsn, $db_user, $db_pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    // fallback para dados mock se não houver DB
    $pdo = null;
    // opcional: registre erro em log
    // error_log("DB connection failed: " . $e->getMessage());
}
