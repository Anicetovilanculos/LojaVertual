<?php
$host = 'localhost';
$dbname = 'vilasstore';
$username = 'root';
$password = 'amorsemfim';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erro de conexão: " . $e->getMessage());
}

// ✅ Protege contra session_start() duplicado
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$moeda        = "MZN";
$pasta_uploads = "uploads/";
$site_nome    = "VilasStore";

if (!file_exists($pasta_uploads)) {
    mkdir($pasta_uploads, 0777, true);
}

// ✅ Protege contra erro se a tabela 'config' não existir
try {
    $stmt  = $pdo->query("SELECT whatsapp_admin, telefone_admin, email_admin FROM config WHERE id = 1");
    $config = $stmt->fetch();
} catch (PDOException $e) {
    $config = null;
}

$whatsapp_admin = $config['whatsapp_admin'] ?? '258840000000';
$telefone_admin = $config['telefone_admin'] ?? '258840000000';
$email_admin    = $config['email_admin']    ?? 'admin@vilasstore.com';
?>